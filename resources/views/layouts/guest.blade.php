<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ILA ANJU FOODS</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body class="auth-body">

    <div class="auth-overlay"></div>

    <div class="auth-container">

        <div class="auth-card">

            <div class="auth-header">

                <img
                    src="{{ asset('images/ilaanju.jpg') }}"
                    alt="ILA ANJU">

                <h1>ILA ANJU FOODS</h1>

                <p>
                    Premium Catering • Food Trays •
                    Lechon Belly • Southern Leyte
                </p>

            </div>

            {{ $slot }}

        </div>

    </div>

</body>
</html>