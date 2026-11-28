<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignDriverRequest;
use App\Http\Requests\Admin\ProcessRefundRequest;
use App\Http\Requests\Admin\RejectOrderRequest;
use App\Http\Requests\Admin\StoreManualOrderRequest;
use App\Models\Order;
use App\Services\CheckoutService;
use App\Services\OrderWorkflowService;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderWorkflowService $workflow,
        private readonly CheckoutService $checkout
    ) {}

    public function accept(Order $order): RedirectResponse
    {
        $this->workflow->accept($order);

        return back()->with('success', 'Order payment verified and moved to kitchen queue.');
    }

    public function reject(RejectOrderRequest $request, Order $order): RedirectResponse
    {
        $rejectionType = $this->workflow->reject(
            $order,
            $request->validated(),
            $request->file('refund_receipt_image')
        );

        if ($rejectionType === 'fake') {
            return back()->with('error', 'Order marked as unverified payment and rejected.');
        }

        return back()->with('success', 'Order rejected and refund recorded.');
    }

    public function ready(Order $order): RedirectResponse
    {
        $this->workflow->markReady($order);

        return back()->with('success', 'Order marked as ready.');
    }

    public function assignDriver(AssignDriverRequest $request, Order $order): RedirectResponse
    {
        $this->workflow->assignDriver($order, (int) $request->validated('driver_id'));

        return back()->with('success', 'Driver assigned successfully.');
    }

    public function startDelivery(Order $order): RedirectResponse
    {
        $this->workflow->startDelivery($order);

        return back()->with('success', 'Order marked out for delivery.');
    }

    public function completeOrder(Order $order): RedirectResponse
    {
        $this->workflow->completeByAdmin($order);

        return back()->with('success', 'Order marked as completed.');
    }

    public function processCustomerRefund(ProcessRefundRequest $request, Order $order): RedirectResponse
    {
        $this->workflow->processCustomerRefund(
            $order,
            $request->validated(),
            $request->file('refund_receipt_image')
        );

        return back()->with('success', 'Customer refund logged and notification sent.');
    }

    public function storeManualOrder(StoreManualOrderRequest $request): RedirectResponse
    {
        $this->checkout->createManualOrder($request->validated());

        return back()->with('success', 'Phone order recorded and routed to the kitchen queue.');
    }
}
