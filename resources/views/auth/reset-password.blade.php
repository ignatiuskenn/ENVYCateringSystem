<x-guest-layout>
    <x-flash-alerts />

    <form method="POST" action="{{ route('password.store') }}" class="auth-form-stack" data-prevent-double-submit>
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-field">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="auth-input" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-password-field id="password" name="password" label="{{ __('New Password') }}" autocomplete="new-password" required />
        <x-password-field id="password_confirmation" name="password_confirmation" label="{{ __('Confirm Password') }}" autocomplete="new-password" required />

        <button type="submit" class="btn-maroon" style="width: 100%; border-radius: 8px;">
            {{ __('Reset Password') }}
        </button>
    </form>
</x-guest-layout>
