<x-guest-layout>
    <p class="auth-help-text">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <x-password-field id="password" name="password" label="{{ __('Password') }}" autocomplete="current-password" required />

        <button type="submit" class="btn-maroon" style="width: 100%; border-radius: 8px;">
            {{ __('Confirm') }}
        </button>
    </form>
</x-guest-layout>
