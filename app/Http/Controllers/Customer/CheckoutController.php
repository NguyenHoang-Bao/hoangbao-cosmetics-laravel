<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Voucher;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PromotionService;
use App\Services\ShopMailService;
use App\Services\VoucherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use RuntimeException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(VoucherService $voucherService, OrderService $orderService)
    {
        $orderService->expirePendingPaymentOrders();

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống, hãy chọn sản phẩm trước khi thanh toán.');
        }

        $subtotal        = (int) $items->sum('subtotal');
        $voucher         = null;
        $voucherDiscount = 0;
        $voucherWarning  = null;

        if ($code = $voucherService->sessionCode()) {
            try {
                $voucher         = $voucherService->validate($code, $subtotal);
                $voucherDiscount = $voucherService->calculateDiscount($voucher, $subtotal);
            } catch (RuntimeException $e) {
                $voucherService->forgetCode();
                $voucherWarning = $e->getMessage();
            }
        }

        $availableVouchers = Voucher::available()
            ->orderBy('min_order_amount')
            ->orderByDesc('discount_value')
            ->get();

        return view('customer.checkout.index', [
            'items'             => $items,
            'total'             => $subtotal,
            'voucher'           => $voucher,
            'voucherDiscount'   => $voucherDiscount,
            'grandTotal'        => max(0, $subtotal - $voucherDiscount),
            'voucherWarning'    => $voucherWarning,
            'availableVouchers' => $availableVouchers,
            'user'              => auth()->user(),
        ]);
    }

    /** Áp dụng mã giảm giá vào session tại trang thanh toán */
    public function applyVoucher(Request $request, VoucherService $voucherService)
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $subtotal = (int) $items->sum('subtotal');
        $code     = (string) $request->input('voucher_code', '');

        try {
            $voucher  = $voucherService->validate($code, $subtotal);
            $discount = $voucherService->calculateDiscount($voucher, $subtotal);
            $voucherService->rememberCode($voucher->code);
        } catch (RuntimeException $e) {
            return redirect()->route('checkout.index')->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.index')
            ->with('success', "Đã áp dụng mã {$voucher->code} (-" . number_format($discount, 0, ',', '.') . '₫).');
    }

    /** Gỡ mã giảm giá khỏi phiên thanh toán */
    public function removeVoucher(VoucherService $voucherService)
    {
        $voucherService->forgetCode();

        return redirect()->route('checkout.index')->with('success', 'Đã gỡ mã giảm giá.');
    }

    /**
     * Lưu đơn hàng trong 1 transaction có khóa dòng:
     *  1. Giải phóng đơn QR quá hạn, khóa dòng Product theo ID tăng dần, kiểm tra SP + Danh mục còn active & tồn kho khả dụng.
     *  2. Tính lại giá bán & khuyến mãi thực tế bên trong transaction sau khi khóa dòng.
     *  3. Kiểm tra & giữ suất mua (max_uses / used_count) nếu sản phẩm đang thuộc Đợt sale có giới hạn suất.
     *  4. Kiểm tra & giữ lượt dùng Mã giảm giá (Voucher) nếu khách áp dụng mã.
     *  5. Lưu đơn hàng + snapshot tên/giá sản phẩm + trạng thái thanh toán (COD / VietQR SePay).
     */
    public function store(
        Request $request,
        VoucherService $voucherService,
        PromotionService $promotionService,
        OrderService $orderService
    ) {
        $data = $request->validate([
            'customer_name'    => ['required', 'string', 'max:255'],
            'customer_phone'   => ['required', 'regex:/^0\d{9}$/'],
            'customer_email'   => ['nullable', 'email', 'max:255'],
            'customer_address' => ['required', 'string', 'max:500'],
            'payment_method'   => ['required', Rule::in(array_keys(Order::PAYMENT_LABELS))],
            'note'             => ['nullable', 'string', 'max:1000'],
            'voucher_code'     => ['nullable', 'string', 'max:50'],
        ], [
            'customer_name.required'    => 'Vui lòng nhập họ tên người nhận.',
            'customer_phone.required'   => 'Vui lòng nhập số điện thoại.',
            'customer_phone.regex'      => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'customer_email.email'      => 'Địa chỉ email không hợp lệ.',
            'customer_address.required' => 'Vui lòng nhập địa chỉ nhận hàng.',
            'payment_method.required'   => 'Vui lòng chọn phương thức thanh toán.',
        ]);

        $submittedEmail = trim((string) ($data['customer_email'] ?? ''));
        $data['customer_email'] = $request->exists('customer_email')
            ? ($submittedEmail !== '' ? $submittedEmail : null)
            : auth()->user()?->email;

        // Dọn các đơn VietQR quá hạn trước khi kiểm tra tồn khả dụng / quota
        $orderService->expirePendingPaymentOrders();

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        $voucherCode = VoucherService::normalizeCode($data['voucher_code'] ?? $voucherService->sessionCode());
        unset($data['voucher_code']);

        try {
            $order = DB::transaction(function () use ($data, $items, $voucherCode, $voucherService, $promotionService, $orderService) {
                $promotionService->clearCache();

                // 1. Khóa sản phẩm theo thứ tự id tăng dần để tránh deadlock & tính lại giá thực tế trong transaction
                $sortedItems   = $items->sortBy(fn ($i) => $i->product->id)->values();
                $resolvedItems = [];
                $subtotal      = 0;

                foreach ($sortedItems as $item) {
                    $lockedProduct = Product::with('category')
                        ->whereKey($item->product->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedProduct || $lockedProduct->status !== 'active' || $lockedProduct->category?->status !== 'active') {
                        throw new RuntimeException("\"{$item->product->name}\" hiện không còn mở bán.");
                    }

                    $reserved = (int) OrderDetail::where('product_id', $lockedProduct->id)
                        ->whereHas('order', function ($q) {
                            $q->where('status', 'pending')
                                ->where(function ($sub) {
                                    $sub->where('payment_method', '!=', 'BANK_TRANSFER')
                                        ->orWhere('payment_status', '!=', Order::PAYMENT_PENDING)
                                        ->orWhereNull('payment_expired_at')
                                        ->orWhere('payment_expired_at', '>', now());
                                });
                        })
                        ->sum('quantity');

                    $available = max(0, (int) $lockedProduct->stock - $reserved);

                    if ($item->quantity > $available) {
                        $msg = $available > 0
                            ? "\"{$lockedProduct->name}\" chỉ còn {$available} sản phẩm khả dụng (đã có đơn chờ xác nhận), vui lòng cập nhật lại số lượng."
                            : "\"{$lockedProduct->name}\" hiện đã hết suất đặt do đang có đơn chờ xác nhận.";
                        throw new RuntimeException($msg);
                    }

                    $activePromotion = $promotionService->bestPromotionFor($lockedProduct);
                    $unitPrice       = $activePromotion
                        ? $activePromotion->calculatePrice((int) $lockedProduct->price)
                        : (int) $lockedProduct->price;
                    $qty             = (int) $item->quantity;

                    $resolvedItems[] = [
                        'product'   => $lockedProduct,
                        'promotion' => $activePromotion,
                        'price'     => $unitPrice,
                        'quantity'  => $qty,
                    ];

                    $subtotal += $unitPrice * $qty;
                }

                // 2. Kiểm tra & trừ suất mua (quota) của Đợt sale nếu có giới hạn max_uses
                $promoUsage = [];
                foreach ($resolvedItems as $resolved) {
                    if ($resolved['promotion'] !== null) {
                        $pid = $resolved['promotion']->id;
                        $promoUsage[$pid] = ($promoUsage[$pid] ?? 0) + $resolved['quantity'];
                    }
                }
                ksort($promoUsage);

                foreach ($promoUsage as $promoId => $qtyNeeded) {
                    $lockedPromo = Promotion::whereKey($promoId)->lockForUpdate()->first();
                    $now         = now();

                    if (!$lockedPromo || !$lockedPromo->is_active || $now->lt($lockedPromo->start_at) || $now->gt($lockedPromo->end_at)) {
                        throw new RuntimeException('Đợt sale áp dụng cho giỏ hàng vừa kết thúc, vui lòng tải lại trang để cập nhật giá.');
                    }

                    if (!$lockedPromo->hasRemainingQuota($qtyNeeded)) {
                        $left = $lockedPromo->remaining_uses ?? 0;
                        throw new RuntimeException(
                            "Đợt sale \"{$lockedPromo->name}\" chỉ còn {$left} suất ưu đãi, không đủ cho {$qtyNeeded} sản phẩm."
                        );
                    }

                    $lockedPromo->increment('used_count', $qtyNeeded);
                }

                // 3. Kiểm tra & giữ lượt Mã giảm giá (Voucher)
                $voucher        = null;
                $discountAmount = 0;

                if ($voucherCode !== '') {
                    $voucher        = $voucherService->validate($voucherCode, $subtotal, true);
                    $discountAmount = $voucherService->calculateDiscount($voucher, $subtotal);
                    $voucher->increment('used_count');
                }

                $grandTotal     = max(0, $subtotal - $discountAmount);
                $isBankTransfer = $data['payment_method'] === 'BANK_TRANSFER';
                $expireMinutes  = max(1, (int) config('sepay.expire_minutes', 15));

                $orderStatus      = 'pending';
                $paymentStatus    = $isBankTransfer ? Order::PAYMENT_PENDING : Order::PAYMENT_UNPAID;
                $paidAt           = null;
                $paymentExpiredAt = $isBankTransfer ? now()->addMinutes($expireMinutes) : null;

                // Đơn chuyển khoản nhưng sau giảm giá còn 0đ -> tự ghi nhận đã thanh toán & duyệt luôn
                $autoPaidZeroOrder = $isBankTransfer && $grandTotal === 0;
                if ($autoPaidZeroOrder) {
                    $paymentStatus    = Order::PAYMENT_PAID;
                    $paidAt           = now();
                    $paymentExpiredAt = null;
                }

                // 4. Lưu đơn hàng & chi tiết đơn hàng (snapshot tên & giá SP)
                $order = Order::create($data + [
                    'order_code'         => Order::generateCode(),
                    'user_id'            => auth()->id(),     // NULL nếu khách vãng lai
                    'voucher_id'         => $voucher?->id,
                    'voucher_code'       => $voucher?->code,
                    'total_amount'       => $grandTotal,
                    'discount_amount'    => $discountAmount,
                    'payment_status'     => $paymentStatus,
                    'paid_at'            => $paidAt,
                    'payment_expired_at' => $paymentExpiredAt,
                    'status'             => $orderStatus,
                ]);

                foreach ($resolvedItems as $resolved) {
                    $order->details()->create([
                        'product_id'   => $resolved['product']->id,
                        'product_name' => $resolved['product']->name,
                        'promotion_id' => $resolved['promotion']?->id,
                        'price'        => $resolved['price'],
                        'quantity'     => $resolved['quantity'],
                    ]);
                }

                if ($autoPaidZeroOrder && (bool) config('sepay.auto_approve', true)) {
                    $orderService->deductStockForDetails($order->details()->orderBy('product_id')->get());
                    $order->update(['status' => 'processing']);
                }

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('checkout.index')->withInput()->with('error', $e->getMessage());
        }

        $this->cart->clear();
        $voucherService->forgetCode();
        $promotionService->clearCache();

        // Cho phép khách vãng lai xem trang thanh toán QR & trang "đặt hàng thành công" của đơn vừa đặt
        session()->push('placed_orders', $order->order_code);

        // Đơn chuyển khoản VietQR -> sang NGAY trang quét mã QR (chưa gửi mail ở bước này để không làm chậm redirect;
        // email xác nhận sẽ tự gửi ngay sau khi SePay báo thanh toán thành công).
        if ($order->needsOnlinePayment()) {
            return redirect()->route('checkout.payment', $order);
        }

        // Đơn COD / đơn 0đ đã duyệt: gửi email xác nhận sau khi trả response (không chặn chuyển trang)
        if (filled($order->customer_email)) {
            $orderForMail = $order;
            app()->terminating(static function () use ($orderForMail): void {
                app(ShopMailService::class)->sendOrderConfirmation($orderForMail);
            });
        }

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order, OrderService $orderService)
    {
        $mine = auth()->check() && $order->user_id === auth()->id();
        abort_unless($mine || in_array($order->order_code, session('placed_orders', []), true), 404);

        $order = $orderService->expireOrderIfOverdue($order);
        $order->load('details.product');

        return view('customer.checkout.success', compact('order'));
    }
}
