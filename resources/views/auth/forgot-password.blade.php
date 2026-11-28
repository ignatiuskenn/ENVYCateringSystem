<x-guest-layout>
    <p class="auth-help-text">
        {{ __('Forgot your password? Enter your email address and we will send you a password reset link.') }}
    </p>

    <x-flash-alerts />

    <form method="POST" action="{{ route('password.email') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-field">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus>
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="btn-maroon" style="width: 100%; border-radius: 8px;">
            {{ __('Email Password Reset Link') }}
        </button>

        <div style="text-align: center; font-size: 13px;">
            <a href="{{ route('login') }}" style="color: #800000; font-weight: 600; text-decoration: none;">Back to Login</a>
        </div>
    </form>
</x-guest-layout>
