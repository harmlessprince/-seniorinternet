@extends('shopsynch.layouts.app')

@section('title', 'Order Details - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <div class="bg-white p-4 shadow-sm z-10 flex items-center border-b border-gray-100">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600 mr-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Order #ORD-8492</h1>
    </div>

    <div class="flex-1 overflow-y-auto p-4">

        <!-- Order Status -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-4 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-2 h-2 rounded-full bg-yellow-500 mr-2"></div>
                <span class="text-yellow-800 font-bold text-sm">Action Required: Fulfillment</span>
            </div>
        </div>

        <!-- Product Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Items</h2>
            <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-50">
                <div>
                    <p class="font-bold text-gray-900 text-base">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
            <div class="flex justify-between items-center text-sm mb-1">
                <p class="text-gray-500">Delivery Fee</p>
                <p class="font-medium text-gray-900">₦2,500</p>
            </div>
            <div class="flex justify-between items-center mt-2 pt-2 border-t border-gray-100">
                <p class="font-bold text-gray-900">Total Paid</p>
                <p class="font-bold text-green-600 text-lg">₦27,500</p>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Information</h2>

            <div class="mb-4">
                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                <p class="font-bold text-gray-900">Oluwaseun Adeyemi</p>
            </div>

            <div class="mb-4 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                    <p class="font-bold text-gray-900">0801 234 5678</p>
                </div>
                <a href="tel:08012345678" class="w-10 h-10 bg-green-50 rounded-full flex items-center justify-center text-green-600 hover:bg-green-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </a>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Delivery Address</p>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                    <p class="font-medium text-gray-900 text-sm leading-relaxed">
                        14 Awolowo Road<br>
                        Ikeja, Lagos State
                    </p>
                </div>
            </div>
        </div>

    </div>

    <!-- Action Button -->
    <div class="p-4 bg-white border-t border-gray-100 z-10" x-data="{ marked: false }">
        <button x-show="!marked" @click="marked = true" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-md transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            Mark as Shipped
        </button>
        <button x-show="marked" disabled class="w-full bg-gray-100 text-gray-500 font-bold py-4 rounded-xl flex items-center justify-center" style="display: none;">
            <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            Order Shipped
        </button>
    </div>
</div>
@endsection
