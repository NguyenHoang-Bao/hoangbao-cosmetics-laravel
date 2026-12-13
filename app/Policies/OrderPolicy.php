<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Policy (Lab 9 BT05): quyền của người dùng trên TỪNG đơn hàng.
 * Laravel tự tìm ra lớp này theo quy ước tên: App\Models\Order -> App\Policies\OrderPolicy.
 */
class OrderPolicy
{
    /** Chỉ chủ đơn được xem chi tiết */
    public function view(User $user, Order $order): bool
    {
        return $order->user_id === $user->id;
    }

    /** Chỉ chủ đơn được hủy, và đơn còn "Chờ xác nhận" (Order::can_cancel) */
    public function cancel(User $user, Order $order): Response
    {
        if (!$this->view($user, $order)) {
            return Response::deny();
        }

        if ($order->isPaid()) {
            return Response::deny('Đơn hàng đã được thanh toán, không thể tự hủy. Vui lòng liên hệ cửa hàng để hỗ trợ hoàn tiền.');
        }

        return $order->can_cancel
            ? Response::allow()
            : Response::deny('Đơn hàng đã được cửa hàng xử lý, không thể tự hủy. Vui lòng liên hệ hotline.');
    }
}
