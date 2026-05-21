@extends('shopsynch.layout')

@section('title', 'Create Quick Link')

@section('content')
<div class="h-full bg-white flex flex-col">
    <!-- Header -->
    <header class="p-6 border-b border-gray-100 flex items-center">
        <a href="/shopsynch/dashboard" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Create Quick Link</h1>
    </header>

    <!-- Form -->
    <main class="flex-1 p-6 overflow-y-auto">
        <form action="/shopsynch/link/success" method="GET" class="space-y-6">

            <!-- Link Type -->
            <div>
                <label class="block text-lg font-medium text-gray-700 mb-3">Link Type</label>
                <div class="flex space-x-4">
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="link_type" value="single" class="peer sr-only" checked>
                        <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center">
                            <span class="block font-bold text-gray-900">Single-Use</span>
                            <span class="text-xs text-gray-500">For one customer</span>
                        </div>
                    </label>
                    <label class="flex-1 cursor-pointer">
                        <input type="radio" name="link_type" value="reusable" class="peer sr-only">
                        <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-blue-600 peer-checked:bg-blue-50 transition text-center">
                            <span class="block font-bold text-gray-900">Reusable</span>
                            <span class="text-xs text-gray-500">For social bio</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Item Name -->
            <div>
                <label for="item_name" class="block text-lg font-medium text-gray-700 mb-2">Item Name</label>
                <input type="text" id="item_name" name="item_name" placeholder="e.g., AirForce 1 - Size 42" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Price -->
            <div>
                <label for="price" class="block text-lg font-medium text-gray-700 mb-2">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 text-lg font-bold">₦</span>
                    </div>
                    <input type="number" id="price" name="price" placeholder="0.00" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 pl-10 pr-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Quantity -->
            <div>
                <label for="quantity" class="block text-lg font-medium text-gray-700 mb-2">Quantity (Optional)</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Image Upload (Mock) -->
            <div>
                <label class="block text-lg font-medium text-gray-700 mb-2">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-sm text-gray-600">
                            <span class="relative font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                <span>Upload a file</span>
                            </span>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG up to 10MB</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 pb-8">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg text-xl transition duration-150">
                    Generate Link
                </button>
            </div>
        </form>
    </main>
</div>
@endsection
