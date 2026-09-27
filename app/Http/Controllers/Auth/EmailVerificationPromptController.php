<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt or route verified accounts cleanly.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        // 🚀 UPGRADED: Redirects verified users based on their exact role instead of a broken default route!
        if ($request->user()->hasVerifiedEmail()) {
            return $this->redirectByUserRole($request->user());
        }

        return view('auth.verify-email');
    }

    /**
     * Helper logic to safely route accounts to their active portal dashboards
     */
    protected function redirectByUserRole($user): RedirectResponse
    {
        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        }
        
        if ($user->role === 'driver') {
            return redirect()->intended('/driver');
        }

        // Default baseline fallback path for your customer traffic loops
        return redirect()->intended('/customer');
    }
}
