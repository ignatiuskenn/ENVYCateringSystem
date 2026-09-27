<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
        /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(\Illuminate\Foundation\Auth\EmailVerificationRequest $request): \Illuminate\Http\RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->redirectByUserRole($request->user());
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($request->user()));
        }

        // 🚀 UPGRADED DYNAMIC REDIRECT LAYER: Routes based on your platform rules
        return $this->redirectByUserRole($request->user())->with('verified', 1);
    }

    /**
     * Helper logic to safely route accounts to their active portal dashboards
     */
    protected function redirectByUserRole($user): \Illuminate\Http\RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->intended('/admin?verified=1');
        }
        
        if ($user->role === 'driver') {
            return redirect()->intended('/driver?verified=1');
        }

        // Default baseline fallback path for your customer traffic loops
        return redirect()->intended('/customer?verified=1');
    }

}
