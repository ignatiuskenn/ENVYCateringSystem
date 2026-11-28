@if (session('success'))
    <div class="flash-alert-banner flash-alert-success" role="alert">
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flash-alert-banner flash-alert-error" role="alert">
        <span>{{ session('error') }}</span>
    </div>
@endif

@if (session('status'))
    <div class="flash-alert-banner flash-alert-status" role="alert">
        <span>
            {{ session('status') === 'verification-link-sent'
                ? __('A new verification link has been sent to the email address you provided during registration.')
                : session('status') }}
        </span>
    </div>
@endif

@if ($errors->any())
    <div class="flash-alert-banner flash-alert-errors" role="alert" data-persist="true">
        <strong class="flash-alert-errors-title">Please fix the following errors:</strong>
        <ul class="flash-alert-errors-list">
            @foreach ($errors->all() as $validationError)
                <li>{{ $validationError }}</li>
            @endforeach
        </ul>
    </div>
@endif
