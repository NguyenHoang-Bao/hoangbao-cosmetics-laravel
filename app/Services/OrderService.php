<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Xử lý chuyển trạng thái đơn hàng gắn với tồn kho.
 * Dùng chung cho Admin và Staff để việc trừ / hoàn kho chỉ nằm ở MỘT nơi.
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
     *  - pending -> processing (Duyệt đơn): kiểm tra & TRỪ tồn kho.
     *  - processing/shipping -> cancelled: HOÀN lại tồn kho đã trừ.
     *  - pending -> cancelled: chưa trừ kho nên không cần hoàn.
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

            $details = $locked->details()->get();

            // Duyệt đơn -> trừ kho
            if ($oldStatus === 'pending' && $newStatus === 'processing') {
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

            // Hủy đơn đã duyệt -> hoàn kho
            if (in_array($oldStatus, ['processing', 'shipping'], true) && $newStatus === 'cancelled') {
                foreach ($details as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $data = ['status' => $newStatus];

            // Ghi lý do hủy vào ghi chú đơn
            if ($newStatus === 'cancelled') {
                $who  = $actor->isAdmin() ? 'Admin' : 'NV';
                $line = "[Hủy bởi {$who} {$actor->name} - " . now()->format('d/m/Y H:i') . ']'
                    . ($cancelReason ? ' Lý do: ' . $cancelReason : '');
                $data['note'] = trim(($locked->note ? $locked->note . "\n" : '') . $line);
            }

            $locked->update($data);

            return $locked;
        });
    }
}
