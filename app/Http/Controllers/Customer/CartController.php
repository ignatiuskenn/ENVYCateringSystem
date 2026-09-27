<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(MenuItem $menuItem)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
            'checked_out' => false
        ]);

        $item = CartItem::where(
            'cart_id',
            $cart->id
        )
        ->where(
            'menu_item_id',
            $menuItem->id
        )
        ->first();

        if($item){

            $item->increment('quantity');

        }else{

            CartItem::create([

                'cart_id' => $cart->id,

                'menu_item_id' => $menuItem->id,

                'quantity' => 1

            ]);

        }

        return redirect('/customer');
    }

    public function increase(CartItem $cartItem)
    {
        $cartItem->increment('quantity');

        return redirect('/customer?tab=cart');
    }

    public function decrease(CartItem $cartItem)
    {
        if($cartItem->quantity > 1){

            $cartItem->decrement('quantity');

        }

        return redirect('/customer?tab=cart');
    }

    public function remove(CartItem $cartItem)
    {
        $cartId = $cartItem->cart_id;
        $cartItem->delete();

        $remainingItemsCount = CartItem::where('cart_id', $cartId)->count();

        if ($remainingItemsCount > 0) {
            return redirect('/customer?tab=cart');
        }

        return redirect('/customer'); 
    }
}