<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ILA ANJU Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-sections.css') }}">
</head>
<body>

<div class="admin-wrapper">
    <x-flash-alerts />

    @include('admin.partials.header')
    @include('admin.partials.metrics')

    @include('admin.sections.profile')
    @include('admin.sections.orders')
    @include('admin.sections.menu')
    @include('admin.sections.drivers')
    @include('admin.sections.settings')
    @include('admin.sections.analytics')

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
