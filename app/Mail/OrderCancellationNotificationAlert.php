<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCancellationNotificationAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Build the high-contrast corporate cancellation email card.
     */
    public function build()
    {
        return $this->subject('🚨 Ila Anju ALERT: Order Cancellation Received (' . $this->order->tracking_number . ')')
                    ->html("
                        <div style='font-family: Arial, sans-serif; padding: 20px; background: #fff5f5; text-align: left;'>
                            <div style='max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #fee2e2; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);'>
                                <h2 style='margin: 0 0 4px 0; color: #dc2626; font-size: 20px; font-weight: 800; text-transform: uppercase;'>🚫 Booking Cancelled!</h2>
                                <p style='margin: 0 0 20px 0; font-size: 13px; color: #7f1d1d; font-weight: 600;'>A customer has cancelled an upcoming reservation. Stop all ingredient prep for this order.</p>
                                
                                <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;'>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600; width: 140px;'>Tracking ID:</td>
                                        <td style='padding: 8px 0; color: #dc2626; font-weight: 800;'>#{$this->order->tracking_number}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Customer Name:</td>
                                        <td style='padding: 8px 0; color: #1e293b; font-weight: 700;'>{$this->order->recipient_name}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Contact Number:</td>
                                        <td style='padding: 8px 0; color: #1e293b; font-weight: 700;'>{$this->order->recipient_contact}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Was Scheduled For:</td>
                                        <td style='padding: 8px 0; color: #b91c1c; font-weight: 800;'>{$this->order->pickup_date} at {$this->order->pickup_time}</td>
                                    </tr>
                                    <tr style='border-top: 1px solid #fee2e2;'>
                                        <td style='padding: 12px 0 0 0; color: #64748b; font-weight: 600;'>Refund Status:</td>
                                        <td style='padding: 12px 0 0 0; color: #dc2626; font-weight: 800; font-size: 14px;'>Awaiting Admin Ledger Review</td>
                                    </tr>
                                </table>

                                <div style='text-align: center; margin-top: 24px; border-top: 1px solid #fee2e2; padding-top: 20px;'>
                                    <a href='" . url('/admin?tab=orders') . "' style='background: #dc2626; color: #ffffff; text-decoration: none; padding: 12px 24px; font-weight: 700; font-size: 13.5px; border-radius: 6px; display: inline-block;'>Open Dashboard Order Tab</a>
                                </div>
                            </div>
                        </div>
                    ");
    }
}
