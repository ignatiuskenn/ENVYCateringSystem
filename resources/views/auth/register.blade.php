<x-guest-layout>
    <x-flash-alerts />

    <form method="POST" action="{{ route('register') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-grid-row">
            <div class="auth-grid-col auth-field">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" class="auth-input" placeholder="Your full name" value="{{ old('name') }}" required autofocus autocomplete="name">
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div class="auth-grid-col auth-field">
                <label for="phone">Phone Number</label>
                <input id="phone" type="tel" name="phone" class="auth-input" placeholder="09XX XXX XXXX" value="{{ old('phone') }}" required autocomplete="tel">
                <x-input-error :messages="$errors->get('phone')" />
            </div>
        </div>

        <div class="auth-field">
            <label for="address">Delivery Address</label>
            <textarea id="address" name="address" rows="2" class="auth-input auth-input-textarea" placeholder="Street, Barangay, Municipality, Province" required autocomplete="street-address">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" />
        </div>

        <div class="auth-field">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" class="auth-input" placeholder="you@example.com" value="{{ old('email') }}" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-grid-row">
            <div class="auth-grid-col">
                <x-password-field id="password" name="password" label="Password" placeholder="Minimum 8 characters" autocomplete="new-password" required />
            </div>

            <div class="auth-grid-col">
                <x-password-field id="password_confirmation" name="password_confirmation" label="Confirm Password" placeholder="Re-enter password" autocomplete="new-password" required />
            </div>
        </div>

        <button type="submit" class="btn-maroon auth-submit-btn">
            Create Account
        </button>

        <div class="auth-link">
            <span>Already have an account?</span>
            <a href="{{ route('login') }}">Sign in here</a>
        </div>
    </form>
</x-guest-layout>
