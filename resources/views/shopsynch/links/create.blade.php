@extends('shopsynch.layout')

@section('title', 'Create Link')

@section('header')
    <div class="flex items-center">
        <a href="#" class="text-gray-500 hover:text-gray-700 mr-3">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Create Link</h1>
    </div>
@endsection

@section('content')
<div class="mt-2">
    <form action="#" method="POST" class="space-y-6">

        <!-- Link Type Toggle -->
        <div class="bg-white rounded-xl p-1 shadow-sm border border-gray-100 flex">
            <button type="button" class="flex-1 py-2 text-sm font-medium rounded-lg bg-blue-100 text-blue-800 shadow">
                Single-Use Invoice
            </button>
            <button type="button" class="flex-1 py-2 text-sm font-medium rounded-lg text-gray-500 hover:text-gray-700">
                Reusable Product
            </button>
        </div>
        <p class="text-xs text-gray-500 px-1">Best for specific customers in the DMs. The link expires after they pay.</p>

        <!-- Product Details -->
        <div class="space-y-4 bg-white p-4 rounded-xl shadow-sm border border-gray-100">

            <!-- Add Image -->
            <div class="flex items-center justify-center w-full">
                <label for="dropzone-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-gray-400 mb-2"></i>
                        <p class="mb-1 text-sm text-gray-500 font-semibold">Tap to add photo</p>
                        <p class="text-xs text-gray-400">(Optional)</p>
                    </div>
                    <input id="dropzone-file" type="file" class="hidden" accept="image/*" />
                </label>
            </div>

            <div>
                <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" id="item_name" name="item_name" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg" placeholder="e.g. AirForce 1 - Size 42" required>
            </div>

            <div class="flex space-x-4">
                <div class="flex-1">
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-lg">₦</span>
                        </div>
                        <input type="number" id="price" name="price" class="block w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg font-bold text-gray-800" placeholder="0.00" required>
                    </div>
                </div>

                <div class="w-24">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                    <input type="number" id="quantity" name="quantity" min="1" value="1" class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-lg text-center font-bold text-gray-800" required>
                </div>
            </div>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-md text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                Generate Link
            </button>
        </div>
    </form>
</div>
@endsection
