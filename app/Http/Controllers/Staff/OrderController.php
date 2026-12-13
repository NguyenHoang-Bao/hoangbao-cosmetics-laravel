<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Quy trình xử lý đơn (trạng thái hiện tại => các trạng thái được phép chuyển tới).
     *   pending (Chờ xác nhận) -> processing (Đang xử lý) -> shipping (Đang giao) -> completed (Hoàn thành)
     *   Ở bất kỳ bước nào trước khi hoàn thành đều có thể Hủy đơn.
     */
    public const TRANSITIONS = OrderService::TRANSITIONS;

    public const STATUS_LABELS = Order::STATUS_LABELS;

    // Danh sách đơn hàng: lọc theo trạng thái, thanh toán, tìm theo mã đơn / tên / SĐT, lọc theo ngày
    public function index(Request $request, OrderService $orderService)
    {
        $orderService->expirePendingPaymentOrders();

        $status        = $request->query('status');
        $paymentStatus = $request->query('payment_status');
        $keyword       = trim((string) $request->query('keyword'));

        $orders = Order::query()
            ->withCount('details')
            ->when(isset(self::STATUS_LABELS[$status ?? '']), fn ($q) => $q->where('status', $status))
            ->when(isset(Order::PAYMENT_STATUS_LABELS[$paymentStatus ?? '']), fn ($q) => $q->where('payment_status', $paymentStatus))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('order_code', 'like', "%{$keyword}%")
                        ->orWhere('customer_name', 'like', "%{$keyword}%")
                        ->orWhere('customer_phone', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->query('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->query('to')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusCounts = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('staff.orders.index', [
            'orders'        => $orders,
            'statusCounts'  => $statusCounts,
            'statusLabels'  => self::STATUS_LABELS,
            'currentStatus' => $status,
        ]);
    }

    // Chi tiết 1 đơn hàng: thông tin khách + các sản phẩm trong đơn + lịch sử giao dịch SePay
    public function show(Order $order, OrderService $orderService)
    {
        $order = $orderService->expireOrderIfOverdue($order);
        $order->load(['details.product.brand', 'user', 'paymentTransactions' => fn ($q) => $q->latest()]);

        $nextStatuses = $order->nextStatuses();

        return view('staff.orders.show', [
            'order'        => $order,
            'nextStatuses' => $nextStatuses,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    /**
     * Cập nhật trạng thái đơn.
     *  - pending -> processing (Duyệt đơn): kiểm tra thanh toán (nếu chuyển khoản), kiểm tra & TRỪ tồn kho.
     *  - processing/shipping -> cancelled: HOÀN lại tồn kho đã trừ.
     *  - pending -> cancelled: chưa trừ kho nên không cần hoàn.
     */
    public function updateStatus(Request $request, Order $order, OrderService $service)
    {
        $validated = $request->validate([
            'status'        => ['required', Rule::in($order->nextStatuses())],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái mới.',
            'status.in'       => 'Không thể chuyển đơn từ "' . (self::STATUS_LABELS[$order->status] ?? $order->status) . '" sang trạng thái này.',
        ]);

        $newStatus = $validated['status'];

        try {
            $service->changeStatus($order, $newStatus, $request->user(), $validated['cancel_reason'] ?? null);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Đơn {$order->order_code} đã chuyển sang \"" . self::STATUS_LABELS[$newStatus] . '".');
    }
}
