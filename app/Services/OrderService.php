<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Xử lý chuyển trạng thái đơn hàng gắn với tồn kho & trạng thái thanh toán.
 * Dùng chung cho Admin, Staff và SePay Webhook để logic trừ / hoàn kho nằm ở MỘT nơi.
 *
 *   pending (Chờ xác nhận) -> processing (Đang xử lý) -> shipping (Đang giao) -> completed (Hoàn thành)
 *   Ở bất kỳ bước nào trước khi hoàn thành đều có thể Hủy đơn.
 */
class OrderService
{
    /** Trạng thái hiện tại => các trạng thái được phép chuyển tới */
    public const TRANSITIONS = [
        'pending'    => ['processing', 'cancelled'],
        'processing' => ['shipping', 'cancelled'],
        'shipping'   => ['completed', 'cancelled'],
        'completed'  => [],
        'cancelled'  => [],
    ];

    /** Trả về mảng MÃ các trạng thái tiếp theo hợp lệ */
    public static function nextStatuses(string $status): array
    {
        return self::TRANSITIONS[$status] ?? [];
    }

    /**
     * Chuyển trạng thái đơn trong 1 transaction.
     *  - pending -> processing (Duyệt đơn): kiểm tra thanh toán (nếu BANK_TRANSFER), kiểm tra & TRỪ tồn kho.
     *  - shipping -> completed: nếu là COD và chưa đánh dấu paid thì tự cập nhật payment_status = paid.
     *  - processing/shipping -> cancelled: HOÀN lại tồn kho đã trừ.
     *  - pending -> cancelled: chưa trừ kho nên không cần hoàn.
     *  - Hủy đơn đã thanh toán (paid): chuyển payment_status -> refund_pending để Admin hoàn tiền.
     *
     * @throws RuntimeException khi chuyển trạng thái không hợp lệ hoặc không đủ hàng
     */
    public function changeStatus(Order $order, string $newStatus, User $actor, ?string $cancelReason = null): Order
    {
        return DB::transaction(function () use ($order, $newStatus, $actor, $cancelReason) {
            // Khóa dòng đơn hàng để tránh 2 người cùng xử lý 1 đơn
            $locked    = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $locked->status;

            // Kiểm tra lại transition SAU KHI đã khóa (trạng thái có thể vừa bị người khác đổi)
            if (!in_array($newStatus, self::nextStatuses($oldStatus), true)) {
                throw new RuntimeException('Đơn hàng vừa được người khác cập nhật, vui lòng tải lại trang.');
            }

            // Chặn duyệt thủ công đơn chuyển khoản online chưa thanh toán
            if ($oldStatus === 'pending' && $newStatus === 'processing' && $locked->isBankTransfer() && !$locked->isPaid()) {
                throw new RuntimeException('Đơn chuyển khoản chưa được thanh toán qua SePay/VietQR, không thể duyệt.');
            }

            // Sắp xếp theo product_id tăng dần để tránh deadlock khi khóa nhiều dòng Product
            $details = $locked->details()->orderBy('product_id')->get();

            // Duyệt đơn -> trừ kho
            if ($oldStatus === 'pending' && $newStatus === 'processing') {
                $this->deductStockForDetails($details);
            }

            // Hủy đơn đã duyệt -> hoàn kho (khóa dòng theo thứ tự product_id tăng dần)
            if (in_array($oldStatus, ['processing', 'shipping'], true) && $newStatus === 'cancelled') {
                $this->restoreStockForDetails($details);
            }

            $data = ['status' => $newStatus];

            // Hoàn thành đơn COD -> tự động ghi nhận đã thanh toán
            if ($newStatus === 'completed' && !$locked->isPaid()) {
                $data['payment_status'] = Order::PAYMENT_PAID;
                $data['paid_at']        = now();
            }

            // Hủy đơn (ở bất kỳ bước nào) -> hoàn suất mua Đợt sale & lượt Mã giảm giá + xử lý trạng thái thanh toán
            if ($newStatus === 'cancelled') {
                $this->releasePromotionsAndVoucher($locked, $details);

                if ($locked->isPaid()) {
                    $data['payment_status'] = Order::PAYMENT_REFUND_PENDING;
                } elseif ($locked->isPaymentPending()) {
                    $data['payment_status'] = Order::PAYMENT_UNPAID;
                }

                $who  = $actor->isAdmin() ? 'Admin' : 'NV';
                $line = "[Hủy bởi {$who} {$actor->name} - " . now()->format('d/m/Y H:i') . ']'
                    . ($cancelReason ? ' Lý do: ' . $cancelReason : '');

                if ($locked->isPaid()) {
                    $line .= ' [Cần hoàn tiền: ' . number_format($locked->total_amount, 0, ',', '.') . '₫]';
                }

                $data['note'] = trim(($locked->note ? $locked->note . "\n" : '') . $line);
            }

            $locked->update($data);

            return $locked;
        });
    }

