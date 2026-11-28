<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterCustomerRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterCustomerRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => trim((string) $validated['name']),
            'email' => trim((string) $validated['email']),
            'phone' => trim((string) $validated['phone']),
            'address' => trim((string) $validated['address']),
            'role' => UserRole::Customer->value,
            'password' => Hash::make((string) $validated['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect($user->homePath());
    }
}
