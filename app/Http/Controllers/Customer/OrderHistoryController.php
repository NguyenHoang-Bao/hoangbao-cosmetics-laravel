<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderHistoryController extends Controller
{
    /**
     * Tra cứu đơn hàng.
     *  - Khách đã đăng nhập: xem danh sách đơn của mình (lọc theo trạng thái).
     *  - Chưa đăng nhập: form tra cứu bằng mã đơn + số điện thoại.
     */
    public function index(Request $request)
    {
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
    public function lookup(Request $request)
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

        return view('customer.orders.show', ['order' => $order, 'guest' => true]);
    }

    public function show(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        $order->load('details.product.brand');

        return view('customer.orders.show', ['order' => $order, 'guest' => false]);
    }

    /** Khách tự hủy đơn khi còn "Chờ xác nhận" (chưa trừ kho nên không phải hoàn kho) */
    public function cancel(Request $request, Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 404);

        if (!$order->can_cancel) {
            return back()->with('error', 'Đơn hàng đã được cửa hàng xử lý, không thể tự hủy. Vui lòng liên hệ hotline.');
        }

        $reason = trim((string) $request->input('cancel_reason'));
        $line = '[Khách hủy đơn - ' . now()->format('d/m/Y H:i') . ']' . ($reason ? ' Lý do: ' . $reason : '');

        $order->update([
            'status' => 'cancelled',
            'note'   => trim(($order->note ? $order->note . "\n" : '') . $line),
        ]);

        return back()->with('success', "Đã hủy đơn {$order->order_code}.");
    }
}
