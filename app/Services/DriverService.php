<?php

namespace App\Services;

use App\Enums\DriverStatus;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class DriverService
{
    /**
     * @param  array<string, mixed>  $validated
     */
    public function registerDriver(array $validated): Driver
    {
        return DB::transaction(function () use ($validated): Driver {
            $user = User::create([
                'name' => trim((string) $validated['name']),
                'email' => trim((string) $validated['email']),
                'password' => Hash::make((string) $validated['password']),
                'role' => UserRole::Driver->value,
                'email_verified_at' => now(),
            ]);

            return Driver::create([
                'user_id' => $user->id,
                'phone_number' => trim((string) $validated['phone_number']),
                'plate_number' => trim((string) $validated['plate_number']),
                'daily_deliveries' => 0,
                'total_deliveries' => 0,
                'status' => DriverStatus::Available->value,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateDriver(Driver $driver, array $validated): void
    {
        DB::transaction(function () use ($driver, $validated): void {
            if ($driver->user) {
                $userUpdates = [
                    'name' => trim((string) $validated['name']),
                ];

                if (! empty($validated['email'])) {
                    $userUpdates['email'] = trim((string) $validated['email']);
                }

                $driver->user->update($userUpdates);
            }

            $driver->update([
                'phone_number' => trim((string) $validated['phone_number']),
                'plate_number' => trim((string) $validated['plate_number']),
            ]);
        });
    }

    public function toggleStatus(Driver $driver, string $status): void
    {
        if (
            $status === DriverStatus::Inactive->value
            && $driver->orders()->where('order_status', OrderStatus::Delivery->value)->exists()
        ) {
            throw ValidationException::withMessages([
                'status' => 'Cannot set driver off-duty while assigned to an active delivery.',
            ]);
        }

        $driver->update([
            'status' => $status,
        ]);
    }

    public function deleteDriver(Driver $driver): void
    {
        if ($driver->orders()->where('order_status', OrderStatus::Delivery->value)->exists()) {
            throw ValidationException::withMessages([
                'driver' => 'Cannot remove a driver who is currently on an active delivery.',
            ]);
        }

        DB::transaction(function () use ($driver): void {
            $user = $driver->user;
            $driver->delete();
            $user?->delete();
        });
    }
}
