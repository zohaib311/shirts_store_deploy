<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Order $order) {}

    public function envelope(): Envelope
    {
        $subject = match ($this->order->order_status) {
            'shipped'   => 'Your Order Has Shipped — ' . $this->order->order_number,
            'delivered' => 'Your Order Has Been Delivered — ' . $this->order->order_number,
            'canceled'  => 'Your Order Was Canceled — ' . $this->order->order_number,
            default     => 'Order Update — ' . $this->order->order_number,
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'event.mail.order-status-mail',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
