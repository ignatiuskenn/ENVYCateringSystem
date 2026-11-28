<?php

namespace App\Services;

use App\Models\BlackoutDate;
use App\Models\DeliveryArea;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingsService
{
    public function getOrCreateSetting(): Setting
    {
        return Setting::firstOrCreate([], [
            'business_name' => 'Ila Anju Foods',
            'contact_number' => config('ilaanju.default_contact_number'),
            'notification_email' => config('ilaanju.fallback_notification_email'),
            'business_address' => config('ilaanju.default_pickup_address'),
            'max_orders_per_day' => (int) config('ilaanju.default_max_orders_per_day', 5),
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateBusiness(array $validated): Setting
    {
        $setting = $this->getOrCreateSetting();

        $setting->update([
            'business_name' => trim((string) $validated['business_name']),
            'contact_number' => isset($validated['contact_number']) ? trim((string) $validated['contact_number']) : null,
            'notification_email' => isset($validated['notification_email']) ? trim((string) $validated['notification_email']) : null,
            'business_address' => isset($validated['business_address']) ? trim((string) $validated['business_address']) : null,
            'checkout_policy_notice' => isset($validated['checkout_policy_notice']) ? trim((string) $validated['checkout_policy_notice']) : null,
        ]);

        return $setting;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateGcash(array $validated, ?UploadedFile $qrImage = null): Setting
    {
        $setting = $this->getOrCreateSetting();

        $updates = [
            'gcash_name' => isset($validated['gcash_name']) ? trim((string) $validated['gcash_name']) : null,
            'gcash_number' => isset($validated['gcash_number']) ? trim((string) $validated['gcash_number']) : null,
        ];

        if ($qrImage !== null) {
            $oldPath = $setting->gcash_qr_image;
            $updates['gcash_qr_image'] = $qrImage->store('gcash', 'public');

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        $setting->update($updates);

        return $setting;
    }

    public function updateCapacity(int $maxOrdersPerDay): Setting
    {
        $setting = $this->getOrCreateSetting();
        $setting->update([
            'max_orders_per_day' => $maxOrdersPerDay,
        ]);

        return $setting;
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function addDeliveryArea(array $validated): DeliveryArea
    {
        return DeliveryArea::create([
            'area_name' => trim((string) $validated['area_name']),
            'delivery_fee' => $validated['delivery_fee'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateDeliveryArea(DeliveryArea $area, array $validated): void
    {
        $area->update([
            'area_name' => trim((string) $validated['area_name']),
            'delivery_fee' => $validated['delivery_fee'],
        ]);
    }

    public function deleteDeliveryArea(DeliveryArea $area): void
    {
        $area->delete();
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function addBlackoutDate(array $validated): BlackoutDate
    {
        return BlackoutDate::create([
            'blockout_date' => $validated['blockout_date'],
            'transparency_reason' => trim((string) $validated['transparency_reason']),
        ]);
    }

    public function deleteBlackoutDate(int $id): void
    {
        BlackoutDate::findOrFail($id)->delete();
    }
}
