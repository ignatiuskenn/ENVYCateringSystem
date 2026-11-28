@props([
    'id',
    'name',
    'label' => 'Password',
    'placeholder' => '',
    'required' => false,
    'autocomplete' => null,
])

<div class="password-field-group">
    <label for="{{ $id }}" class="password-field-label">{{ $label }}</label>
    <div class="password-field-wrapper">
        <input
            type="password"
            id="{{ $id }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            @if ($required) required @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            {{ $attributes->merge(['class' => 'password-field-input']) }}
        >
        <button
            type="button"
            class="password-toggle-btn"
            aria-label="Toggle password visibility"
            aria-pressed="false"
            onclick="window.IlaAnjuUI.togglePasswordVisibility('{{ $id }}', this)"
        >
            <svg class="slash-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"></path>
                <path d="M6.61 6.61A13.52 13.52 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"></path>
                <line x1="2" y1="2" x2="22" y2="22"></line>
            </svg>
            <svg class="open-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M1 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        </button>
    </div>
    <x-input-error :messages="$errors->get($name)" />
</div>
