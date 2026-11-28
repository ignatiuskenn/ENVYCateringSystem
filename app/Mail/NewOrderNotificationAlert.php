<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewOrderNotificationAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build(): static
    {
        return $this->subject('🔔 Ila Anju Alert: New Order Received (' . $this->order->tracking_number . ')')
            ->view('emails.admin-new-order');
    }
}
