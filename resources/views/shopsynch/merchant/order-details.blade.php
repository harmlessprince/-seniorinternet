@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div x-data="{ shipped: false }" class="flex flex-col h-full bg-gray-50 pb-24">
    <!-- Header -->
    <header class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/merchant/orders" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900 flex-grow">Order #1042</h1>
        <span x-show="!shipped" class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-bold">Pending</span>
        <span x-show="shipped" style="display: none;" class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-bold">Shipped</span>
    </header>

    <main class="flex-grow p-4 overflow-y-auto space-y-4">
        <!-- Item Summary -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Items</h3>
            <div class="flex justify-between items-center pb-3 border-b border-gray-100 mb-3">
                <div class="flex items-center space-x-3">
                    <div class="bg-gray-100 w-12 h-12 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shoe-prints text-gray-400"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="flex justify-between items-center text-sm text-gray-600 mb-2">
                <span>Subtotal</span>
                <span>₦25,000</span>
            </div>
            <div class="flex justify-between items-center text-sm text-gray-600 mb-3">
                <span>Delivery Fee (Ikeja)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-green-600 text-lg">₦27,500</span>
            </div>
        </div>

        <!-- Customer & Delivery Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Delivery Information</h3>

            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="far fa-user text-sm"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-500 mb-0.5">Customer Name</p>
                        <p class="font-bold text-gray-900">Samuel Olawale</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-phone text-sm"></i>
                    </div>
                    <div class="ml-3 flex-grow flex justify-between items-center">
                        <div>
                            <p class="text-xs text-gray-500 mb-0.5">Phone Number</p>
                            <p class="font-bold text-gray-900">0801 234 5678</p>
                        </div>
                        <a href="tel:08012345678" class="bg-green-50 text-green-600 p-2 rounded-lg border border-green-200">
                            <i class="fas fa-phone-alt"></i> Call
                        </a>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs text-gray-500 mb-0.5">Full Delivery Address</p>
                        <p class="font-bold text-gray-900 leading-tight">15 Allen Avenue, <br>Ikeja, Lagos State.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center text-xs text-gray-400 mt-4">
            Paid on Oct 24, 2023 at 2:15 PM via Paystack
        </div>
    </main>

    <!-- Sticky Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button x-show="!shipped" @click="shipped = true" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-bold text-lg shadow-md transition-colors flex justify-center items-center">
            <i class="fas fa-box mr-2"></i>
            Mark as Shipped
        </button>
        <button x-show="shipped" style="display: none;" disabled class="w-full bg-gray-100 text-green-700 py-4 rounded-xl font-bold text-lg border border-green-200 flex justify-center items-center">
            <i class="fas fa-check-circle mr-2"></i>
            Order Shipped
        </button>
    </div>
</div>
@endsection
