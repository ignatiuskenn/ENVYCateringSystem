<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\MenuItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    public function add(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $this->cartService->addItem($request->user()->id, $menuItem);

        return redirect('/customer');
    }

    public function increase(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->cartService->increaseItem($request->user()->id, $cartItem);

        return redirect('/customer?tab=cart');
    }

    public function decrease(Request $request, CartItem $cartItem): RedirectResponse
    {
        $this->cartService->decreaseItem($request->user()->id, $cartItem);

        return redirect('/customer?tab=cart');
    }

    public function remove(Request $request, CartItem $cartItem): RedirectResponse
    {
        $remaining = $this->cartService->removeItem($request->user()->id, $cartItem);

        return $remaining > 0 ? redirect('/customer?tab=cart') : redirect('/customer');
    }
}
