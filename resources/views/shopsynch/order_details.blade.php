@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div x-data="{ orderStatus: 'pending' }" class="h-full min-h-screen relative flex flex-col bg-gray-50 pb-20">

    <!-- Top Header -->
    <div class="bg-white px-6 py-5 shadow-sm sticky top-0 z-10 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders') }}" class="mr-4 text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Order #ORD-123</h1>
        </div>
        <span class="text-xs bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full font-bold" x-show="orderStatus === 'pending'">Pending</span>
        <span class="text-xs bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold" x-show="orderStatus === 'shipped'" style="display: none;">Shipped</span>
    </div>

    <!-- Main Content -->
    <div class="p-6 flex-grow space-y-6">

        <!-- Order Items -->
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Items</h2>
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦ 25,000</p>
            </div>

            <div class="border-t border-gray-100 pt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-900">₦ 25,000</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Delivery Fee</span>
                    <span class="font-medium text-gray-900">₦ 2,500</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-100">
                    <span class="text-gray-900">Total Paid</span>
                    <span class="text-green-600">₦ 27,500</span>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="bg-white rounded-xl p-5 shadow-sm">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <div>
                        <p class="font-bold text-gray-900">Chinedu Okafor</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <div>
                        <p class="font-bold text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-600 text-xs font-medium mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <div>
                        <p class="font-bold text-gray-900">Delivery Address</p>
                        <p class="text-gray-600 text-sm mt-1">15 Admiralty Way, Lekki Phase 1</p>
                        <p class="text-gray-500 text-sm">Lagos</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Action Bottom Bar -->
    <div class="bg-white p-4 border-t border-gray-200 sticky bottom-0 z-10" x-show="orderStatus === 'pending'">
        <button @click="orderStatus = 'shipped'" class="w-full bg-blue-600 text-white rounded-xl py-4 font-bold text-lg shadow-lg hover:bg-blue-700 transition-colors focus:outline-none focus:ring-4 focus:ring-blue-300">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
