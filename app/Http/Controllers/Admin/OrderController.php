<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Driver;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with([
            'customer',
            'items',
            'payment',
            'driver.user'
        ])
        ->latest()
        ->get();
    }

    public function accept(Order $order)
    {
        $order->update([

            'payment_status' => 'verified',

            'order_status' => 'preparing'

        ]);

        if($order->payment)
        {
            $order->payment->update([

                'status' => 'verified'

            ]);
        }

        return back();
    }

    public function reject(Request $request, Order $order)
    {
        // 🚀 RELATIONSHIP ROUTING FIXED: Swapped 'user' for your actual model name 'customer'
        $order->load('customer');

        // Path 1: Process Option - Fake / Unverified Receipt
        if ($request->rejection_type === 'fake') {
            $order->update([
                'order_status' => 'rejected',
                'payment_status' => 'fraud_denied',
                'rejection_reason' => 'We cannot verify your GCash reference number. Please try ordering again with a valid payment.'
            ]);

            if ($order->payment) {
                $order->payment->update([
                    'status' => 'rejected',
                    'rejection_reason' => 'Fake / Unverified GCash Reference Code'
                ]);
            }

            // 🚀 Safety check using your correct customer relationship mapping
            if ($order->customer && $order->customer->email) {
                \Illuminate\Support\Facades\Mail::to($order->customer->email)
                    ->send(new \App\Mail\CustomerOrderRejected($order));
            }

            return back()->with('error', 'Order marked as Fraud and Rejected successfully.');
        }

        // Path 2: Process Option - Event Date Fully Booked (Simultaneous Refund)
        $request->validate([
            'refund_reference_number' => 'required|string',
            'refund_receipt_image' => 'required|image|mimes:jpeg,png,jpg'
        ]);

        // Stores your screenshot into your public storage/refunds directory folder links
        $refundPath = $request->file('refund_receipt_image')->store('refunds', 'public');

        $order->update([
            'order_status' => 'rejected',
            'payment_status' => 'refunded', // Instant simultaneous state toggle
            'rejection_reason' => 'We are sorry, but our kitchen is already full for this date. We sent your GCash refund back.',
            'refund_reference_number' => $request->refund_reference_number,
            'refund_receipt_image' => $refundPath
        ]);

        if ($order->payment) {
            $order->payment->update([
                'status' => 'rejected',
                'rejection_reason' => 'Event Date Fully Booked - Refund Processed'
            ]);
        }

        // 🚀 Safety check using your correct customer relationship mapping
        if ($order->customer && $order->customer->email) {
            \Illuminate\Support\Facades\Mail::to($order->customer->email)
                ->send(new \App\Mail\CustomerOrderRejectedFull($order));
        }

        return back()->with('success', 'Order rejected and simultaneous refund logged successfully.');
    }

    public function ready(Order $order)
    {
        $order->update([
            'order_status' => 'ready'
        ]);

        return back();
    }

    public function startDelivery(Order $order)
    {
        $order->update([

            'order_status' => 'delivery'

        ]);

        return back();
    }

    public function completeOrder(Order $order)
    {
        $order->update([
            'order_status' => 'completed'
        ]);

        return back()->with(
            'success',
            'Order marked as completed.'
        );
    }

    public function assignDriver(
        Request $request,
        Order $order
    )
    {
        $driver = Driver::findOrFail(
            $request->driver_id
        );

        $driver->update([
            'status' => 'on_delivery'
        ]);

        $order->update([

            'driver_id' => $driver->id,

            'assigned_at' => now()

        ]);

        return back();
    }

    public function processCustomerRefund(Request $request, Order $order)
    {
        // 🚀 RELATIONSHIP ROUTING FIXED: Changed 'user' to 'customer'
        $order->load('customer');

        $request->validate([
            'refund_reference_number' => 'required|string',
            'refund_receipt_image' => 'required|image|mimes:jpeg,png,jpg'
        ]);

        // Dumps the image assets securely into your refunds directory folder
        $refundPath = $request->file('refund_receipt_image')->store('refunds', 'public');

        $order->update([
            'payment_status' => 'refunded', // Shifts status parameters to success metrics
            'refund_reference_number' => $request->refund_reference_number,
            'refund_receipt_image' => $refundPath
        ]);

        // 🚀 Safety check using your correct customer relationship mapping
        if ($order->customer && $order->customer->email) {
            \Illuminate\Support\Facades\Mail::to($order->customer->email)
                ->send(new \App\Mail\CustomerOrderRefunded($order));
        }

        return back();
    }

}