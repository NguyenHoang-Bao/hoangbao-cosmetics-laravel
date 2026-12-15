<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email xác nhận đơn hàng gửi cho khách (thành viên và khách vãng lai có nhập email).
 */
class OrderConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public readonly Order $order;

    public function __construct(Order $order)
    {
        $order->loadMissing('details');
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[Shop Cosmetics] Xác nhận đơn hàng {$this->order->order_code}",
        );
    }

    public function content(): Content
    {
        $trackingUrl = route('orders.lookup', [
            'order_code' => $this->order->order_code,
            'phone'      => $this->order->customer_phone,
        ]);

        return new Content(
            view: 'emails.order-confirmation',
            with: [
                'order'       => $this->order,
                'trackingUrl' => $trackingUrl,
                'hotline'     => (string) config('shop.hotline'),
                'address'     => (string) config('shop.address'),
            ],
        );
    }
}
