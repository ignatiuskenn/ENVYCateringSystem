<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\DeliveryArea;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * 🏢 UPGRADED: Save business profiles, emails, and live checkout notices.
     */
    public function updateBusiness(Request $request)
    {
        $request->validate([
            'business_name'          => 'required|string|max:255',
            'contact_number'         => 'nullable|string|max:50',
            'notification_email'     => 'nullable|email|max:255',
            'business_address'       => 'nullable|string',
            'checkout_policy_notice' => 'nullable|string',
        ]);

        $setting = Setting::first() ?: new Setting();

        $setting->business_name          = trim($request->business_name);
        $setting->contact_number         = trim($request->contact_number);
        $setting->notification_email     = trim($request->notification_email);
        $setting->business_address       = trim($request->business_address);
        $setting->checkout_policy_notice = trim($request->checkout_policy_notice);
        
        $setting->save();

        return redirect('/admin?tab=settings')->with('success', '⚙️ Business profile and policies updated successfully!');
    }

    /**
     * 💳 Save GCash information, credentials, and image qr uploads.
     */
    public function updateGcash(Request $request)
    {
        $setting = Setting::first() ?: new Setting();

        $setting->gcash_name   = $request->gcash_name;
        $setting->gcash_number = $request->gcash_number;

        if($request->hasFile('gcash_qr_image')) {
            $setting->gcash_qr_image = $request->file('gcash_qr_image')->store('gcash', 'public');
        }

        $setting->save();

        return redirect('/admin?tab=settings')->with('success', '💳 GCash configurations updated successfully!');
    }

    /**
     * 📊 Update daily kitchen order threshold limits.
     */
    public function updateCapacity(Request $request)
    {
        $request->validate([
            'max_orders_per_day' => 'required|integer|min:1'
        ]);

        $setting = Setting::first() ?: new Setting();
        $setting->max_orders_per_day = $request->max_orders_per_day;
        $setting->save();

        return redirect('/admin?tab=settings')->with('success', 'Daily kitchen capacity cap updated successfully!');
    }

    /**
     * 🗺️ Logistics: Create brand-new delivery areas.
     */
    public function addArea(Request $request)
    {
        $request->validate([
            'area_name'    => 'required|string|max:255',
            'delivery_fee' => 'required|numeric|min:0'
        ]);

        DeliveryArea::create([
            'area_name'    => trim($request->area_name),
            'delivery_fee' => $request->delivery_fee
        ]);

        return redirect('/admin?tab=settings')->with('success', '🗺️ New delivery area saved successfully!');
    }

    /**
     * 🗺️ Logistics: Update existing delivery areas parameters.
     */
    public function updateArea(Request $request, DeliveryArea $deliveryArea)
    {
        $request->validate([
            'area_name'    => 'required|string|max:255',
            'delivery_fee' => 'required|numeric|min:0'
        ]);

        $deliveryArea->update([
            'area_name'    => trim($request->area_name),
            'delivery_fee' => $request->delivery_fee
        ]);

        return redirect('/admin?tab=settings')->with('success', '🗺️ Delivery area parameters updated successfully!');
    }

    /**
     * 🗺️ Logistics: Delete delivery areas records.
     */
    public function deleteArea(DeliveryArea $deliveryArea)
    {
        $deliveryArea->delete();
        return redirect('/admin?tab=settings')->with('success', '🗑️ Delivery area removed successfully!');
    }
}
