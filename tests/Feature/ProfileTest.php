<?php

namespace Tests\Feature;

use App\Enums\DriverStatus;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_profile_identity_updates_and_resets_verification_when_email_changes(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->post('/customer/profile/update-identity', [
            'name' => 'Updated Customer',
            'email' => 'updated.customer@example.com',
            'phone' => '09170001122',
            'address' => 'Brgy. Zone I, Sogod',
            'landmark' => 'Near Public Market',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/customer?tab=profile');

        $customer->refresh();
        $this->assertSame('Updated Customer', $customer->name);
        $this->assertSame('updated.customer@example.com', $customer->email);
        $this->assertSame('09170001122', $customer->phone);
        $this->assertNull($customer->email_verified_at);
    }

    public function test_customer_password_can_be_updated_and_rejects_wrong_current_password(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->post('/customer/profile/update-password', [
            'current_password' => 'wrong-password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'new-secure-password',
        ])->assertRedirect('/customer?tab=profile')->assertSessionHas('error');

        $this->actingAs($customer)->post('/customer/profile/update-password', [
            'current_password' => 'password',
            'new_password' => 'new-secure-password',
            'new_password_confirmation' => 'new-secure-password',
        ])->assertRedirect('/customer?tab=profile')->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-secure-password', $customer->refresh()->password));
    }

    public function test_driver_profile_update_persists_phone_number_column(): void
    {
        $driverUser = User::factory()->driver()->create();
        $driver = Driver::create([
            'user_id' => $driverUser->id,
            'phone_number' => '09171110000',
            'plate_number' => 'ABC-1234',
            'daily_deliveries' => 0,
            'total_deliveries' => 0,
            'status' => DriverStatus::Available->value,
        ]);

        $response = $this->actingAs($driverUser)->post('/driver/profile/update-identity', [
            'name' => 'Driver Updated',
            'email' => $driverUser->email,
            'phone' => '09189998877',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/driver?tab=profile');
        $this->assertSame('09189998877', $driver->refresh()->phone_number);
    }

    public function test_admin_profile_identity_can_be_updated_without_phone(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/admin/profile/update-identity', [
            'name' => 'Kitchen Admin',
            'email' => $admin->email,
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/admin?tab=profile');
        $this->assertSame('Kitchen Admin', $admin->refresh()->name);
    }
}
