<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\PlaceOrderRequest;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;

class PlaceOrderController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkout
    ) {}

    public function store(PlaceOrderRequest $request): RedirectResponse
    {
        $this->checkout->placeCustomerOrder(
            $request->user(),
            $request->validated(),
            $request->file('receipt_image')
        );

        return redirect('/customer?tab=tracker')->with('success', 'Order submitted for payment verification.');
    }
}
