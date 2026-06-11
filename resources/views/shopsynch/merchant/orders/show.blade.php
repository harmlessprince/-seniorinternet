@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<header class="bg-white px-4 py-4 shadow-sm flex items-center z-10 relative">
    <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-gray-600 hover:text-black mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div class="font-bold text-lg text-gray-800">Order #ORD-{{ rand(1000, 9999) }}</div>
</header>

<main class="flex-1 p-4 overflow-y-auto" x-data="{ status: 'new' }">

    <!-- Order Status Alert -->
    <div x-show="status === 'new'" class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex items-start">
        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <h4 class="text-sm font-bold text-yellow-800">Awaiting Fulfillment</h4>
            <p class="text-xs text-yellow-700 mt-1">Please package the item and prepare it for delivery.</p>
        </div>
    </div>

    <div x-show="status === 'shipped'" class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-start" style="display: none;">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
        <div>
            <h4 class="text-sm font-bold text-blue-800">Order Shipped</h4>
            <p class="text-xs text-blue-700 mt-1">The order is currently out for delivery.</p>
        </div>
    </div>

    <!-- Product Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Item Details</h3>
        <div class="flex items-center">
            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                <div class="text-sm text-gray-500">Qty: 1</div>
            </div>
            <div class="font-bold text-gray-900">₦25,000</div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Information</h3>
        <div class="space-y-3">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <div>
                    <div class="text-sm font-semibold text-gray-900">Boluwatife Adeyemi</div>
                    <div class="text-xs text-gray-500">Paid 2 mins ago via Paystack</div>
                </div>
            </div>
            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <div class="text-sm font-medium text-gray-900">08012345678 <a href="tel:08012345678" class="text-green-600 text-xs ml-2 hover:underline">Call</a></div>
            </div>
        </div>
    </div>

    <!-- Delivery Address -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-8">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Address</h3>
        <div class="flex items-start">
            <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <div>
                <p class="text-sm text-gray-900 leading-relaxed font-medium">14 Awolowo Road, Ikoyi</p>
                <p class="text-sm text-gray-600">Lagos Island, Lagos State</p>
                <div class="mt-2 text-xs font-semibold bg-gray-100 inline-block px-2 py-1 rounded text-gray-700">Delivery Zone: Lagos Island (₦4,000)</div>
            </div>
        </div>
    </div>

    <!-- Payment Summary -->
    <div class="bg-gray-50 rounded-xl p-4 mb-8">
        <div class="flex justify-between text-sm mb-2">
            <span class="text-gray-600">Subtotal</span>
            <span class="font-medium text-gray-900">₦25,000</span>
        </div>
        <div class="flex justify-between text-sm mb-4">
            <span class="text-gray-600">Delivery Fee</span>
            <span class="font-medium text-gray-900">₦4,000</span>
        </div>
        <div class="flex justify-between font-bold text-lg border-t border-gray-200 pt-4">
            <span class="text-gray-900">Total Paid</span>
            <span class="text-gray-900">₦29,000</span>
        </div>
    </div>

    <!-- Actions -->
    <div x-show="status === 'new'" class="pb-6">
        <button @click="status = 'shipped'" class="w-full bg-black text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:bg-gray-800 transition-colors flex justify-center items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            Mark as Shipped
        </button>
    </div>

</main>
@endsection