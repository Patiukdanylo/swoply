<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace</title>
@vite('resources/css/app.css')
@vite('resources/js/app.js')
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-center">Simple Marketplace</h1>

    <div class="mb-6 text-center">
        <a href="{{ route('add-item') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Add New Item
        </a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        @foreach($items as $item)
            <div class="bg-white shadow-md rounded-lg p-4 border border-gray-200">
                <h2 class="text-xl font-semibold">{{ $item['title'] }}</h2>
                <p class="text-gray-600">{{ $item['description'] }}</p>
                <p class="mt-2 text-green-600 font-bold">${{ $item['price'] }}</p>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
