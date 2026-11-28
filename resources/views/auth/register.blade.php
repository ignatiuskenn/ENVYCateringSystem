<x-guest-layout>
    <x-flash-alerts />

    <form method="POST" action="{{ route('register') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <div class="auth-grid-row">
            <div class="auth-grid-col auth-field">
                <label for="name">Full Name</label>
                <input id="name" type="text" name="name" class="auth-input" placeholder="e.g., Juan Dela Cruz" value="{{ old('name') }}" required autofocus>
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div class="auth-grid-col auth-field">
                <label for="phone">Phone Number</label>
                <input id="phone" type="text" name="phone" class="auth-input" placeholder="e.g., 0917 662 5430" value="{{ old('phone') }}" required>
                <x-input-error :messages="$errors->get('phone')" />
            </div>
        </div>

        <div class="auth-field">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="2" class="auth-input auth-input-textarea" placeholder="Street Name, Barangay, City, Province" required>{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" />
        </div>

        <div class="auth-field">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" class="auth-input" placeholder="e.g., juandelacruz@example.com" value="{{ old('email') }}" required autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="auth-grid-row">
            <div class="auth-grid-col">
                <x-password-field id="password" name="password" label="Password" placeholder="Minimum 8 Characters" autocomplete="new-password" required />
            </div>

            <div class="auth-grid-col">
                <x-password-field id="password_confirmation" name="password_confirmation" label="Confirm Password" placeholder="Re-enter Password" autocomplete="new-password" required />
            </div>
        </div>

        <button type="submit" class="btn-maroon" style="width: 100%; border-radius: 8px;">
            Register Account
        </button>

        <div class="auth-link" style="text-align: center; font-size: 13px;">
            <a href="{{ route('login') }}" style="color: #800000; text-decoration: none; font-weight: 600;">
                Already Registered? Login Here
            </a>
        </div>
    </form>
</x-guest-layout>
