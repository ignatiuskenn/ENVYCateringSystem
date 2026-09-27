<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliveryCompletionNotificationAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $driverName;

    /**
     * Create a new message instance layer.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // Securely pre-extracts the rider name string to bypass double quote string manipulation crashes
        $this->driverName = $order->driver && $order->driver->user 
            ? $order->driver->user->name 
            : 'Courier Rider';
    }

    /**
     * Build the premium confirmation email alert card.
     */
    public function build()
    {
        return $this->subject('✅ Ila Anju Success: Delivery Completed! (' . $this->order->tracking_number . ')')
                    ->html("
                        <div style='font-family: Arial, sans-serif; padding: 20px; background: #f0fdf4; text-align: left;'>
                            <div style='max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #bbf7d0; border-radius: 12px; padding: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.02);'>
                                <h2 style='margin: 0 0 4px 0; color: #16a34a; font-size: 20px; font-weight: 800; text-transform: uppercase;'>🎉 Order Delivered!</h2>
                                <p style='margin: 0 0 20px 0; font-size: 13px; color: #166534; font-weight: 600;'>SUCCESS: A rider has completed the delivery and handed over the catering tray bundles to the customer.</p>
                                
                                <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px;'>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600; width: 140px;'>Tracking ID:</td>
                                        <td style='padding: 8px 0; color: #1e293b; font-weight: 800;'>#{$this->order->tracking_number}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Customer Name:</td>
                                        <td style='padding: 8px 0; color: #1e293b; font-weight: 700;'>{$this->order->recipient_name}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Assigned Rider:</td>
                                        <td style='padding: 8px 0; color: #2563eb; font-weight: 700;'>{$this->driverName}</td>
                                    </tr>
                                    <tr>
                                        <td style='padding: 8px 0; color: #64748b; font-weight: 600;'>Fulfillment Location:</td>
                                        <td style='padding: 8px 0; color: #1e293b; font-weight: 600;'>{$this->order->address}</td>
                                    </tr>
                                    <tr style='border-top: 1px solid #bbf7d0;'>
                                        <td style='padding: 12px 0 0 0; color: #1e293b; font-weight: 800;'>Total Transaction:</td>
                                        <td style='padding: 12px 0 0 0; color: #16a34a; font-weight: 800; font-size: 16px;'>PHP " . number_format($this->order->total_amount, 2) . "</td>
                                    </tr>
                                </table>

                                <div style='text-align: center; margin-top: 24px; border-top: 1px solid #bbf7d0; padding-top: 20px;'>
                                    <a href='" . url('/admin?tab=orders') . "' style='background: #16a34a; color: #ffffff; text-decoration: none; padding: 12px 24px; font-weight: 700; font-size: 13.5px; border-radius: 6px; display: inline-block;'>View Completed Admin Logs</a>
                                </div>
                            </div>
                        </div>
                    ");
    }
}
