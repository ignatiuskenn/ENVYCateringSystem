<?php

namespace Tests\Feature;

use App\Enums\DeliveryType;
use App\Enums\DriverStatus;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPortalAndCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_driver_get_requests_do_not_mutate_daily_deliveries(): void
    {
        $admin = User::factory()->admin()->create();
        $driverUser = User::factory()->driver()->create();
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'phone_number' => '09171112222',
            'plate_number' => 'DEF-456',
            'daily_deliveries' => 3,
            'total_deliveries' => 12,
            'status' => DriverStatus::Available->value,
        ]);
        Driver::whereKey($driver->id)->update(['updated_at' => now()->subDays(2)]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->assertSame(3, $driver->refresh()->daily_deliveries);

        $this->actingAs($driverUser)->get('/driver')->assertOk();
        $this->assertSame(3, $driver->refresh()->daily_deliveries);
    }

    public function test_reset_driver_daily_deliveries_command_resets_counter(): void
    {
        $driverUser = User::factory()->driver()->create();
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'phone_number' => '09171112222',
            'plate_number' => 'DEF-456',
            'daily_deliveries' => 4,
            'total_deliveries' => 20,
            'status' => DriverStatus::Available->value,
        ]);

        $this->artisan('drivers:reset-daily-deliveries')->assertSuccessful();
        $this->assertSame(0, $driver->refresh()->daily_deliveries);
        $this->assertSame(20, $driver->total_deliveries);
    }

    public function test_purge_old_catering_images_command_only_purges_expired_terminal_assets(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('receipts/old.jpg', 'old');
        Storage::disk('public')->put('delivery_proofs/old.jpg', 'old');
        Storage::disk('public')->put('receipts/recent.jpg', 'new');

        $customer = User::factory()->create();

        $oldOrder = Order::create([
            'tracking_number' => 'ILA-OLD-0001',
            'customer_id' => $customer->id,
            'delivery_type' => DeliveryType::Delivery->value,
            'pickup_date' => now()->subDays(45)->toDateString(),
            'pickup_time' => '10:00',
            'recipient_name' => 'Old Order',
            'recipient_contact' => '09171234567',
            'address' => 'Sogod',
            'landmark' => 'Plaza',
            'delivery_fee' => '0.00',
            'order_type' => OrderType::Regular->value,
            'total_amount' => '1000.00',
            'payment_status' => OrderPaymentStatus::Verified->value,
            'order_status' => OrderStatus::Completed->value,
            'delivery_receipt_image' => 'delivery_proofs/old.jpg',
        ]);
        Order::whereKey($oldOrder->id)->update(['updated_at' => now()->subDays(45)]);

        $oldPayment = Payment::create([
            'order_id' => $oldOrder->id,
            'reference_number' => '1111111111111',
            'receipt_image' => 'receipts/old.jpg',
            'status' => 'verified',
        ]);
        Payment::whereKey($oldPayment->id)->update(['created_at' => now()->subDays(45)]);

        $recentOrder = Order::create([
            'tracking_number' => 'ILA-NEW-0002',
            'customer_id' => $customer->id,
            'delivery_type' => DeliveryType::Pickup->value,
            'pickup_date' => now()->addDays(4)->toDateString(),
            'pickup_time' => '10:00',
            'recipient_name' => 'Recent Order',
            'recipient_contact' => '09171234567',
            'address' => 'Sogod',
            'landmark' => 'Store',
            'delivery_fee' => '0.00',
            'order_type' => OrderType::Regular->value,
            'total_amount' => '1000.00',
            'payment_status' => OrderPaymentStatus::Pending->value,
            'order_status' => OrderStatus::New->value,
        ]);

        Payment::create([
            'order_id' => $recentOrder->id,
            'reference_number' => '2222222222222',
            'receipt_image' => 'receipts/recent.jpg',
            'status' => 'pending',
        ]);

        $this->artisan('storage:purge-old-catering-images')->assertSuccessful();

        Storage::disk('public')->assertMissing('receipts/old.jpg');
        Storage::disk('public')->assertMissing('delivery_proofs/old.jpg');
        Storage::disk('public')->assertExists('receipts/recent.jpg');
        $this->assertTrue(Order::isImagePurged($oldOrder->refresh()->delivery_receipt_image));
    }

    public function test_csv_export_neutralizes_formula_injection_and_gcash_rejects_non_image(): void
    {
        $admin = User::factory()->admin()->create();
        $evilCustomer = User::factory()->create(['name' => '=CMD("calc")']);

        Order::create([
            'tracking_number' => 'ILA-CSV-0001',
            'customer_id' => $evilCustomer->id,
            'delivery_type' => DeliveryType::Pickup->value,
            'pickup_date' => now()->toDateString(),
            'pickup_time' => '12:00',
            'recipient_name' => '=CMD("calc")',
            'recipient_contact' => '09171234567',
            'address' => 'Sogod',
            'landmark' => 'Store',
            'delivery_fee' => '0.00',
            'order_type' => OrderType::Regular->value,
            'total_amount' => '500.00',
            'payment_status' => OrderPaymentStatus::Verified->value,
            'order_status' => OrderStatus::Completed->value,
        ]);

        $csvResponse = $this->actingAs($admin)->get(
            sprintf('/admin?tab=analytics&filter_month=%d&filter_year=%d&download_csv=true', now()->month, now()->year)
        );

        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString("'=CMD(", $csvContent);

        $fakeFile = UploadedFile::fake()->create('exploit.txt', 10, 'text/plain');
        $this->actingAs($admin)->post('/admin/settings/gcash', [
            'gcash_name' => 'Store',
            'gcash_number' => '09170000000',
            'gcash_qr_image' => $fakeFile,
        ])->assertSessionHasErrors('gcash_qr_image');
    }
}
