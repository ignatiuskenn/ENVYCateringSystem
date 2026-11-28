<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_customers_can_register_with_contact_details(): void
    {
        $response = $this->post('/register', [
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'phone' => '09171234567',
            'address' => 'Zone V, Sogod, Southern Leyte',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/customer');

        $user = User::where('email', 'juan@example.com')->firstOrFail();
        $this->assertSame(UserRole::Customer->value, $user->role);
        $this->assertSame('09171234567', $user->phone);
        $this->assertSame('Zone V, Sogod, Southern Leyte', $user->address);
    }
}
