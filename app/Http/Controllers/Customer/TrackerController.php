<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TrackerController extends Controller
{
    public function __construct(
        private readonly OrderWorkflowService $workflow
    ) {}

    public function cancelReservation(Request $request, Order $order): RedirectResponse
    {
        $this->workflow->cancelByCustomer($request->user(), $order);

        return back()->with('success', 'Your reservation was cancelled. Please wait for admin to process your refund.');
    }
}
