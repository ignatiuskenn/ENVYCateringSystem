<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function addItem(int $userId, MenuItem $menuItem): void
    {
        $menuItem->loadMissing('category');

        if (! $menuItem->status || ! ($menuItem->category?->status ?? true)) {
            throw ValidationException::withMessages([
                'menu_item' => 'This menu item is currently unavailable.',
            ]);
        }

        DB::transaction(function () use ($userId, $menuItem): void {
            $cart = Cart::firstOrCreate([
                'user_id' => $userId,
                'checked_out' => false,
            ]);

            $item = CartItem::where('cart_id', $cart->id)
                ->where('menu_item_id', $menuItem->id)
                ->lockForUpdate()
                ->first();

            if ($item) {
                $item->increment('quantity');
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'menu_item_id' => $menuItem->id,
                    'quantity' => 1,
                ]);
            }
        });
    }

    public function increaseItem(int $userId, CartItem $cartItem): void
    {
        $this->assertOwnership($userId, $cartItem);

        $cartItem->increment('quantity');
    }

    public function decreaseItem(int $userId, CartItem $cartItem): void
    {
        $this->assertOwnership($userId, $cartItem);

        if ($cartItem->quantity > 1) {
            $cartItem->decrement('quantity');
        }
    }

    public function removeItem(int $userId, CartItem $cartItem): int
    {
        $this->assertOwnership($userId, $cartItem);

        $cartId = $cartItem->cart_id;
        $cartItem->delete();

        return CartItem::where('cart_id', $cartId)->count();
    }

    private function assertOwnership(int $userId, CartItem $cartItem): void
    {
        $cartItem->loadMissing('cart');

        if (! $cartItem->cart || $cartItem->cart->user_id !== $userId || $cartItem->cart->checked_out) {
            abort(403, 'Unauthorized cart action.');
        }
    }
}
