<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen bg-white">
    @include('marketplace.partials.header')

    <div class="container">
        <h1>Marketplace</h1>
    </div>

    @include('marketplace.partials.footer')
</body>
</html>
