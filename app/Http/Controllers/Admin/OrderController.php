<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // Danh sách đơn hàng + tìm kiếm + lọc trạng thái / thanh toán + lọc ngày + phân trang
    public function index(Request $request, OrderService $orderService)
    {
        $orderService->expirePendingPaymentOrders();

        $filters = $request->only(['search', 'status', 'payment_status', 'payment_method', 'from', 'to']);

        $orders = Order::withCount('details')
            ->when($filters['search'] ?? null, function ($query, $search) {
                // Tìm theo mã đơn, tên hoặc SĐT khách (gom trong 1 nhóm điều kiện OR)
                $query->where(function ($q) use ($search) {
                    $q->where('order_code', 'like', "%{$search}%")
                      ->orWhere('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['payment_status'] ?? null, fn ($query, $ps) => $query->where('payment_status', $ps))
            ->when($filters['payment_method'] ?? null, fn ($query, $pm) => $query->where('payment_method', $pm))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    // Chi tiết đơn hàng
    public function show(Order $order, OrderService $orderService)
    {
        $order = $orderService->expireOrderIfOverdue($order);
        // Eager load: chi tiết đơn + sản phẩm + khách đặt + lịch sử giao dịch SePay
        $order->load(['details.product', 'user', 'paymentTransactions' => fn ($q) => $q->latest()]);

        return view('admin.orders.show', compact('order'));
    }

    // Cập nhật trạng thái đơn hàng
    public function updateStatus(Request $request, Order $order, OrderService $service)
    {
        // Chỉ cho phép chuyển sang các trạng thái hợp lệ theo quy trình (xem Order::nextStatuses)
        $validated = $request->validate([
            'status'        => ['required', Rule::in($order->nextStatuses())],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in'       => 'Không thể chuyển đơn từ "' . $order->status_label . '" sang trạng thái này.',
        ]);

        // Trừ kho khi duyệt / hoàn kho khi hủy được xử lý trong OrderService (dùng chung với Staff)
        try {
            $order = $service->changeStatus($order, $validated['status'], $request->user(), $validated['cancel_reason'] ?? null);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Đã cập nhật trạng thái đơn ' . $order->order_code . ' thành "' . $order->status_label . '".');
    }

    // Xác nhận đã hoàn tiền cho đơn đã hủy có payment_status = refund_pending
    public function markRefunded(Request $request, Order $order, OrderService $service)
    {
        $validated = $request->validate([
            'refund_note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $service->markRefunded($order, $request->user(), $validated['refund_note'] ?? null);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Đã xác nhận hoàn tiền cho đơn ' . $order->order_code . '.');
    }
}
