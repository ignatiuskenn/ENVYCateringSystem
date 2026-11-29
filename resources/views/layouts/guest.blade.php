<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ila Anju Foods - Account Access</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-body">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <img src="{{ asset('images/lechon.webp') }}" alt="" width="1600" height="1067" fetchpriority="high" class="auth-backdrop-img" aria-hidden="true">
    <div class="auth-overlay" aria-hidden="true"></div>

    <main id="main-content" class="auth-container" tabindex="-1">
        <div class="auth-card">
            <div class="auth-topbar">
                <a href="{{ url('/') }}" class="auth-home-link">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    <span>Back to Home</span>
                </a>
            </div>

            <header class="auth-header">
                <img src="{{ asset('images/ilaanju.jpg') }}" alt="Ila Anju Foods logo" width="84" height="84">
                <h1>Ila Anju Foods</h1>
                <p>Catering, Food Trays &amp; Lechon Belly in Southern Leyte</p>
            </header>

            {{ $slot }}
        </div>
    </main>

    <script src="{{ asset('js/utils/ui.js') }}"></script>
</body>
</html>
