<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shared\UpdateProfileIdentityRequest;
use App\Http\Requests\Shared\UpdateProfilePasswordRequest;
use App\Services\ProfileService;
use Illuminate\Http\RedirectResponse;

class AccountProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService
    ) {}

    public function updateIdentity(UpdateProfileIdentityRequest $request): RedirectResponse
    {
        $user = $request->user();
        $this->profileService->updateIdentity($user, $request->validated());

        return redirect($user->homePath().'?tab=profile')
            ->with('success', 'Profile details updated successfully.');
    }

    public function updatePassword(UpdateProfilePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $updated = $this->profileService->updatePassword(
            $user,
            (string) $request->validated('current_password'),
            (string) $request->validated('new_password')
        );

        if (! $updated) {
            return redirect($user->homePath().'?tab=profile')
                ->with('error', 'Current password is incorrect.');
        }

        return redirect($user->homePath().'?tab=profile')
            ->with('success', 'Password updated successfully.');
    }
}
