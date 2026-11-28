<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliveryCompletionNotificationAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public string $driverName;

    public function __construct(Order $order)
    {
        $this->order = $order;
        $this->driverName = $order->driver?->user?->name ?? 'Courier Rider';
    }

    public function build(): static
    {
        return $this->subject('✅ Ila Anju Success: Delivery Completed! (' . $this->order->tracking_number . ')')
            ->view('emails.admin-delivery-completed');
    }
}
