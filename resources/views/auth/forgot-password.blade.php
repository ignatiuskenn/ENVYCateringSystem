<x-guest-layout>
    <p class="auth-help-text">
        {{ __('Forgot your password? Enter your email address and we will send you a password reset link.') }}
    </p>

    <x-flash-alerts />

    <form method="POST" action="{{ route('password.email') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-field">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn-maroon auth-submit-btn">
            {{ __('Email Password Reset Link') }}
        </button>

        <div class="auth-link">
            <a href="{{ route('login') }}">Back to Sign In</a>
        </div>
    </form>
</x-guest-layout>
