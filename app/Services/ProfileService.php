<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileService
{
    /**
     * @param  array<string, mixed>  $validated
     */
    public function updateIdentity(User $user, array $validated): void
    {
        DB::transaction(function () use ($user, $validated): void {
            $attributes = [
                'name' => trim((string) $validated['name']),
                'email' => trim((string) $validated['email']),
            ];

            foreach (['phone', 'address', 'landmark'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $attributes[$field] = $validated[$field] !== null
                        ? trim((string) $validated[$field])
                        : null;
                }
            }

            $user->fill($attributes);

            if ($user->isDirty('email') && $user->isCustomer()) {
                $user->email_verified_at = null;
            }

            $user->save();

            if ($user->driver && array_key_exists('phone', $validated)) {
                $user->driver->update([
                    'phone_number' => trim((string) $validated['phone']),
                ]);
            }
        });
    }

    public function updatePassword(User $user, string $currentPassword, string $newPassword): bool
    {
        if (! Hash::check($currentPassword, $user->password)) {
            return false;
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        return true;
    }
}
