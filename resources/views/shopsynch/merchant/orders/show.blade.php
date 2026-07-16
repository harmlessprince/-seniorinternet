@extends('shopsynch.layouts.app')

@section('header')
    <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-gray-600 hover:text-gray-900 px-2 py-1">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Order #1042</h1>
    <div class="w-8"></div>
@endsection

@section('content')
<div class="px-4 py-6 pb-24" x-data="{ status: 'pending', loading: false }">

    <!-- Status Banner -->
    <div
        class="rounded-xl p-4 mb-6 flex items-center justify-between shadow-sm transition-colors duration-300"
        :class="status === 'pending' ? 'bg-yellow-50 border border-yellow-200' : 'bg-blue-50 border border-blue-200'"
    >
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full flex items-center justify-center mr-3" :class="status === 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600'">
                <i class="fas fa-box" x-show="status === 'pending'"></i>
                <i class="fas fa-truck" x-show="status === 'shipped'" style="display: none;"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-900 text-lg" x-text="status === 'pending' ? 'Awaiting Dispatch' : 'Shipped'"></h2>
                <p class="text-xs text-gray-600" x-text="status === 'pending' ? 'Paid: Today, 10:23 AM' : 'Updated just now'"></p>
            </div>
        </div>
    </div>

    <!-- Customer Details Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm mb-6 overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="font-bold text-gray-800"><i class="fas fa-user-circle mr-2 text-gray-500"></i>Customer Info</h3>
        </div>
        <div class="p-4 space-y-4">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Name</p>
                <p class="font-medium text-gray-900 text-lg">Chinedu Okoro</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Phone Number</p>
                <div class="flex justify-between items-center bg-gray-50 p-2 rounded-lg border border-gray-100">
                    <p class="font-medium text-gray-900 text-lg">0801 234 5678</p>
                    <a href="tel:08012345678" class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center hover:bg-green-200 transition">
                        <i class="fas fa-phone"></i>
                    </a>
                </div>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Delivery Address</p>
                <div class="bg-gray-50 p-3 rounded-lg border border-gray-100 text-gray-800">
                    <p class="font-medium">14 Awolowo Road</p>
                    <p>Flat 3, Adebayo Compound</p>
                    <p class="mt-1 font-semibold text-blue-700">Ikeja, Lagos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm mb-6 overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h3 class="font-bold text-gray-800"><i class="fas fa-shopping-bag mr-2 text-gray-500"></i>Items</h3>
        </div>
        <div class="p-4">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center text-xs font-bold text-gray-600 mr-3">1x</div>
                    <p class="font-medium text-gray-900">AirForce 1 - Size 42</p>
                </div>
                <p class="font-medium text-gray-900">₦45,000</p>
            </div>

            <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <p>Subtotal</p>
                    <p>₦45,000</p>
                </div>
                <div class="flex justify-between text-gray-600">
                    <p>Delivery (Lagos - Ikeja)</p>
                    <p>₦2,500</p>
                </div>
                <div class="flex justify-between font-bold text-gray-900 text-lg border-t border-gray-100 pt-2 mt-2">
                    <p>Total Paid</p>
                    <p>₦47,500</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="space-y-3" x-show="status === 'pending'">
        <button
            @click="
                loading = true;
                setTimeout(() => { loading = false; status = 'shipped'; }, 1000);
            "
            class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-xl text-lg px-5 py-4 text-center shadow-md transition flex justify-center items-center"
            :disabled="loading"
        >
            <span x-show="!loading"><i class="fas fa-truck mr-2"></i> Mark as Shipped</span>
            <span x-show="loading" style="display: none;">
                <i class="fas fa-circle-notch fa-spin mr-2"></i> Updating...
            </span>
        </button>
    </div>

    <div class="space-y-3" x-show="status === 'shipped'" style="display: none;">
        <button class="w-full text-gray-700 bg-gray-100 hover:bg-gray-200 border border-gray-300 font-medium rounded-xl text-base px-5 py-3 text-center transition">
            Print Shipping Label
        </button>
    </div>

</div>
@endsection
