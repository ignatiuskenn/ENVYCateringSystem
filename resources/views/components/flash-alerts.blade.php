@if (session('success'))
    <div class="flash-alert-banner flash-alert-success" role="alert">
        <div class="flash-alert-body">
            <svg class="flash-alert-icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="flash-alert-close" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="flash-alert-banner flash-alert-error" role="alert">
        <div class="flash-alert-body">
            <svg class="flash-alert-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="flash-alert-close" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if (session('status'))
    <div class="flash-alert-banner flash-alert-status" role="alert">
        <div class="flash-alert-body">
            <svg class="flash-alert-icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span>
                {{ session('status') === 'verification-link-sent'
                    ? __('A new verification link has been sent to the email address you provided during registration.')
                    : session('status') }}
            </span>
        </div>
        <button type="button" class="flash-alert-close" aria-label="Dismiss notification">&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="flash-alert-banner flash-alert-errors" role="alert" data-persist="true">
        <div class="flash-alert-body">
            <svg class="flash-alert-icon" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong class="flash-alert-errors-title">Please fix the following errors:</strong>
                <ul class="flash-alert-errors-list">
                    @foreach ($errors->all() as $validationError)
                        <li>{{ $validationError }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="flash-alert-close" aria-label="Dismiss errors">&times;</button>
    </div>
@endif
