<?php

namespace Tests\Feature;

use App\Enums\DeliveryType;
use App\Enums\DriverStatus;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Category;
use App\Models\Driver;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderWorkflowAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_PIXEL_DATA_URI = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    public function test_order_lifecycle_state_machine_and_driver_proof_upload(): void
    {
        Storage::fake('public');
        Mail::fake();

        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $driverUser = User::factory()->driver()->create();
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'phone_number' => '09171230000',
            'plate_number' => 'XYZ-999',
            'daily_deliveries' => 0,
            'total_deliveries' => 0,
            'status' => DriverStatus::Available->value,
        ]);

        $order = $this->seedOrder($customer, OrderStatus::New->value, OrderPaymentStatus::Pending->value);

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/ready")->assertSessionHasErrors('order');

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/accept")->assertSessionHasNoErrors();
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/ready")->assertSessionHasNoErrors();
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/assign-driver", [
            'driver_id' => $driver->id,
        ])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/start-delivery")->assertSessionHasNoErrors();

        $this->actingAs($driverUser)->post("/driver/orders/{$order->id}/complete", [
            'compressed_photo' => self::PNG_PIXEL_DATA_URI,
        ])->assertSessionHasNoErrors();

        $order->refresh();
        $driver->refresh();
        $this->assertSame(OrderStatus::Completed->value, $order->order_status);
        $this->assertNotNull($order->delivery_receipt_image);
        Storage::disk('public')->assertExists($order->delivery_receipt_image);
        $this->assertSame(1, $driver->daily_deliveries);
        $this->assertSame(1, $driver->total_deliveries);
        $this->assertSame(DriverStatus::Available->value, $driver->status);
    }

    public function test_driver_idor_and_invalid_base64_proof_are_rejected(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create();
        $assignedUser = User::factory()->driver()->create();
        $otherUser = User::factory()->driver()->create();

        $assignedDriver = Driver::create([
            'user_id' => $assignedUser->id,
            'phone_number' => '09170000001',
            'plate_number' => 'AAA-111',
            'daily_deliveries' => 0,
            'total_deliveries' => 0,
            'status' => DriverStatus::OnDelivery->value,
        ]);

        Driver::create([
            'user_id' => $otherUser->id,
            'phone_number' => '09170000002',
            'plate_number' => 'BBB-222',
            'daily_deliveries' => 0,
            'total_deliveries' => 0,
            'status' => DriverStatus::Available->value,
        ]);

        $order = $this->seedOrder($customer, OrderStatus::Delivery->value, OrderPaymentStatus::Verified->value, $assignedDriver->id);

        $this->actingAs($otherUser)->post("/driver/orders/{$order->id}/complete", [
            'compressed_photo' => self::PNG_PIXEL_DATA_URI,
        ])->assertForbidden();

        $this->actingAs($assignedUser)->post("/driver/orders/{$order->id}/complete", [
            'compressed_photo' => 'data:text/plain;base64,'.base64_encode('<?php echo 1; ?>'),
        ])->assertSessionHasErrors('compressed_photo');

        $this->assertSame(OrderStatus::Delivery->value, $order->refresh()->order_status);
    }

    public function test_fraud_rejected_order_cannot_be_escalated_to_refund_by_customer(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $order = $this->seedOrder($customer, OrderStatus::New->value, OrderPaymentStatus::Pending->value);

        $this->actingAs($admin)->post("/admin/orders/{$order->id}/reject", [
            'rejection_type' => 'fake',
        ])->assertSessionHasNoErrors();

        $this->actingAs($customer)
            ->post("/customer/orders/{$order->id}/cancel-reservation")
            ->assertSessionHasErrors('order');

        $order->refresh();
        $this->assertSame(OrderStatus::Rejected->value, $order->order_status);
        $this->assertSame(OrderPaymentStatus::FraudDenied->value, $order->payment_status);
    }

    public function test_admin_can_record_manual_walkin_order_with_null_customer_id(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Trays', 'slug' => 'trays', 'status' => true]);
        $item = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Pancit Bilao',
            'description' => 'Loaded noodles',
            'capacity' => '10 pax',
            'price' => '800.00',
            'image_path' => 'menu-items/pancit.jpg',
            'status' => true,
        ]);

        $this->actingAs($admin)->post('/admin/manual-orders/store', [
            'recipient_name' => 'Walk-in Caller',
            'recipient_contact' => '09179990000',
            'delivery_type' => DeliveryType::Pickup->value,
            'pickup_date' => now()->addDay()->toDateString(),
            'pickup_time' => '14:00',
            'items' => [
                ['id' => $item->id, 'quantity' => 2],
            ],
            'rush_fee' => '100.00',
            'reference_number' => 'CASH_CALL',
        ])->assertSessionHasNoErrors();

        $order = Order::firstOrFail();
        $this->assertNull($order->customer_id);
        $this->assertSame('1700.00', (string) $order->total_amount);
        $this->assertSame(OrderStatus::Preparing->value, $order->order_status);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Walk-in Caller');
    }

    private function seedOrder(User $customer, string $orderStatus, string $paymentStatus, ?int $driverId = null): Order
    {
        $order = Order::create([
            'tracking_number' => 'ILA-'.now()->format('Ymd').random_int(1000, 9999),
            'customer_id' => $customer->id,
            'delivery_type' => DeliveryType::Delivery->value,
            'pickup_date' => now()->addDays(7)->toDateString(),
            'pickup_time' => '12:00',
            'recipient_name' => $customer->name,
            'recipient_contact' => '09171234567',
            'address' => 'Sogod Town Proper',
            'landmark' => 'Near Plaza',
            'delivery_fee' => '100.00',
            'order_type' => OrderType::Reservation->value,
            'total_amount' => '1600.00',
            'payment_status' => $paymentStatus,
            'order_status' => $orderStatus,
            'driver_id' => $driverId,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'item_name' => 'Crispy Lechon',
            'capacity' => '10 pax',
            'price' => '1500.00',
            'quantity' => 1,
            'subtotal' => '1500.00',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'reference_number' => '1122334455667',
            'receipt_image' => 'receipts/sample.jpg',
            'status' => 'pending',
        ]);

        return $order;
    }
}
