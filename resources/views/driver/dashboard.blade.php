<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ila Anju Foods - Driver Dispatch</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/driver.css') }}">
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

@include('driver.partials.header')

<div class="driver-alert-wrap">
    <x-flash-alerts />
</div>

<main id="main-content" tabindex="-1">
    @include('driver.sections.profile')
    @include('driver.sections.jobs')
</main>

<script src="{{ asset('js/utils/ui.js') }}"></script>
<script src="{{ asset('js/driver/portal.js') }}"></script>
</body>
</html>
