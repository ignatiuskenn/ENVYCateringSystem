<x-guest-layout>
    <p class="auth-help-text">
        {{ __("Thanks for signing up! Before getting started, please verify your email address by clicking on the link we emailed to you. Check your spam folder if you don't see it, or request another link below.") }}
    </p>

    <x-flash-alerts />

    <div class="auth-form-stack">
        <form method="POST" action="{{ route('verification.send') }}" data-prevent-double-submit>
            @csrf
            <button type="submit" class="btn-maroon auth-submit-btn">
                {{ __('Resend Verification Email') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="auth-danger-outline-btn">
                {{ __('Log Out of Session') }}
            </button>
        </form>
    </div>
</x-guest-layout>
