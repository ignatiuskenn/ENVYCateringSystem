<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Http\Requests\Driver\CompleteDeliveryRequest;
use App\Models\Driver;
use App\Models\Order;
use App\Services\DriverPortalService;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverDashboardController extends Controller
{
    public function __construct(
        private readonly DriverPortalService $driverPortal,
        private readonly OrderWorkflowService $workflow
    ) {}

    public function index(Request $request): View
    {
        return view('driver.dashboard', $this->driverPortal->buildDashboardData($request->user()));
    }

    public function completeDelivery(CompleteDeliveryRequest $request, Order $order): RedirectResponse
    {
        $driver = Driver::where('user_id', $request->user()->id)->firstOrFail();

        $this->workflow->completeByDriver(
            $driver,
            $order,
            (string) $request->validated('compressed_photo')
        );

        return back()->with('success', 'Delivery completed successfully.');
    }
}
