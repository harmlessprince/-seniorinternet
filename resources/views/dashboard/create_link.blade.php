@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center sticky top-0 z-10">
    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="font-bold text-xl text-gray-900">Create Link</h1>
</header>

<div class="flex-1 overflow-y-auto pb-24 p-6">
    <form action="{{ route('link.success') }}" method="GET" class="space-y-6">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-center text-sm font-medium">
            <div class="flex-1 bg-white shadow-sm rounded-md py-2 text-gray-900 cursor-pointer">
                Single-Use Invoice
            </div>
            <div class="flex-1 py-2 text-gray-500 cursor-pointer">
                Reusable Product
            </div>
        </div>
        <p class="text-xs text-gray-500 text-center">Best for one-off customers in your DMs.</p>

        <!-- Product Image Upload (Mock) -->
        <div class="mt-4 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 cursor-pointer transition-colors">
            <div class="space-y-1 text-center">
                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex text-sm text-gray-600 justify-center">
                    <span class="relative cursor-pointer bg-transparent rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                        <span>Add Photo</span>
                    </span>
                </div>
                <p class="text-xs text-gray-500">Optional</p>
            </div>
        </div>

        <div>
            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" id="item_name" name="item_name" placeholder="e.g., AirForce 1 - Size 42" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-lg shadow-sm">
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 text-lg font-bold">₦</span>
                </div>
                <input type="number" id="price" name="price" placeholder="0.00" class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-lg font-bold">
            </div>
        </div>

        <div class="flex items-center justify-between bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-900">Quantity</label>
                <p class="text-xs text-gray-500">How many are they buying?</p>
            </div>
            <div class="flex items-center space-x-3">
                <button type="button" class="h-8 w-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50">-</button>
                <span class="font-bold text-lg w-4 text-center">1</span>
                <button type="button" class="h-8 w-8 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-50">+</button>
            </div>
        </div>

        <!-- Floating Action Button -->
        <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-white via-white to-transparent">
            <button type="submit" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-gray-900 hover:bg-black transition-colors">
                Generate Link
            </button>
        </div>
    </form>
</div>
@endsection
