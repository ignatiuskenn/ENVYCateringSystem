<?php

namespace Tests\Feature;

use App\Models\BlackoutDate;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CartAndCheckoutCleanArchitectureTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_PIXEL_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    public function test_cart_mutations_block_idor_from_another_customer(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $menuItem = $this->createMenuItem(true, '1500.00');

        $cart = Cart::create(['user_id' => $owner->id, 'checked_out' => false]);
        $cartItem = CartItem::create(['cart_id' => $cart->id, 'menu_item_id' => $menuItem->id, 'quantity' => 1]);

        $this->actingAs($intruder)->post("/cart/increase/{$cartItem->id}")->assertForbidden();
        $this->actingAs($intruder)->post("/cart/decrease/{$cartItem->id}")->assertForbidden();
        $this->actingAs($intruder)->post("/cart/remove/{$cartItem->id}")->assertForbidden();

        $this->assertSame(1, $cartItem->refresh()->quantity);
    }

    public function test_unavailable_menu_item_cannot_be_added_to_cart(): void
    {
        $customer = User::factory()->create();
        $menuItem = $this->createMenuItem(false, '999.00');

        $this->actingAs($customer)
            ->post("/cart/add/{$menuItem->id}")
            ->assertSessionHasErrors('menu_item');

        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_checkout_rejects_blackout_and_rush_dates_and_preserves_cart(): void
    {
        Storage::fake('public');
        $customer = User::factory()->create();
        $menuItem = $this->createMenuItem(true, '1200.00');
        $cart = Cart::create(['user_id' => $customer->id, 'checked_out' => false]);
        CartItem::create(['cart_id' => $cart->id, 'menu_item_id' => $menuItem->id, 'quantity' => 2]);

        $blackoutDate = now()->addDays(10)->toDateString();
        BlackoutDate::create([
            'blockout_date' => $blackoutDate,
            'transparency_reason' => 'Holiday Break',
        ]);

        $receipt = UploadedFile::fake()->createWithContent('receipt.png', base64_decode(self::PNG_PIXEL_BASE64));

        $this->actingAs($customer)->post('/customer/place-order', [
            'pickup_date' => $blackoutDate,
            'pickup_time' => '11:00',
            'order_type' => 'pickup',
            'recipient_name' => 'Juan Dela Cruz',
            'recipient_contact' => '09171234567',
            'reference_number' => '1234567890123',
            'receipt_image' => $receipt,
        ])->assertSessionHasErrors('pickup_date');

        $rushDate = now()->addDay()->toDateString();
        $receipt2 = UploadedFile::fake()->createWithContent('receipt2.png', base64_decode(self::PNG_PIXEL_BASE64));

        $this->actingAs($customer)->post('/customer/place-order', [
            'pickup_date' => $rushDate,
            'pickup_time' => '11:00',
            'order_type' => 'pickup',
            'recipient_name' => 'Juan Dela Cruz',
            'recipient_contact' => '09171234567',
            'reference_number' => '1234567890123',
            'receipt_image' => $receipt2,
        ])->assertSessionHasErrors('pickup_date');

        $this->assertFalse((bool) $cart->refresh()->checked_out);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_successful_checkout_computes_exact_totals_and_snapshots_immutable_order_items(): void
    {
        Storage::fake('public');
        Mail::fake();

        $customer = User::factory()->create();
        $menuItem = $this->createMenuItem(true, '1250.50');
        $area = DeliveryArea::create(['area_name' => 'Zone V', 'delivery_fee' => '150.00']);

        $this->actingAs($customer)->post("/cart/add/{$menuItem->id}")->assertRedirect('/customer');
        $cartItem = CartItem::firstOrFail();
        $this->actingAs($customer)->post("/cart/increase/{$cartItem->id}")->assertRedirect('/customer?tab=cart');

        $eventDate = now()->addDays(7)->toDateString();
        $receipt = UploadedFile::fake()->createWithContent('gcash.png', base64_decode(self::PNG_PIXEL_BASE64));

        $response = $this->actingAs($customer)->post('/customer/place-order', [
            'pickup_date' => $eventDate,
            'pickup_time' => '12:30',
            'order_type' => 'delivery',
            'recipient_name' => 'Maria Clara',
            'recipient_contact' => '09178889999',
            'address' => 'Poblacion, Sogod',
            'landmark' => 'Near Parish Church',
            'delivery_area_id' => $area->id,
            'reference_number' => '9988776655443',
            'receipt_image' => $receipt,
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/customer?tab=tracker');

        $order = Order::with(['items', 'payment'])->firstOrFail();
        $this->assertSame('2651.00', (string) $order->total_amount);
        $this->assertSame('150.00', (string) $order->delivery_fee);
        $this->assertSame('reservation', $order->order_type);
        $this->assertSame('1250.50', (string) $order->items->first()->price);
        $this->assertSame('2501.00', (string) $order->items->first()->subtotal);
        $this->assertSame($menuItem->id, $order->items->first()->menu_item_id);

        $menuItem->update(['price' => '2000.00']);
        $this->assertSame('1250.50', (string) $order->items->first()->fresh()->price);
    }

    private function createMenuItem(bool $available, string $price): MenuItem
    {
        $category = Category::firstOrCreate(
            ['slug' => 'lechon'],
            ['name' => 'Lechon', 'status' => true]
        );

        return MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Roast Lechon Belly',
            'description' => 'Crispy skin',
            'capacity' => '10-15 pax',
            'price' => $price,
            'image_path' => 'menu-items/lechon.jpg',
            'status' => $available,
        ]);
    }
}
