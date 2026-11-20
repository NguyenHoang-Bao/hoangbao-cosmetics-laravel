<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Quy trình xử lý đơn (trạng thái hiện tại => các trạng thái được phép chuyển tới).
     *   pending (Chờ xác nhận) -> processing (Đang xử lý) -> shipping (Đang giao) -> completed (Hoàn thành)
     *   Ở bất kỳ bước nào trước khi hoàn thành đều có thể Hủy đơn.
     */
    public const TRANSITIONS = [
        'pending'    => ['processing', 'cancelled'],
        'processing' => ['shipping', 'cancelled'],
        'shipping'   => ['completed', 'cancelled'],
        'completed'  => [],
        'cancelled'  => [],
    ];

    public const STATUS_LABELS = [
        'pending'    => 'Chờ xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy',
    ];

    // Danh sách đơn hàng: lọc theo trạng thái, tìm theo mã đơn / tên / SĐT, lọc theo ngày
    public function index(Request $request)
    {
        $status  = $request->query('status');
        $keyword = trim((string) $request->query('keyword'));

        $orders = Order::query()
            ->withCount('details')
            ->when(isset(self::STATUS_LABELS[$status ?? '']), fn ($q) => $q->where('status', $status))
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
            'orders'       => $orders,
            'statusCounts' => $statusCounts,
            'statusLabels' => self::STATUS_LABELS,
            'currentStatus'=> $status,
        ]);
    }

    // Chi tiết 1 đơn hàng: thông tin khách + các sản phẩm trong đơn
    public function show(Order $order)
    {
        $order->load(['details.product.brand', 'user']);

        $nextStatuses = self::TRANSITIONS[$order->status] ?? [];

        return view('staff.orders.show', [
            'order'        => $order,
            'nextStatuses' => $nextStatuses,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    /**
     * Cập nhật trạng thái đơn.
     *  - pending -> processing (Duyệt đơn): kiểm tra & TRỪ tồn kho.
     *  - processing/shipping -> cancelled: HOÀN lại tồn kho đã trừ.
     *  - pending -> cancelled: chưa trừ kho nên không cần hoàn.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $allowed = self::TRANSITIONS[$order->status] ?? [];

        $validated = $request->validate([
            'status'        => ['required', Rule::in($allowed)],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái mới.',
            'status.in'       => 'Không thể chuyển đơn từ "' . (self::STATUS_LABELS[$order->status] ?? $order->status) . '" sang trạng thái này.',
        ]);

        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use ($order, $newStatus, $validated) {
                // Khóa dòng đơn hàng để tránh 2 nhân viên cùng xử lý 1 đơn
                $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
                $oldStatus = $locked->status;

                if (!in_array($newStatus, self::TRANSITIONS[$oldStatus] ?? [], true)) {
                    throw new \RuntimeException('Đơn hàng vừa được người khác cập nhật, vui lòng tải lại trang.');
                }

                $details = $locked->details()->get();

                // Duyệt đơn -> trừ kho
                if ($oldStatus === 'pending' && $newStatus === 'processing') {
                    foreach ($details as $item) {
                        $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                        if (!$product) {
                            throw new \RuntimeException("Sản phẩm #{$item->product_id} không còn tồn tại.");
                        }
                        if ($product->stock < $item->quantity) {
                            throw new \RuntimeException(
                                "Không đủ hàng: \"{$product->name}\" chỉ còn {$product->stock}, đơn cần {$item->quantity}."
                            );
                        }

                        $product->decrement('stock', $item->quantity);
                    }
                }

                // Hủy đơn đã duyệt -> hoàn kho
                if (in_array($oldStatus, ['processing', 'shipping'], true) && $newStatus === 'cancelled') {
                    foreach ($details as $item) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }

                $data = ['status' => $newStatus];

                // Ghi lý do hủy vào ghi chú đơn
                if ($newStatus === 'cancelled') {
                    $reason = $validated['cancel_reason'] ?? null;
                    $line = '[Hủy bởi NV ' . auth()->user()->name . ' - ' . now()->format('d/m/Y H:i') . ']'
                        . ($reason ? ' Lý do: ' . $reason : '');
                    $data['note'] = trim(($locked->note ? $locked->note . "\n" : '') . $line);
                }

                $locked->update($data);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Đơn {$order->order_code} đã chuyển sang \"" . self::STATUS_LABELS[$newStatus] . '".');
    }
}
