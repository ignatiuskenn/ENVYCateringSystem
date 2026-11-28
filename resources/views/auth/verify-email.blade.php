<x-guest-layout>
    <p class="auth-help-text">
        {{ __("Thanks for signing up! Before getting started, please verify your email address by clicking on the link we emailed to you. Check your spam folder if you don't see it, or request another link below.") }}
    </p>

    <x-flash-alerts />

    <div style="display: flex; flex-direction: column; gap: 12px; width: 100%;">
        <form method="POST" action="{{ route('verification.send') }}" style="margin: 0; width: 100%;" data-prevent-double-submit>
            @csrf
            <button type="submit" class="btn-maroon" style="width: 100%; border-radius: 8px; font-size: 13.5px;">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" style="width: 100%; border: 1.5px solid #fca5a5; background: #fff5f5; color: #b91c1c; font-weight: 800; padding: 12px; border-radius: 8px; cursor: pointer; font-size: 13.5px;">
                {{ __('Log Out of Session') }}
            </button>
        </form>
    </div>
</x-guest-layout>
