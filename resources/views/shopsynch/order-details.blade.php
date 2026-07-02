@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div x-data="{ isShipped: false }" class="h-full flex flex-col bg-gray-50 pb-20">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center border-b border-gray-200 sticky top-0 z-20">
        <a href="{{ route('shopsynch.orders') }}" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors mr-2">
            <i class="fa-solid fa-arrow-left text-gray-700"></i>
        </a>
        <div>
            <h1 class="text-lg font-bold text-gray-900">Order #ORD-1092</h1>
            <p class="text-xs text-gray-500">Placed 10 mins ago</p>
        </div>
    </div>

    <!-- Details Content -->
    <div class="p-6 overflow-y-auto flex-grow space-y-6">

        <!-- Status Banner -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center" x-show="!isShipped">
            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mr-4">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <h3 class="font-bold text-yellow-800">Pending Fulfillment</h3>
                <p class="text-sm text-yellow-600">Customer is waiting for this item.</p>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center" x-show="isShipped" style="display: none;">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-4">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div>
                <h3 class="font-bold text-blue-800">Shipped</h3>
                <p class="text-sm text-blue-600">Item is on the way to the customer.</p>
            </div>
        </div>

        <!-- Item Summary -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Item Details</h2>
            <div class="flex justify-between items-center pb-4 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fa-solid fa-shoe-prints text-gray-400"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <span class="font-bold text-gray-900">₦25,000</span>
            </div>
            <div class="pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Delivery Fee (Lagos Island)</span>
                    <span>₦4,000</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-900 pt-2 border-t border-gray-100">
                    <span>Total Paid</span>
                    <span class="text-green-600">₦29,000</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Customer & Delivery</h2>

            <div class="space-y-4">
                <div class="flex items-start">
                    <i class="fa-regular fa-user text-gray-400 w-6 mt-1"></i>
                    <div>
                        <p class="text-xs text-gray-500">Customer Name</p>
                        <p class="font-bold text-gray-900">Oluwaseun Adeyemi</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-phone text-gray-400 w-6 mt-1"></i>
                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="font-bold text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-600 text-sm font-medium mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-location-dot text-gray-400 w-6 mt-1"></i>
                    <div>
                        <p class="text-xs text-gray-500">Delivery Address</p>
                        <p class="font-bold text-gray-900 leading-tight mt-1">
                            14 Admiralty Way, Lekki Phase 1,<br>
                            Lagos Island, Lagos State.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="p-6 bg-white border-t border-gray-200 mt-auto" x-show="!isShipped">
        <button @click="isShipped = true" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
            <i class="fa-solid fa-box-check mr-2"></i> Mark as Shipped
        </button>
    </div>
</div>
@endsection
