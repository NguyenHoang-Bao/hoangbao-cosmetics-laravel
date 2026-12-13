<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\SepayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Trang hiển thị mã VietQR, polling kiểm tra trạng thái thanh toán & hủy đơn QR chưa trả tiền.
 */
class PaymentController extends Controller
{
    public function show(Order $order, OrderService $orderService, SepayService $sepayService)
    {
        $this->ensureCanAccessOrder($order);

        $order = $orderService->expireOrderIfOverdue($order);

        if (!$order->isBankTransfer()) {
            return redirect()->route('checkout.success', $order);
        }

        if ($order->isPaid()) {
            return redirect()->route('checkout.success', $order)
                ->with('success', "Đơn hàng {$order->order_code} đã được thanh toán thành công!");
        }

        $order->load('details.product');

        $remainingSeconds = 0;
        if ($order->status === 'pending' && $order->payment_expired_at !== null) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($order->payment_expired_at, false));
        }

        return view('customer.checkout.payment', [
            'order'            => $order,
            'qrUrl'            => $sepayService->buildQrUrl($order),
            'bankName'         => (string) config('sepay.bank_name', 'Vietcombank'),
            'bankCode'         => (string) config('sepay.bank_code', 'VCB'),
            'accountNo'        => (string) config('sepay.account_no'),
            'accountName'      => (string) config('sepay.account_name'),
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    /** API JSON cho Frontend polling mỗi 3 giây trên trang VietQR */
    public function status(Order $order, OrderService $orderService): JsonResponse
    {
        $this->ensureCanAccessOrder($order);

        $order = $orderService->expireOrderIfOverdue($order);

        $remainingSeconds = 0;
        if ($order->status === 'pending' && $order->isPaymentPending() && $order->payment_expired_at !== null) {
            $remainingSeconds = max(0, (int) now()->diffInSeconds($order->payment_expired_at, false));
        }

        return response()->json([
            'order_code'           => $order->order_code,
            'status'               => $order->status,
            'status_label'         => $order->status_label,
            'payment_status'       => $order->payment_status,
            'payment_status_label' => $order->payment_status_label,
            'is_paid'              => $order->isPaid(),
            'is_expired'           => $order->payment_status === Order::PAYMENT_EXPIRED || $order->status === 'cancelled',
            'remaining_seconds'    => $remainingSeconds,
            'redirect_url'         => $order->isPaid() ? route('checkout.success', $order) : null,
        ]);
    }

    /** Cho phép khách hàng (kể cả guest vừa đặt đơn trong session) hủy đơn QR chưa thanh toán */
    public function cancel(Request $request, Order $order, OrderService $orderService)
    {
        $this->ensureCanAccessOrder($order);

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $orderService->cancelByCustomer($order, $validated['cancel_reason'] ?? 'Hủy thanh toán VietQR');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.payment', $order)
            ->with('success', "Đã hủy đơn {$order->order_code}.");
    }

    private function ensureCanAccessOrder(Order $order): void
    {
        $isOwner = auth()->check() && $order->user_id === auth()->id();
        $inGuestSession = in_array($order->order_code, session('placed_orders', []), true);

        abort_unless($isOwner || $inGuestSession, 404);
    }
}
