<?php

namespace App\Services;

use App\Mail\OrderConfirmationMail;
use App\Mail\ResetPasswordMail;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Dịch vụ gửi email tập trung qua SMTP/Mailer của Laravel (tương đương EmailService dùng JavaMailSender).
 * Bọc try-catch + ghi log rõ ràng để lỗi mạng / SMTP không làm sập luồng đặt hàng.
 */
class ShopMailService
{
    /**
     * Gửi email chứa liên kết đặt lại mật khẩu.
     * Trả về false nếu kết nối SMTP lỗi để Controller thông báo người dùng thử lại.
     */
    public function sendPasswordReset(User $user, string $resetUrl, int $expireMinutes = 60): bool
    {
        if (blank($user->email)) {
            return false;
        }

        try {
            Mail::to($user->email)->send(new ResetPasswordMail($user, $resetUrl, $expireMinutes));

            return true;
        } catch (Throwable $e) {
            Log::warning('Không gửi được email đặt lại mật khẩu', [
                'user_id' => $user->id,
                'mailer'  => config('mail.default'),
                'error'   => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Gửi email xác nhận đơn hàng sau khi đặt thành công.
     * Bỏ qua an toàn nếu đơn không có customer_email.
     */
    public function sendOrderConfirmation(Order $order): bool
    {
        $email = trim((string) $order->customer_email);
        if ($email === '') {
            return false;
        }

        try {
            Mail::to($email)->send(new OrderConfirmationMail($order));

            return true;
        } catch (Throwable $e) {
            Log::warning('Không gửi được email xác nhận đơn hàng', [
                'order_code' => $order->order_code,
                'mailer'     => config('mail.default'),
                'error'      => $e->getMessage(),
            ]);

            return false;
        }
    }
}
