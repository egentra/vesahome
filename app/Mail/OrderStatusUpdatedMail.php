<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function build()
    {
        $mailLocale = (string) ($this->order->order_locale ?: config('app.fallback_locale', 'tr'));
        app()->setLocale($mailLocale);

        $statusLabel = (string) match ($this->order->status) {
            'approved' => __('mail.order_status.approved'),
            'shipped' => __('mail.order_status.shipped'),
            'delivered' => __('mail.order_status.delivered'),
            'cancelled' => __('mail.order_status.cancelled'),
            default => __('mail.order_status.updated'),
        };

        return $this->subject($statusLabel . ' • ' . $this->order->order_number)
            ->view('emails.order-status-updated')
            ->with([
                'order' => $this->order,
                'statusLabel' => $statusLabel,
                'locale' => $mailLocale,
            ]);
    }
}

