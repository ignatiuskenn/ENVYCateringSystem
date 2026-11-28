<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveDeliveryAreaRequest;
use App\Http\Requests\Admin\StoreBlackoutDateRequest;
use App\Http\Requests\Admin\UpdateBusinessSettingsRequest;
use App\Http\Requests\Admin\UpdateCapacityRequest;
use App\Http\Requests\Admin\UpdateGcashSettingsRequest;
use App\Models\DeliveryArea;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsService $settings
    ) {}

    public function updateBusiness(UpdateBusinessSettingsRequest $request): RedirectResponse
    {
        $this->settings->updateBusiness($request->validated());

        return redirect('/admin?tab=settings')->with('success', 'Business profile and policies updated successfully.');
    }

    public function updateGcash(UpdateGcashSettingsRequest $request): RedirectResponse
    {
        $this->settings->updateGcash($request->validated(), $request->file('gcash_qr_image'));

        return redirect('/admin?tab=settings')->with('success', 'GCash payment configuration updated successfully.');
    }

    public function updateCapacity(UpdateCapacityRequest $request): RedirectResponse
    {
        $this->settings->updateCapacity((int) $request->validated('max_orders_per_day'));

        return redirect('/admin?tab=settings')->with('success', 'Daily kitchen capacity limit updated.');
    }

    public function addArea(SaveDeliveryAreaRequest $request): RedirectResponse
    {
        $this->settings->addDeliveryArea($request->validated());

        return redirect('/admin?tab=settings')->with('success', 'Delivery area added successfully.');
    }

    public function updateArea(SaveDeliveryAreaRequest $request, DeliveryArea $deliveryArea): RedirectResponse
    {
        $this->settings->updateDeliveryArea($deliveryArea, $request->validated());

        return redirect('/admin?tab=settings')->with('success', 'Delivery area updated successfully.');
    }

    public function deleteArea(DeliveryArea $deliveryArea): RedirectResponse
    {
        $this->settings->deleteDeliveryArea($deliveryArea);

        return redirect('/admin?tab=settings')->with('success', 'Delivery area removed.');
    }

    public function storeBlackoutDate(StoreBlackoutDateRequest $request): RedirectResponse
    {
        $this->settings->addBlackoutDate($request->validated());

        return redirect('/admin?tab=settings')->with('success', 'Calendar blackout date locked successfully.');
    }

    public function deleteBlackoutDate(int $id): RedirectResponse
    {
        $this->settings->deleteBlackoutDate($id);

        return redirect('/admin?tab=settings')->with('success', 'Calendar blackout date unlocked.');
    }
}
