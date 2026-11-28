<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Enums\PaymentRecordStatus;
use App\Models\BlackoutDate;
use App\Models\Cart;
use App\Models\DeliveryArea;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private readonly NotificationService $notifications
    ) {}

    /**
     * @param array<string, mixed> $validated
     */
    public function placeCustomerOrder(User $customer, array $validated, UploadedFile $receiptImage): Order
    {
        $pickupDate = (string) $validated['pickup_date'];

        if (BlackoutDate::where('blockout_date', $pickupDate)->exists()) {
            throw ValidationException::withMessages([
                'pickup_date' => 'Selected date is unavailable for bookings.',
            ]);
        }

        $daysAhead = (int) now()->startOfDay()->diffInDays(Carbon::parse($pickupDate)->startOfDay(), false);

        if ($daysAhead <= (int) config('ilaanju.rush_window_days', 2)) {
            throw ValidationException::withMessages([
                'pickup_date' => 'Rush orders within 2 days must be placed via direct phone call.',
            ]);
        }

        $receiptPath = null;

        try {
            $order = DB::transaction(function () use ($customer, $validated, $pickupDate, $daysAhead, $receiptImage, &$receiptPath): Order {
                $cart = Cart::with('items.menuItem.category')
                    ->where('user_id', $customer->id)
                    ->where('checked_out', false)
                    ->lockForUpdate()
                    ->first();

                if (! $cart || $cart->items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Your cart is empty.',
                    ]);
                }

                $foodTotal = '0.00';
                $snapshots = [];

                foreach ($cart->items as $item) {
                    if (! $item->menuItem || ! $item->menuItem->status || ! ($item->menuItem->category?->status ?? true)) {
                        throw ValidationException::withMessages([
                            'cart' => 'One or more items in your cart are currently unavailable.',
                        ]);
                    }

                    $subtotal = Money::multiply($item->menuItem->price, $item->quantity);
                    $foodTotal = Money::add($foodTotal, $subtotal);

                    $snapshots[] = [
                        'menu_item_id' => $item->menu_item_id,
                        'item_name' => $item->menuItem->name,
                        'capacity' => $item->menuItem->capacity,
                        'price' => $item->menuItem->price,
                        'quantity' => $item->quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                $isDelivery = $validated['order_type'] === DeliveryType::Delivery->value;
                $deliveryFee = '0.00';
                $deliveryAreaId = null;

                if ($isDelivery) {
                    $deliveryArea = DeliveryArea::findOrFail($validated['delivery_area_id']);
                    $deliveryFee = Money::fromCentavos(Money::toCentavos($deliveryArea->delivery_fee));
                    $deliveryAreaId = $deliveryArea->id;
                }

                $grandTotal = Money::add($foodTotal, $deliveryFee);
                $orderType = $daysAhead >= (int) config('ilaanju.reservation_lead_days', 5)
                    ? OrderType::Reservation->value
                    : OrderType::Regular->value;

                $address = trim((string) ($validated['address'] ?? ''));
                if ($address === '' && ! $isDelivery) {
                    $address = (string) (Setting::query()->value('business_address') ?: config('ilaanju.default_pickup_address'));
                }

                $landmark = trim((string) ($validated['landmark'] ?? ''));
                if ($landmark === '') {
                    $landmark = $isDelivery ? 'None' : 'Store Pickup';
                }

                $receiptPath = $receiptImage->store('receipts', 'public');

                $order = Order::create([
                    'tracking_number' => $this->generateUniqueTrackingNumber('ILA-'),
                    'customer_id' => $customer->id,
                    'delivery_type' => $validated['order_type'],
                    'pickup_date' => $pickupDate,
                    'pickup_time' => $validated['pickup_time'],
                    'recipient_name' => trim((string) $validated['recipient_name']),
                    'recipient_contact' => trim((string) $validated['recipient_contact']),
                    'address' => $address,
                    'landmark' => $landmark,
                    'delivery_area_id' => $deliveryAreaId,
                    'delivery_fee' => $deliveryFee,
                    'order_type' => $orderType,
                    'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
                    'total_amount' => $grandTotal,
                    'payment_status' => OrderPaymentStatus::Pending->value,
                    'order_status' => OrderStatus::New->value,
                ]);

                foreach ($snapshots as $snapshot) {
                    $snapshot['order_id'] = $order->id;
                    OrderItem::create($snapshot);
                }

                Payment::create([
                    'order_id' => $order->id,
                    'reference_number' => trim((string) $validated['reference_number']),
                    'receipt_image' => $receiptPath,
                    'status' => PaymentRecordStatus::Pending->value,
                ]);

                $cart->update(['checked_out' => true]);

                return $order;
            });
        } catch (\Throwable $e) {
            if ($receiptPath !== null) {
                Storage::disk('public')->delete($receiptPath);
            }

            throw $e;
        }

        $this->notifications->sendNewOrderAlert($order);

        return $order;
    }

    /**
     * @param array<string, mixed> $validated
     */
    public function createManualOrder(array $validated): Order
    {
        return DB::transaction(function () use ($validated): Order {
            $foodTotal = '0.00';
            $snapshots = [];

            foreach ($validated['items'] as $itemData) {
                $menuItem = ! empty($itemData['id'])
                    ? MenuItem::findOrFail($itemData['id'])
                    : MenuItem::where('name', $itemData['name'])->firstOrFail();

                $quantity = (int) $itemData['quantity'];
                $subtotal = Money::multiply($menuItem->price, $quantity);
                $foodTotal = Money::add($foodTotal, $subtotal);

                $snapshots[] = [
                    'menu_item_id' => $menuItem->id,
                    'item_name' => $menuItem->name,
                    'capacity' => $menuItem->capacity ?? 'Standard Tray',
                    'price' => $menuItem->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $deliveryFee = '0.00';
            $deliveryAreaId = null;

            if ($validated['delivery_type'] === DeliveryType::Delivery->value && ! empty($validated['delivery_area_id'])) {
                $deliveryArea = DeliveryArea::findOrFail($validated['delivery_area_id']);
                $deliveryFee = Money::fromCentavos(Money::toCentavos($deliveryArea->delivery_fee));
                $deliveryAreaId = $deliveryArea->id;
            }

            $rushFee = Money::fromCentavos(Money::toCentavos($validated['rush_fee'] ?? 0));
            $grandTotal = Money::add($foodTotal, $rushFee, $deliveryFee);

            $address = trim((string) ($validated['address'] ?? ''));
            if ($address === '' && $validated['delivery_type'] === DeliveryType::Pickup->value) {
                $address = (string) (Setting::query()->value('business_address') ?: config('ilaanju.default_pickup_address'));
            }

            $landmark = trim((string) ($validated['landmark'] ?? ''));
            if ($landmark === '') {
                $landmark = $validated['delivery_type'] === DeliveryType::Delivery->value ? 'None' : 'Store Pickup';
            }

            $order = Order::create([
                'tracking_number' => $this->generateUniqueTrackingNumber('CALL-'),
                'customer_id' => null,
                'delivery_type' => $validated['delivery_type'],
                'pickup_date' => $validated['pickup_date'],
                'pickup_time' => $validated['pickup_time'],
                'recipient_name' => trim((string) $validated['recipient_name']),
                'recipient_contact' => trim((string) $validated['recipient_contact']),
                'address' => $address,
                'landmark' => $landmark,
                'delivery_area_id' => $deliveryAreaId,
                'delivery_fee' => $deliveryFee,
                'order_type' => OrderType::Regular->value,
                'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
                'total_amount' => $grandTotal,
                'payment_status' => OrderPaymentStatus::Verified->value,
                'order_status' => OrderStatus::Preparing->value,
            ]);

            foreach ($snapshots as $snapshot) {
                $snapshot['order_id'] = $order->id;
                OrderItem::create($snapshot);
            }

            $reference = trim((string) ($validated['reference_number'] ?? ''));

            Payment::create([
                'order_id' => $order->id,
                'reference_number' => $reference !== '' ? $reference : 'PHONE_CALL_ORDER',
                'receipt_image' => '',
                'status' => PaymentRecordStatus::Verified->value,
            ]);

            return $order;
        });
    }

    private function generateUniqueTrackingNumber(string $prefix): string
    {
        $datePart = now()->format('Ymd');

        do {
            $candidate = $prefix . $datePart . random_int(1000, 9999);
        } while (Order::where('tracking_number', $candidate)->exists());

        return $candidate;
    }
}
