<x-guest-layout>
    <x-flash-alerts />

    <form method="POST" action="{{ route('login') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-field">
            <label for="email">Email Address</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-password-field id="password" name="password" label="Password" autocomplete="current-password" required />

        <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 4px;">
            <input type="checkbox" id="remember_me" name="remember" style="width: 16px; height: 16px; cursor: pointer;">
            <label for="remember_me" style="font-size: 14px; color: #333; cursor: pointer;">Remember Me</label>
        </div>

        @if (Route::has('password.request'))
            <div style="text-align: center;">
                <a href="{{ route('password.request') }}" style="color: #800000; font-weight: 600; text-decoration: none; font-size: 13.5px;">
                    Forgot Password?
                </a>
            </div>
        @endif

        <button type="submit" class="btn-maroon" style="width: 100%;">
            Login
        </button>

        <div class="auth-link" style="text-align: center;">
            <a href="{{ route('register') }}">Create New Account</a>
        </div>
    </form>
</x-guest-layout>
