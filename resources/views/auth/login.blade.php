<x-guest-layout>
    <x-flash-alerts />

    <form method="POST" action="{{ route('login') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-field">
            <label for="email">Email Address</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-password-field id="password" name="password" label="Password" autocomplete="current-password" required />

        <div class="auth-options-row">
            <label for="remember_me" class="auth-remember-label">
                <input type="checkbox" id="remember_me" name="remember" class="auth-checkbox">
                <span>Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-inline-link">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-maroon auth-submit-btn">
            Sign In
        </button>

        <div class="auth-link">
            <span>New customer?</span>
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
</x-guest-layout>
