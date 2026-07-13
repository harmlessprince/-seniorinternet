@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{ loading: false, marked: false }" class="flex-grow flex flex-col p-6 pt-10 overflow-y-auto hide-scrollbar">
    <div class="flex items-center space-x-4 mb-8">
        <a href="{{ route('shopsynch.orders.index') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #ORD_123</h1>
    </div>

    <!-- Status Badge -->
    <div class="mb-6 flex">
        <span x-show="!marked" class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">PENDING FULFILLMENT</span>
        <span x-show="marked" class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full" style="display: none;">SHIPPED</span>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-6">
        <h2 class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wide">Items Paid For</h2>
        <div class="flex justify-between items-center mb-2">
            <p class="font-bold text-gray-900">1x AirForce 1 - Size 42</p>
            <p class="font-semibold">₦40,000</p>
        </div>
        <div class="flex justify-between items-center text-sm text-gray-500 mb-4 pb-4 border-b border-gray-100">
            <p>Delivery (Lagos Mainland)</p>
            <p>₦5,000</p>
        </div>
        <div class="flex justify-between items-center">
            <p class="font-bold text-gray-900">Total Paid</p>
            <p class="font-bold text-green-600 text-xl">₦45,000</p>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-8">
        <h2 class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wide">Deliver To</h2>

        <div class="space-y-4">
            <div class="flex items-start space-x-3">
                <i class="fa-solid fa-user text-gray-400 mt-1 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Customer Name</p>
                    <p class="font-semibold text-gray-900">Chukwuemeka O.</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fa-solid fa-phone text-gray-400 mt-1 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Phone Number</p>
                    <p class="font-semibold text-gray-900">0801 234 5678</p>
                    <a href="tel:08012345678" class="text-blue-600 text-xs font-semibold mt-1 inline-block">Call Customer</a>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fa-solid fa-location-dot text-gray-400 mt-1 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Delivery Address</p>
                    <p class="font-semibold text-gray-900">15 Adeola Odeku Street, Victoria Island, Lagos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div x-show="!marked" class="mt-auto space-y-3">
        <button @click="loading = true; setTimeout(() => { loading = false; marked = true; }, 1000)" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
            <span x-show="!loading">Mark as Shipped</span>
            <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
        </button>
        <button class="w-full bg-white text-gray-700 font-semibold py-4 rounded-xl shadow-sm border border-gray-200 active:scale-95 transition-transform flex justify-center items-center space-x-2">
            <i class="fa-brands fa-whatsapp text-[#25D366]"></i>
            <span>Message on WhatsApp</span>
        </button>
    </div>

    <div x-show="marked" style="display: none;" class="mt-auto p-4 bg-blue-50 border border-blue-100 rounded-xl text-center">
        <p class="text-blue-800 font-medium text-sm">Order marked as shipped!</p>
    </div>
</div>
@endsection
