@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="{ isUpdating: false, status: 'new' }">
    <!-- Header -->
    <div class="px-5 py-4 bg-white border-b border-gray-100 flex items-center sticky top-0 z-10">
        <button onclick="window.history.back()" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </button>
        <h1 class="text-lg font-bold text-gray-800">Order Details</h1>
    </div>

    <div class="p-5 flex-1 overflow-y-auto pb-24">
        <!-- Status Banner -->
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6 flex items-center" x-show="status === 'new'">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3">
                <i class="fa-solid fa-box"></i>
            </div>
            <div>
                <h3 class="font-bold text-blue-900">Payment Received</h3>
                <p class="text-xs text-blue-700">Waiting for you to ship</p>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-4 mb-6 flex items-center" x-show="status === 'shipped'" style="display: none;">
            <div class="w-10 h-10 rounded-full bg-yellow-100 text-yellow-600 flex items-center justify-center mr-3">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <h3 class="font-bold text-yellow-900">Order Shipped</h3>
                <p class="text-xs text-yellow-700">Out for delivery</p>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Items</h2>

            <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                    <span class="font-medium text-gray-800">1x</span>
                    <span class="ml-2 text-gray-700">AirForce 1 - Size 42</span>
                </div>
                <span class="font-medium text-gray-800">₦25,000</span>
            </div>

            <div class="border-t border-gray-100 my-3"></div>

            <div class="flex justify-between text-sm text-gray-500 mb-1">
                <span>Subtotal</span>
                <span>₦25,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500 mb-3">
                <span>Delivery Fee (Lagos - Ikeja)</span>
                <span>₦2,500</span>
            </div>

            <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg">
                <span class="font-bold text-gray-800">Total Paid</span>
                <span class="font-bold text-blue-600 text-lg">₦27,500</span>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Customer & Logistics</h2>

            <div class="space-y-4">
                <div class="flex items-start">
                    <i class="fa-solid fa-user text-gray-400 mt-1 w-6"></i>
                    <div>
                        <p class="text-xs text-gray-500">Name</p>
                        <p class="font-medium text-gray-800">Ibrahim Musa</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-phone text-gray-400 mt-1 w-6"></i>
                    <div>
                        <p class="text-xs text-gray-500">Phone</p>
                        <p class="font-medium text-gray-800">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-600 text-xs font-medium mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-location-dot text-gray-400 mt-1 w-6"></i>
                    <div>
                        <p class="text-xs text-gray-500">Delivery Address</p>
                        <p class="font-medium text-gray-800">14 Allen Avenue</p>
                        <p class="text-gray-600 text-sm">Ikeja, Lagos State</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Action -->
    <div class="fixed bottom-0 max-w-md w-full bg-white border-t border-gray-100 p-5 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-show="status === 'new'">
        <button
            @click="isUpdating = true; setTimeout(() => { isUpdating = false; status = 'shipped'; }, 1000)"
            :disabled="isUpdating"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white shadow-md py-3.5 rounded-lg font-semibold text-base transition-colors duration-200 flex justify-center items-center">
            <span x-show="!isUpdating">Mark as Shipped</span>
            <span x-show="isUpdating"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Updating...</span>
        </button>
    </div>
</div>
@endsection
