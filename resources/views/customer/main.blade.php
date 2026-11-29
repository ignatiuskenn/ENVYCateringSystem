<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ila Anju Foods - Customer Ordering Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
</head>
<body>
<a href="#main-content" class="skip-link">Skip to main content</a>

<div class="customer-wrapper">
    @include('customer.partials.header')

    <div class="customer-flash-wrap">
        <x-flash-alerts />
    </div>

    <main id="main-content" tabindex="-1">
        @include('customer.sections.profile')
        @include('customer.sections.menu')
        @include('customer.sections.checkout')
        @include('customer.sections.tracker')
    </main>

    @include('customer.partials.cart-bar')
    @include('customer.partials.bottom-nav')
</div>

@include('customer.modals.receipt-lightbox')
@include('customer.modals.cart')
@include('customer.modals.menu-detail')

@php
    $portalBootstrap = [
        'cartTotalPesos' => number_format((float) $cartTotal, 2, '.', ''),
        'busyDates' => $busyDatesCollection ?? [],
        'blackoutDates' => $blackoutDatesCollection ?? [],
        'rushWindowDays' => (int) config('ilaanju.rush_window_days', 2),
        'contactNumber' => $setting?->contact_number ?? config('ilaanju.default_contact_number'),
    ];
@endphp
<script id="ilaanjuCustomerConfig" type="application/json">@json($portalBootstrap)</script>
<script src="{{ asset('js/utils/money.js') }}"></script>
<script src="{{ asset('js/utils/ui.js') }}"></script>
<script src="{{ asset('js/customer/portal.js') }}"></script>
</body>
</html>
