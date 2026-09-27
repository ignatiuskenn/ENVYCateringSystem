<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Setting;
use App\Models\DeliveryArea;
use App\Models\BlackoutDate;
use Illuminate\Support\Facades\DB; // Forces structural database query safety maps

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();
        $menuItems = MenuItem::with('category')->get();

        $orders = Order::with(['items', 'payment'])
            ->where('customer_id', auth()->id())
            ->latest()
            ->get();

        $cart = Cart::with('items.menuItem')
            ->where('user_id', auth()->id())
            ->where('checked_out', false)
            ->first();

        $cartItems = $cart ? $cart->items : collect();

        $cartTotal = $cartItems->sum(function ($item) {
            return $item->menuItem->price * $item->quantity;
        });

        $setting = Setting::first();
        $deliveryAreas = DeliveryArea::all();

        // 🛑 NEW REVENUE SETTING: FETCH ACTIVE BLACKOUT CALENDAR STRINGS
        $blackoutDatesCollection = BlackoutDate::pluck('transparency_reason', 'blockout_date')->toArray();

        // --- DYNAMIC MATRIX CODING: CALCULATES BUSY CAPACITY CORES LIVE ---
        $maxOrdersLimit = $setting ? $setting->max_orders_per_day : 5;

        $busyDatesCollection = Order::whereNotIn('order_status', ['rejected', 'cancelled'])
            ->select('pickup_date', DB::raw('count(*) as total_orders'))
            ->groupBy('pickup_date')
            ->get()
            ->mapWithKeys(function ($item) use ($maxOrdersLimit) {
                return [$item->pickup_date => ($item->total_orders >= $maxOrdersLimit ? 'full' : 'available')];
            })->toArray();

        return view('customer.main', compact(
            'categories', 'menuItems', 'orders', 'cart', 'cartItems', 'cartTotal', 
            'setting', 'deliveryAreas', 'busyDatesCollection', 'blackoutDatesCollection'
        ));
    }

    /**
     * Update the customer personal text fields and smart checkout location pre-fills.
     */
    public function updateProfileIdentity(\Illuminate\Http\Request $request)
    {
        $customerUser = auth()->user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $customerUser->id,
            'phone'    => 'required|string|max:20',
            'address'  => 'nullable|string|max:500',
            'landmark' => 'nullable|string|max:255',
        ]);

        $customerUser->update([
            'name'     => trim($request->name),
            'email'    => trim($request->email),
            'phone'    => trim($request->phone),
            'address'  => trim($request->address),
            'landmark' => trim($request->landmark),
        ]);

        return redirect('/customer?tab=profile')->with('success', '⚙️ Your profile details and checkout address parameters have been saved successfully!');
    }

    /**
     * Verify current account passcodes and update customer login entries safely.
     */
    public function updateProfilePassword(\Illuminate\Http\Request $request)
    {
        $customerUser = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        // Security Barrier: Check if your typed password matches your encrypted database string
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $customerUser->password)) {
            return redirect('/customer?tab=profile')->with('error', '❌ Change Password Failed: Current password input is incorrect.');
        }

        $customerUser->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return redirect('/customer?tab=profile')->with('success', '✅ Changes Success: Password updated successfully!');
    }

}
