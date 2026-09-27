<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\DeliveryArea;
use App\Models\Setting; // Added to read your saved recipient admin email
use App\Mail\NewOrderNotificationAlert; // Added to load your custom catering text card template
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // Added to safely boot up the Google SMTP dispatch client

class PlaceOrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'pickup_date'       => 'required|date',
            'pickup_time'       => 'required',
            'order_type'        => 'required',
            'recipient_name'    => 'required',
            'recipient_contact' => 'required',
            'address'           => 'required',
            'landmark'          => 'required',
            'delivery_area_id'  => 'required_if:order_type,delivery',
            'reference_number'  => 'required',
            'receipt_image'     => 'required|image'
        ]);

        $cart = Cart::with('items.menuItem')
            ->where('user_id', auth()->id())
            ->where('checked_out', false)
            ->first();

        if(!$cart || $cart->items->isEmpty()) {
            return back();
        }

        $foodTotal = 0;
        foreach($cart->items as $item) {
            $foodTotal += $item->menuItem->price * $item->quantity;
        }

        // CONDITIONAL LOGIC CHECK: Calculate delivery fee only if it is an active delivery order type
        if ($request->order_type === 'delivery') {
            $deliveryArea = DeliveryArea::findOrFail($request->delivery_area_id);
            $deliveryFeeValue = $deliveryArea->delivery_fee;
            $deliveryAreaIdValue = $deliveryArea->id;
        } else {
            // Default baseline values to 0 for standard Store Pickup selections
            $deliveryFeeValue = 0;
            $deliveryAreaIdValue = null; // Clears database entry field cleanly
        }

        $grandTotal = $foodTotal + $deliveryFeeValue;

        $eventDate = Carbon::parse($request->pickup_date);

        $daysAhead = now()->diffInDays($eventDate, false);

        $reservationType = $daysAhead >= 5 ? 'reservation' : 'regular';

        $trackingNumber = 'ILA-' . now()->format('Ymd') . rand(1000,9999);

        $order = Order::create([
            'tracking_number'   => $trackingNumber,
            'customer_id'       => auth()->id(),
            'delivery_type'     => $request->order_type,
            'pickup_date'       => $request->pickup_date,
            'pickup_time'       => $request->pickup_time,
            'recipient_name'    => $request->recipient_name,
            'recipient_contact' => $request->recipient_contact,
            'address'           => $request->address,
            'landmark'          => $request->landmark,
            'delivery_area_id'  => $deliveryAreaIdValue,
            'delivery_fee'      => $deliveryFeeValue,
            'order_type'        => $reservationType,
            'total_amount'      => $grandTotal,
            'payment_status'    => 'pending',
            'order_status'      => 'new'
        ]);

        foreach($cart->items as $item) {
            OrderItem::create([
                'order_id'    => $order->id,
                'item_name'   => $item->menuItem->name,
                'capacity'    => $item->menuItem->capacity,
                'price'       => $item->menuItem->price,
                'quantity'    => $item->quantity,
                'subtotal'    => $item->menuItem->price * $item->quantity
            ]);
        }

        $receiptPath = $request->file('receipt_image')->store('receipts', 'public');

        Payment::create([
            'order_id'         => $order->id,
            'reference_number' => $request->reference_number,
            'receipt_image'    => $receiptPath,
            'status'           => 'pending'
        ]);

        $cart->update([
            'checked_out' => true
        ]);

        // =========================================================================
        // 📨 AUTOMATED FREE EMAIL ALERT DISPATCH ENGINE (BACKGROUND LAYER)
        // =========================================================================
        try {
            // Read your saved settings database row to find your saved notification recipient address
            $siteSetting = Setting::first();
            $targetAdminEmail = $siteSetting && !empty($siteSetting->notification_email) 
                ? trim($siteSetting->notification_email) 
                : 'ignatiuskenn23@gmail.com'; // Soft fallback target if settings input field box is empty
                
            // Dispatches the background email card using your verified google app password tokens
            Mail::to($targetAdminEmail)->send(new NewOrderNotificationAlert($order));
        } catch (\Exception $mailException) {
            // Log error silently so your client checkout process never crashes or hangs if internet drops out
            \Log::error('Mail alert failure logs: ' . $mailException->getMessage());
        }

        return redirect('/customer?tab=tracker');
    }
}

