@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-24 overflow-y-auto" x-data="{ status: 'pending', loading: false, markShipped() { this.loading = true; setTimeout(() => { this.loading = false; this.status = 'shipped'; }, 1000); } }">

    <!-- Header -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 sticky top-0 z-20 flex items-center justify-between">
        <a href="{{ route('shopsynch.orders') }}" class="w-10 h-10 flex items-center justify-center rounded-full bg-gray-50 text-gray-600 hover:bg-gray-100 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Order #{{ $id ?? 'ORD-9821' }}</h1>
        <div class="w-10"></div> <!-- Spacer for center alignment -->
    </div>

    <!-- Status Banner -->
    <div class="px-4 pt-6 pb-2">
        <div x-show="status === 'pending'" class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-start space-x-3">
            <i class="fa-solid fa-clock text-yellow-500 mt-0.5"></i>
            <div>
                <h3 class="font-bold text-yellow-800 text-sm">Action Required</h3>
                <p class="text-xs text-yellow-700 mt-1">This order is pending fulfillment. Ship the item and mark it as shipped below.</p>
            </div>
        </div>

        <div x-show="status === 'shipped'" style="display: none;" class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start space-x-3">
            <i class="fa-solid fa-truck-fast text-blue-500 mt-0.5"></i>
            <div>
                <h3 class="font-bold text-blue-800 text-sm">Order Shipped</h3>
                <p class="text-xs text-blue-700 mt-1">You have marked this order as shipped. The customer will be notified.</p>
            </div>
        </div>
    </div>

    <div class="px-4 py-4 space-y-6">

        <!-- Items Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Item Details</h2>
            <div class="flex justify-between items-center pb-4 border-b border-gray-50 mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-shoe-prints"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee (Lagos Mainland)</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-indigo-600 pt-2 border-t border-gray-50 mt-2">
                    <span>Total Paid</span>
                    <span>₦27,500</span>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Customer & Delivery</h2>

            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <i class="fa-regular fa-user text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Customer Name</p>
                        <p class="font-bold text-gray-900">Oluwaseun Adebayo</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-phone text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="font-bold text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-xs text-indigo-600 font-medium mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start space-x-3 bg-gray-50 p-3 rounded-xl border border-gray-100">
                    <div class="w-8 h-8 rounded-full bg-red-50 text-red-500 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                        <p class="font-medium text-sm text-gray-900 leading-snug">
                            14 Herbert Macaulay Way, <br>
                            Yaba, <br>
                            Lagos State.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Action Buttons (Sticky Bottom) -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-4 py-4 z-10 pb-8 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button x-show="status === 'pending'" @click="markShipped()" :disabled="loading" class="w-full flex justify-center py-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition-colors disabled:opacity-50">
            <span x-show="!loading">Mark as Shipped</span>
            <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin"></i> Updating...</span>
        </button>

        <div x-show="status === 'shipped'" style="display: none;" class="flex space-x-3">
            <button class="w-full flex justify-center py-4 border border-gray-300 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                Contact Customer
            </button>
        </div>
    </div>

</div>
@endsection