    /**
     * Admin xác nhận đã hoàn tiền cho đơn hủy đã thanh toán (refund_pending -> refunded).
     */
    public function markRefunded(Order $order, User $actor, ?string $refundNote = null): Order
    {
        return DB::transaction(function () use ($order, $actor, $refundNote) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->payment_status !== Order::PAYMENT_REFUND_PENDING) {
                throw new RuntimeException('Đơn hàng không ở trạng thái chờ hoàn tiền.');
            }

            $reason = trim((string) $refundNote);
            $line   = "[Hoàn tiền bởi Admin {$actor->name} - " . now()->format('d/m/Y H:i') . ']'
                . ($reason !== '' ? ' Ghi chú: ' . $reason : '');

            $locked->update([
                'payment_status' => Order::PAYMENT_REFUNDED,
                'note'           => trim(($locked->note ? $locked->note . "\n" : '') . $line),
            ]);

            return $locked;
        });
    }

    /**
     * Khách hàng tự hủy đơn trong 1 transaction có khóa dòng.
     * Chỉ hủy được khi đơn vẫn đang 'pending' (chưa trừ kho) VÀ chưa thanh toán.
     *
     * @throws RuntimeException khi đơn hàng không còn ở trạng thái cho phép hủy
     */
    public function cancelByCustomer(Order $order, ?string $cancelReason = null): Order
    {
        return DB::transaction(function () use ($order, $cancelReason) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->isPaid()) {
                throw new RuntimeException(
                    'Đơn hàng đã được thanh toán, không thể tự hủy. Vui lòng liên hệ cửa hàng để hỗ trợ hoàn tiền.'
                );
            }

            if ($locked->status !== 'pending') {
                throw new RuntimeException(
                    'Đơn hàng đã được cửa hàng xử lý, không thể tự hủy. Vui lòng liên hệ hotline.'
                );
            }

            $reason = trim((string) $cancelReason);
            $line   = '[Khách hủy đơn - ' . now()->format('d/m/Y H:i') . ']'
                . ($reason !== '' ? ' Lý do: ' . $reason : '');

            $details = $locked->details()->get();
            $this->releasePromotionsAndVoucher($locked, $details);

            $data = [
                'status' => 'cancelled',
                'note'   => trim(($locked->note ? $locked->note . "\n" : '') . $line),
            ];

            if ($locked->isPaymentPending()) {
                $data['payment_status'] = Order::PAYMENT_UNPAID;
            }

            $locked->update($data);

            return $locked;
        });
    }

    /**
     * Kiểm tra và tự động hủy 1 đơn QR nếu đã quá hạn thanh toán (lazy-check trên trang QR / status polling).
     */
    public function expireOrderIfOverdue(Order $order): Order
    {
        if (!$order->isPaymentExpired() || $order->status !== 'pending') {
            return $order;
        }

        return DB::transaction(function () use ($order) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (
                $locked->status !== 'pending'
                || !$locked->isBankTransfer()
                || $locked->payment_status !== Order::PAYMENT_PENDING
                || $locked->payment_expired_at === null
                || now()->lt($locked->payment_expired_at)
            ) {
                return $locked;
            }

            $details = $locked->details()->get();
            $this->releasePromotionsAndVoucher($locked, $details);

            $line = '[Hệ thống tự động hủy - ' . now()->format('d/m/Y H:i') . '] Quá hạn thanh toán VietQR.';

            $locked->update([
                'status'         => 'cancelled',
                'payment_status' => Order::PAYMENT_EXPIRED,
                'note'           => trim(($locked->note ? $locked->note . "\n" : '') . $line),
            ]);

            return $locked;
        });
    }

    /**
     * Quét & tự động hủy toàn bộ đơn VietQR quá hạn thanh toán để trả lại tồn kho khả dụng, suất sale & voucher.
     */
    public function expirePendingPaymentOrders(): int
    {
        $overdueOrders = Order::where('status', 'pending')
            ->where('payment_method', 'BANK_TRANSFER')
            ->where('payment_status', Order::PAYMENT_PENDING)
            ->whereNotNull('payment_expired_at')
            ->where('payment_expired_at', '<=', now())
            ->get();

        $expiredCount = 0;

        foreach ($overdueOrders as $order) {
            $updated = $this->expireOrderIfOverdue($order);
            if ($updated->status === 'cancelled' && $updated->payment_status === Order::PAYMENT_EXPIRED) {
                $expiredCount++;
            }
        }

        return $expiredCount;
    }

    /**
     * Kiểm tra & trừ tồn kho cho danh sách OrderDetail (đã sắp xếp theo product_id tăng dần).
     * Gọi bên trong DB::transaction.
     *
     * @throws RuntimeException khi thiếu hàng
     */
    public function deductStockForDetails($details): void
    {
        foreach ($details as $item) {
            $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

            if (!$product) {
                throw new RuntimeException("Sản phẩm #{$item->product_id} không còn tồn tại.");
            }
            if ($product->stock < $item->quantity) {
                throw new RuntimeException(
                    "Không đủ hàng: \"{$product->name}\" chỉ còn {$product->stock}, đơn cần {$item->quantity}."
                );
            }

            $product->decrement('stock', $item->quantity);
        }
    }

    /** Hoàn tồn kho cho danh sách OrderDetail theo thứ tự product_id tăng dần */
    private function restoreStockForDetails($details): void
    {
        foreach ($details as $item) {
            $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
            if ($product) {
                $product->increment('stock', $item->quantity);
            }
        }
    }

    /**
     * Hoàn lại suất mua của Đợt sale (promotions.used_count) và lượt dùng Voucher (vouchers.used_count)
     * khi đơn hàng bị hủy. Luôn chạy bên trong transaction đã khóa dòng đơn hàng.
     */
    private function releasePromotionsAndVoucher(Order $order, $details): void
    {
        $promoQty = [];
        foreach ($details as $item) {
            if ($item->promotion_id !== null) {
                $promoQty[$item->promotion_id] = ($promoQty[$item->promotion_id] ?? 0) + (int) $item->quantity;
            }
        }
        ksort($promoQty);

        foreach ($promoQty as $promoId => $qty) {
            $promo = Promotion::whereKey($promoId)->lockForUpdate()->first();
            if ($promo) {
                $promo->update(['used_count' => max(0, (int) $promo->used_count - $qty)]);
            }
        }

        if ($order->voucher_id !== null) {
            $voucher = Voucher::whereKey($order->voucher_id)->lockForUpdate()->first();
            if ($voucher) {
                $voucher->update(['used_count' => max(0, (int) $voucher->used_count - 1)]);
            }
        }

        app(PromotionService::class)->clearCache();
    }
}
