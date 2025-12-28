<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swoply</title>
    <link rel="icon" href="/favicon.png" type="image/png" sizes="64x64">
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
    @vite('resources/js/floating-icons.js')
</head>
<body class="min-h-screen bg-white">
    @include('marketplace.partials.header')

    <main>
        {{ $slot }}
    </main>

    @include('marketplace.partials.footer')
    
    <!-- Toast Notifications -->
    <x-toast />
</body>
</html>
