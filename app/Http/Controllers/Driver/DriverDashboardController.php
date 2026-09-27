<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Driver;
use App\Models\Setting; // Added to find your master dashboard notification email address
use App\Mail\DeliveryCompletionNotificationAlert; // Added to load your custom green success template card
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail; // Added to connect securely to Google SMTP channels

class DriverDashboardController extends Controller
{
    /**
     * Display the mobile-responsive Driver Dashboard terminal portal view.
     */
    public function index()
    {
        // 1. Ensure the authenticated profile user is actually a registered driver
        $user = Auth::user();
        if (!$user || $user->role !== 'driver') {
            Auth::logout();
            return redirect('/login')->with('error', 'Unauthorized access profile access denied.');
        }

        // 2. Fetch the driver's profile record link natively
        $driver = Driver::where('user_id', $user->id)->first();
        if (!$driver) {
            return abort(404, 'Driver profile matching rows not found inside database fields.');
        }

        // ⏰ AUTOMATED MORNING RESET ENGINE:
        // Checks if the driver's last update timestamp was from a previous day.
        // If it was yesterday or older, it automatically wipes their daily counter back to 0!
        if ($driver->updated_at && !$driver->updated_at->isToday()) {
            $driver->update([
                'daily_deliveries' => 0
            ]);
            // Refresh our local variable data after updating the database record
            $driver->refresh();
        }

        // 3. Fetch their current active delivery job ticket (Order status must be exactly 'delivery')
        $activeJob = Order::with(['customer', 'items'])
            ->where('driver_id', $driver->id)
            ->where('order_status', 'delivery')
            ->first();

        // 4. Fetch their completed deliveries history logs tally for just today
        $completedToday = Order::where('driver_id', $driver->id)
            ->where('order_status', 'completed')
            ->whereDate('updated_at', today())
            ->latest()
            ->get();

        return view('driver.dashboard', compact('driver', 'activeJob', 'completedToday'));
    }

    /**
     * Process the compressed base64 photo upload chunk, close out the order, and free up the driver.
     */
    public function completeDelivery(Request $request, $id)
    {
        $request->validate([
            'compressed_photo' => 'required|string' // We accept the crushed photo as a Base64 text string packet
        ]);

        $order = Order::findOrFail($id);
        $driver = Driver::where('user_id', Auth::id())->first();

        // 1. Convert the browser-compressed Base64 string chunk back into a standard binary file write layer safely
        $imageData = $request->compressed_photo;
        $imageName = 'delivery_proofs/proof_' . $order->tracking_number . '_' . time() . '.jpg';
        
        // Strip out the Base64 header canvas prefix signatures natively if it exists
        if (strpos($imageData, ',') !== false) {
            $imageData = explode(',', $imageData)[1];
        }
        
        // Save the compressed gate/door photo straight to your local public storage disk folder structures
        Storage::disk('public')->put($imageName, base64_decode($imageData));

        // 2. Update the Order status rows to wrap up its fulfillment lifecycle completely
        $order->update([
            'order_status' => 'completed',
            'delivery_receipt_image' => $imageName
        ]);

        $driver->increment('daily_deliveries');
        $driver->increment('total_deliveries');

        // =========================================================================
        // 📨 AUTOMATED SUCCESS DELIVERY COMPLETION EMAIL DISPATCH ENGINE
        // =========================================================================
        try {
            // Explicitly reload the order along with its driver relationship parameters to pull the rider's name safely
            $emailReadyOrder = Order::with('driver.user')->find($order->id);

            // Read your saved settings database row to find your private notification email address
            $siteSetting = Setting::first();
            $targetAdminEmail = $siteSetting && !empty($siteSetting->notification_email) 
                ? trim($siteSetting->notification_email) 
                : 'ignatiuskenn23@gmail.com'; // Safe fallback target address if settings textbox is blank
                
            // Dispatches the green confirmation card using your secure Google tokens
            Mail::to($targetAdminEmail)->send(new DeliveryCompletionNotificationAlert($emailReadyOrder));
        } catch (\Exception $mailException) {
            // Log error silently so the rider's phone app interface never freezes or gets stuck if internet drops out mid-dropoff
            \Log::error('Delivery completion mail notification failure logs: ' . $mailException->getMessage());
        }

        // 🚀 CUSTOMER LETTER UPGRADE: Automatically fires the warm thank-you letter to the customer!
        try {
            // 🔒 SAFETY ROUTING FIXED: Changed 'user' to 'customer'
            $order->load('customer');

            if ($order->customer && $order->customer->email) {
                Mail::to($order->customer->email)->send(new \App\Mail\CustomerOrderCompleted($order));
            }
        } catch (\Exception $customerMailException) {
            \Log::error('Customer thank-you mail alert failure logs: ' . $customerMailException->getMessage());
        }

        // 4. 🚀 INTELLECTUAL LOGISTICS CHECK: Query if this courier holds any other active remaining tasks
        $remainingActiveJobsCount = Order::where('driver_id', $driver->id)
            ->where('order_status', 'delivery')
            ->count();

        if ($remainingActiveJobsCount === 0) {
            // ONLY flip back to available if they have completely cleaned out their delivery run stack!
            $driver->update([
                'status' => 'available'
            ]);
        }

        return back()->with('success', '📦 Delivery completed successfully! Excellent job.');
    }

        /**
     * Update the courier display name signature and driver fleet cellphone logs.
     */
    public function updateProfileIdentity(\Illuminate\Http\Request $request)
    {
        $driverUser = auth()->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $driverUser->id,
            'phone' => 'required|string|max:20',
        ]);

        // 1. Update master login table details
        $driverUser->update([
            'name'  => trim($request->name),
            'email' => trim($request->email),
        ]);

        // 2. Lock contact phone alterations straight into your associated driver table model row layout
        if ($driverUser->driver) {
            $driverUser->driver->update([
                'phone' => trim($request->phone)
            ]);
        }

        return redirect('/driver?tab=profile')->with('success', '⚙️ Courier identity parameters and phone logs updated successfully!');
    }

    /**
     * Verify old passcodes and cycle driver login password fields safely.
     */
    public function updateProfilePassword(\Illuminate\Http\Request $request)
    {
        $driverUser = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $driverUser->password)) {
            return redirect('/driver?tab=profile')->with('error', '❌ Change Password Failed: Current password input is incorrect.');
        }

        $driverUser->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return redirect('/driver?tab=profile')->with('success', '✅ Changes Success: Password updated successfully!');
    }

}
