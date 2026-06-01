@extends('shopsynch.layouts.app')

@section('title', 'Order Details - ShopSynch')

@section('header_actions')
<a href="/shopsynch/orders" class="text-gray-500 hover:text-gray-900 transition-colors text-sm font-medium">Back</a>
@endsection

@section('content')
<div x-data="{ status: 'pending' }" class="h-full flex flex-col pb-6 space-y-4">
    <!-- Status Header -->
    <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Order #1042</h2>
            <p class="text-xs text-gray-500 mt-0.5">Today, 2:30 PM</p>
        </div>
        <div :class="status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800'" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider transition-colors">
            <span x-text="status === 'pending' ? 'Pending' : 'Shipped'"></span>
        </div>
    </div>

    <!-- Product Summary -->
    <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100">
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Items</h3>
        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Nike Air Force 1</p>
                    <p class="text-xs text-gray-500">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-gray-900">₦45,000</p>
        </div>
        <div class="pt-3 flex justify-between text-sm">
            <span class="text-gray-500">Delivery Fee</span>
            <span class="font-medium text-gray-900">₦2,500</span>
        </div>
        <div class="pt-2 flex justify-between items-center">
            <span class="font-bold text-gray-900">Total Paid</span>
            <span class="text-xl font-black text-shopsynch-dark">₦47,500</span>
        </div>
    </div>

    <!-- Customer & Delivery Info -->
    <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 flex-grow">
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Customer Details</h3>

        <div class="space-y-4">
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Full Name</p>
                    <p class="font-bold text-gray-900 text-lg">Ibrahim Musa</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div class="flex-grow">
                    <p class="text-xs text-gray-500 font-medium">Phone Number</p>
                    <div class="flex justify-between items-center">
                        <p class="font-bold text-gray-900 text-lg">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-shopsynch bg-shopsynch-light p-2 rounded-lg hover:bg-green-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <div class="flex items-start space-x-3 bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium mb-1">Delivery Address</p>
                    <p class="font-bold text-gray-900 leading-snug">
                        14 Admiralty Way,<br>
                        Lekki Phase 1,<br>
                        Lagos State.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="pt-2">
        <button x-show="status === 'pending'" @click="status = 'shipped'" class="w-full bg-shopsynch hover:bg-shopsynch-dark text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-shopsynch/30 transition-all">
            Mark as Shipped
        </button>
        <button x-show="status === 'shipped'" style="display: none;" disabled class="w-full bg-gray-100 text-gray-400 py-4 rounded-xl font-bold text-lg flex items-center justify-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span>Order Shipped</span>
        </button>
    </div>
</div>
@endsection