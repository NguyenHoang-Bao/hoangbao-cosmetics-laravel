<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use RuntimeException;

class OrderHistoryController extends Controller
{
    /**
     * Tra cứu đơn hàng.
     *  - Khách đã đăng nhập: xem danh sách đơn của mình (lọc theo trạng thái).
     *  - Chưa đăng nhập: form tra cứu bằng mã đơn + số điện thoại.
     */
    public function index(Request $request, OrderService $orderService)
    {
        $orderService->expirePendingPaymentOrders();

        $orders = null;
        $status = $request->query('status');

        if (auth()->check() && auth()->user()->isCustomer()) {
            $orders = Order::where('user_id', auth()->id())
                ->withCount('details')
                ->with('details.product')
                ->when(isset(Order::STATUS_LABELS[$status ?? '']), fn ($q) => $q->where('status', $status))
                ->latest()
                ->paginate(8)
                ->withQueryString();
        }

        return view('customer.orders.history', [
            'orders'       => $orders,
            'status'       => $status,
            'statusLabels' => Order::STATUS_LABELS,
        ]);
    }

    /** Tra cứu nhanh theo mã đơn + SĐT (cho khách vãng lai) */
    public function lookup(Request $request, OrderService $orderService)
    {
        $data = $request->validate([
            'order_code' => ['required', 'string', 'max:50'],
            'phone'      => ['required', 'string', 'max:20'],
        ], [
            'order_code.required' => 'Vui lòng nhập mã đơn hàng.',
            'phone.required'      => 'Vui lòng nhập số điện thoại nhận hàng.',
        ]);

        $order = Order::with('details.product')
            ->where('order_code', strtoupper(trim($data['order_code'])))
            ->where('customer_phone', trim($data['phone']))
            ->first();

        if (!$order) {
            return redirect()->route('orders.history')->withInput()
                ->with('error', 'Không tìm thấy đơn hàng. Vui lòng kiểm tra lại mã đơn và số điện thoại.');
        }

        $order = $orderService->expireOrderIfOverdue($order);

        // Nếu đơn còn chờ thanh toán QR, ghi nhận vào session để guest có thể mở lại trang QR
        if ($order->needsOnlinePayment()) {
            $placed = session('placed_orders', []);
            if (!in_array($order->order_code, $placed, true)) {
                session()->push('placed_orders', $order->order_code);
            }
        }

        return view('customer.orders.show', ['order' => $order, 'guest' => true]);
    }

    public function show(Order $order, OrderService $orderService)
    {
        $this->authorize('view', $order); // OrderPolicy::view, không đạt -> 403

        $order = $orderService->expireOrderIfOverdue($order);
        $order->load('details.product.brand');

        return view('customer.orders.show', ['order' => $order, 'guest' => false]);
    }

    /** Khách tự hủy đơn khi còn "Chờ xác nhận" (chưa trừ kho & chưa thanh toán) */
    public function cancel(Request $request, Order $order, OrderService $service)
    {
        // OrderPolicy::cancel: phải là chủ đơn, đơn còn "Chờ xác nhận" VÀ chưa thanh toán, không đạt -> 403
        $this->authorize('cancel', $order);

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $service->cancelByCustomer($order, $validated['cancel_reason'] ?? null);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Đã hủy đơn {$order->order_code}.");
    }
}
