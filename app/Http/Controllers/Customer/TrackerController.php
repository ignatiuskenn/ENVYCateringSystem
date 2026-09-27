<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Setting; // Added to look up your dashboard notification recipient email
use App\Mail\OrderCancellationNotificationAlert; // Added to load your custom red alert card template
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // Added to securely connect to Google SMTP

class TrackerController extends Controller
{
    /**
     * Handles the customer submitting a cancellation request form from their tracker screen.
     */
    public function cancelReservation(Order $order)
    {
        // 1. Safety Check: Verify that the logged-in customer owns this specific order row entry
        if ($order->customer_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // 2. Headroom Check: Calculate the days remaining until the catering pickup date
        $pickupDate = \Carbon\Carbon::parse($order->pickup_date);
        $daysUntilEvent = now()->startOfDay()->diffInDays($pickupDate->startOfDay(), false);

        // 3. Security Rule Constraint: Enforce your strict 5-day lockout limit
        if ($daysUntilEvent < 5) {
            return back()->with('error', 'Cannot cancel within 5 days of the event.');
        }

        // 4. Simultaneous Updates: Set status parameters to alert the administrator queue logs
        $order->update([
            'order_status' => 'cancelled',
            'payment_status' => 'refund_pending' // Moves the card directly into the admin's Cancelled tab
        ]);

        // =========================================================================
        // 🚨 AUTOMATED RED ALERT CANCELLATION EMAIL DISPATCH ENGINE
        // =========================================================================
        try {
            // Read your saved settings database row to find your private notification email address
            $siteSetting = Setting::first();
            $targetAdminEmail = $siteSetting && !empty($siteSetting->notification_email) 
                ? trim($siteSetting->notification_email) 
                : 'ignatiuskenn23@gmail.com'; // Safe fallback target address if settings textbox is blank
                
            // Dispatches the high-contrast notification card using your secure Google tokens
            Mail::to($targetAdminEmail)->send(new OrderCancellationNotificationAlert($order));
        } catch (\Exception $mailException) {
            // Log error silently so the customer interface never freezes if internet drops out mid-click
            \Log::error('Cancellation mail notification failure logs: ' . $mailException->getMessage());
        }

        return back()->with('success', 'Your reservation was cancelled. Please wait for admin to send your refund.');
    }
}
