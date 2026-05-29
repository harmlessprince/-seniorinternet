@extends('shopsynch.layouts.app')

@section('title', '| Order Details')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50 pb-24">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center justify-between z-10 sticky top-0">
        <a href="{{ route('shopsynch.orders') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Order #ORD-8492</h1>
        <div class="w-10"></div>
    </div>

    <div class="p-6 space-y-6">
        <!-- Status Banner -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center">
            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-yellow-800">Pending Fulfillment</h3>
                <p class="text-sm text-yellow-700">Paid 2 hours ago</p>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Item Details</h3>
            <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500 font-bold mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦45,000</p>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal</span>
                    <span>₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Delivery Fee (Lagos Island)</span>
                    <span>₦3,500</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 pt-2 border-t border-gray-100 mt-2">
                    <span>Total Paid</span>
                    <span class="text-green-600">₦48,500</span>
                </div>
            </div>
        </div>

        <!-- Customer & Delivery -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Customer & Delivery</h3>

            <div class="space-y-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <div>
                        <p class="text-sm text-gray-500">Customer</p>
                        <p class="font-bold text-gray-900">Ngozi Adeleke</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <div>
                        <p class="text-sm text-gray-500">Phone Number</p>
                        <p class="font-bold text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-green-600 text-sm font-medium hover:underline mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <div>
                        <p class="text-sm text-gray-500">Delivery Address</p>
                        <p class="font-bold text-gray-900 leading-snug">14 Admiralty Way,<br>Lekki Phase 1,<br>Lagos State</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button Pinned to Bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-gray-50 via-gray-50 to-transparent" x-data="{ marked: false }">
        <button type="button" @click="marked = true" x-show="!marked" class="w-full bg-black text-white font-bold h-14 rounded-xl shadow-xl hover:bg-gray-800 transition active:scale-95 flex items-center justify-center text-lg">
            Mark as Shipped
        </button>
        <button type="button" x-show="marked" style="display: none;" disabled class="w-full bg-green-100 text-green-800 font-bold h-14 rounded-xl flex items-center justify-center text-lg cursor-not-allowed">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Order Marked Shipped
        </button>
    </div>
</div>
@endsection
