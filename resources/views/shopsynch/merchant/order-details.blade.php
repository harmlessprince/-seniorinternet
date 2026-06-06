@extends('shopsynch.layouts.app')

@section('header')
<div class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-100">
    <a href="{{ route('shopsynch.orders') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <div>
        <h1 class="text-lg font-bold">Order Details</h1>
        <p class="text-xs text-gray-500">#ORD-8492</p>
    </div>
</div>
@endsection

@section('content')
<div class="p-4 bg-gray-50 flex-grow" x-data="{ status: 'pending' }">

    <!-- Status Banner -->
    <div class="bg-yellow-100 text-yellow-800 p-4 rounded-xl mb-4 flex items-center" x-show="status === 'pending'">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <p class="font-bold">Pending Fulfillment</p>
            <p class="text-sm opacity-90">Customer has paid. Awaiting shipment.</p>
        </div>
    </div>
    <div class="bg-blue-100 text-blue-800 p-4 rounded-xl mb-4 flex items-center" x-show="status === 'shipped'" style="display:none;">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
        </svg>
        <div>
            <p class="font-bold">Order Shipped</p>
            <p class="text-sm opacity-90">On the way to the customer.</p>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Items</h2>
        <div class="flex justify-between items-center mb-3">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center mr-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-gray-900">₦22,500</p>
        </div>

        <div class="border-t border-gray-100 pt-3 mt-3">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-semibold">₦22,500</span>
            </div>
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Delivery (Lagos Island)</span>
                <span class="font-semibold">₦2,500</span>
            </div>
            <div class="flex justify-between text-lg font-bold mt-2 pt-2 border-t border-gray-100">
                <span>Total Paid</span>
                <span class="text-green-600">₦25,000</span>
            </div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Customer Details</h2>

        <div class="mb-4">
            <p class="text-sm text-gray-500 mb-1">Name</p>
            <p class="font-bold text-gray-900 text-lg">Chuks Ebuka</p>
        </div>

        <div class="mb-4">
            <p class="text-sm text-gray-500 mb-1">Phone Number</p>
            <div class="flex items-center justify-between">
                <p class="font-bold text-gray-900 text-lg">08012345678</p>
                <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </a>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500 mb-1">Delivery Address</p>
            <p class="font-bold text-gray-900 bg-gray-50 p-3 rounded-lg border border-gray-100">
                14 Admiralty Way,<br>
                Lekki Phase 1,<br>
                Lagos State.
            </p>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-6 mb-8" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg shadow-md transition-all">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection