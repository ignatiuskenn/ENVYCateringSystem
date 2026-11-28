<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDriverRequest;
use App\Http\Requests\Admin\ToggleDriverStatusRequest;
use App\Http\Requests\Admin\UpdateDriverRequest;
use App\Models\Driver;
use App\Services\DriverService;
use Illuminate\Http\RedirectResponse;

class DriverController extends Controller
{
    public function __construct(
        private readonly DriverService $driverService
    ) {}

    public function store(StoreDriverRequest $request): RedirectResponse
    {
        $this->driverService->registerDriver($request->validated());

        return redirect('/admin?tab=drivers')->with('success', 'Driver account registered successfully.');
    }

    public function update(UpdateDriverRequest $request, Driver $driver): RedirectResponse
    {
        $this->driverService->updateDriver($driver, $request->validated());

        return redirect('/admin?tab=drivers')->with('success', 'Driver details updated successfully.');
    }

    public function toggleStatus(ToggleDriverStatusRequest $request, Driver $driver): RedirectResponse
    {
        $this->driverService->toggleStatus($driver, (string) $request->validated('status'));

        return redirect('/admin?tab=drivers')->with('success', 'Driver status updated.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $this->driverService->deleteDriver($driver);

        return redirect('/admin?tab=drivers')->with('success', 'Driver account removed.');
    }
}
