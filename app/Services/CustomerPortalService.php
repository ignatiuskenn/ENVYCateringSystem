<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\BlackoutDate;
use App\Models\Cart;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class CustomerPortalService
{
    /**
     * @return array<string, mixed>
     */
    public function buildPortalData(User $customer): array
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        $menuItems = MenuItem::with('category')->get();

        $orders = Order::with(['items', 'payment'])
            ->where('customer_id', $customer->id)
            ->latest()
            ->get();

        $retentionHours = (int) config('ilaanju.customer_active_retention_hours', 24);
        $activeThreshold = now()->subHours($retentionHours);
        $terminalStatuses = OrderStatus::terminalValues();

        [$activeOrders, $historicalOrders] = $orders->partition(function (Order $order) use ($activeThreshold, $terminalStatuses): bool {
            if (! in_array($order->order_status, $terminalStatuses, true)) {
                return true;
            }

            if ($order->updated_at && $order->updated_at->lt($activeThreshold)) {
                return false;
            }

            return ! (
                $order->order_status === OrderStatus::Completed->value
                && $order->delivery_type === 'delivery'
                && Order::isImagePurged($order->delivery_receipt_image)
                && $order->updated_at
                && $order->updated_at->lt(now()->subDays((int) config('ilaanju.image_purge_days', 30)))
            );
        });

        $cart = Cart::with('items.menuItem')
            ->where('user_id', $customer->id)
            ->where('checked_out', false)
            ->first();

        $cartItems = $cart ? $cart->items->filter(fn ($item) => $item->menuItem !== null)->values() : collect();

        $cartTotalCentavos = 0;
        foreach ($cartItems as $item) {
            $unitCentavos = Money::toCentavos($item->menuItem->price);
            $cartTotalCentavos += $unitCentavos * (int) $item->quantity;
        }
        $cartTotal = (float) Money::fromCentavos($cartTotalCentavos);

        $setting = Setting::first();
        $deliveryAreas = DeliveryArea::orderBy('area_name')->get();
        $blackoutDatesCollection = BlackoutDate::pluck('transparency_reason', 'blockout_date')->toArray();

        $maxOrdersLimit = $setting ? $setting->dailyCapacity() : (int) config('ilaanju.default_max_orders_per_day', 5);

        $busyDatesCollection = Order::whereNotIn('order_status', [OrderStatus::Rejected->value, OrderStatus::Cancelled->value])
            ->select('pickup_date', DB::raw('COUNT(*) as total_orders'))
            ->groupBy('pickup_date')
            ->get()
            ->mapWithKeys(fn ($row) => [
                $row->pickup_date => ((int) $row->total_orders >= $maxOrdersLimit ? 'full' : 'available'),
            ])
            ->toArray();

        return compact(
            'categories',
            'menuItems',
            'orders',
            'activeOrders',
            'historicalOrders',
            'cart',
            'cartItems',
            'cartTotal',
            'setting',
            'deliveryAreas',
            'busyDatesCollection',
            'blackoutDatesCollection'
        );
    }
}
