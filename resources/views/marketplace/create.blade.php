<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Item</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-lg mx-auto p-6 mt-10 bg-white shadow-md rounded-lg">
    <h1 class="text-2xl font-bold mb-4 text-center">Add New Item</h1>

    <form class="space-y-4" enctype="multipart/form-data">
        <div>
            <label class="block mb-1 font-medium">Title</label>
            <input type="text" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="title">
        </div>

        <div>
            <label class="block mb-1 font-medium">Description</label>
            <textarea class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="description"></textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Price ($)</label>
            <input type="number" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="price">
        </div>

        <div>
            <label class="block mb-1 font-medium">Category</label>
            <select class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="category_id">
                <option value="">Select a category</option>
                <!-- Example categories -->
                <option value="1">Electronics</option>
                <option value="2">Furniture</option>
                <option value="3">Clothing</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Condition</label>
            <select class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="condition">
                <option value="">Select condition</option>
                <option value="new">New</option>
                <option value="used">Used</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Photos</label>
            <input type="file" class="w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-300" wire:model="photos" multiple>
            <small class="text-gray-500">You can upload multiple photos.</small>
        </div>

        <div class="text-center">
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Submit
            </button>
        </div>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('home') }}" class="text-blue-500 hover:underline">Back to Marketplace</a>
    </div>
</div>

</body>
</html>

