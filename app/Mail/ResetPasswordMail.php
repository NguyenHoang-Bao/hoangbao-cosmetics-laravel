<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email đặt lại mật khẩu gửi qua SMTP (tương đương MimeMessage trong JavaMail).
 */
class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $resetUrl,
        public readonly int $expireMinutes = 60,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Shop Cosmetics] Yêu cầu đặt lại mật khẩu tài khoản',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
            with: [
                'user'          => $this->user,
                'resetUrl'      => $this->resetUrl,
                'expireMinutes' => $this->expireMinutes,
                'hotline'       => (string) config('shop.hotline'),
                'shopEmail'     => (string) config('shop.email'),
            ],
        );
    }
}
