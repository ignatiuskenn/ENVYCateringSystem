<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ila Anju Foods — Driver Panel</title>

    <link rel="stylesheet" href="{{ asset('css/driver.css') }}">
</head>
<body>

@include('driver.partials.header')

<div class="driver-alert-wrap">
    <x-flash-alerts />
</div>

@include('driver.sections.profile')
@include('driver.sections.jobs')

<script src="{{ asset('js/utils/ui.js') }}"></script>
<script src="{{ asset('js/driver/portal.js') }}"></script>
</body>
</html>
