<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ila Anju Foods - Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-sections.css') }}">
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<div class="admin-wrapper">
    @include('admin.partials.header')

    <x-flash-alerts />

    @include('admin.partials.metrics')

    <main id="main-content" tabindex="-1">
        @include('admin.sections.profile')
        @include('admin.sections.orders')
        @include('admin.sections.menu')
        @include('admin.sections.drivers')
        @include('admin.sections.settings')
        @include('admin.sections.analytics')
    </main>

    @include('admin.partials.bottom-nav')
</div>

@include('admin.modals.order-details')
@include('admin.modals.assign-driver')
@include('admin.modals.manual-order')
@include('admin.modals.menu-modals')
@include('admin.modals.driver-edit')
@include('admin.modals.settings-modals')
@include('admin.modals.media-lightboxes')

<script src="{{ asset('js/utils/money.js') }}"></script>
<script src="{{ asset('js/utils/ui.js') }}"></script>
<script src="{{ asset('js/admin/dashboard.js') }}"></script>
</body>
</html>
