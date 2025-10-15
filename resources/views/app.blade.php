<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @inertiaHead
{{--        <title inertia>{{ config('app.name', 'Laravel') }}</title>--}}

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600&display=swap" rel="stylesheet" />

        <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
        <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
        <link rel="shortcut icon" href="/favicon.ico" />
        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
        <meta name="apple-mobile-web-app-title" content="Где поработать?" />
        <link rel="manifest" href="/site.webmanifest" />

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="https://api-maps.yandex.ru/v3/?apikey=7ac83bb7-9568-4a8c-a5e1-946a39062e25&lang=ru_RU"></script>
        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        <script src="https://api-maps.yandex.ru/3.0/?apikey=4c3753c2-52c7-4fa2-8e9f-6b781c43628f&lang=ru_RU"></script>
    </head>
    <body class="font-sans antialiased">
    <script src="https://widget.cloudpayments.ru/bundles/cloudpayments.js"></script>
        @inertia
    </body>
</html>
