@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-24">
    <!-- Header -->
    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200 sticky top-0 z-20">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders.index') }}" class="p-2 -ml-2 mr-2 text-gray-500 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-xl font-bold text-gray-900">Order #8832</h1>
                <span class="text-xs text-green-600 font-medium flex items-center mt-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 mr-1.5"></span> Paid
                </span>
            </div>
        </div>
    </div>

    <div class="p-4 space-y-4">

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Items</h3>
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <span class="font-bold text-gray-900">₦42,000</span>
            </div>

            <div class="border-t border-gray-100 pt-3 space-y-2">
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Subtotal</span>
                    <span>₦42,000</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Delivery (Ikeja)</span>
                    <span>₦3,000</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-900 pt-2 border-t border-gray-100 mt-2">
                    <span>Total Paid</span>
                    <span>₦45,000</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Info</h3>

            <div class="space-y-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <div>
                        <p class="font-medium text-gray-900">Chinedu Okafor</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <div class="flex-1 flex justify-between items-center">
                        <p class="font-medium text-blue-600">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">Call</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900">14 Allen Avenue</p>
                        <p class="text-sm text-gray-500">Ikeja</p>
                        <p class="text-sm text-gray-500">Lagos State</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Action Button fixed to bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10" x-data="{ marked: false }">
        <button
            @click="marked = true"
            x-show="!marked"
            class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors"
        >
            Mark as Shipped
        </button>

        <div x-show="marked" style="display: none;" class="w-full flex justify-center items-center py-4 px-4 rounded-lg bg-green-50 border border-green-200 text-green-700 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Order Marked as Shipped
        </div>
    </div>
</div>
@endsection
