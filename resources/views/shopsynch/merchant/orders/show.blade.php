@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center justify-between w-full">
        <div class="flex items-center space-x-3">
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-gray-500 hover:text-gray-800">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Order #8923</h1>
        </div>
        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full uppercase tracking-wider">Pending</span>
    </div>
@endsection

@section('content')
<div x-data="{
        shipped: false,
        loading: false,
        markShipped() {
            this.loading = true;
            setTimeout(() => {
                this.loading = false;
                this.shipped = true;
            }, 800);
        }
    }" class="space-y-6">

    <!-- Order Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
        <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Items</h2>

        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                    <i class="fa-solid fa-shoe-prints"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-gray-900">₦22,500</p>
        </div>

        <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
            <div class="flex justify-between text-gray-500">
                <span>Subtotal</span>
                <span>₦22,500</span>
            </div>
            <div class="flex justify-between text-gray-500">
                <span>Delivery (Lagos Island)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between font-bold text-lg text-gray-900 pt-2 border-t border-gray-50">
                <span>Total Paid</span>
                <span class="text-primary">₦25,000</span>
            </div>
        </div>
    </div>

    <!-- Customer Details (Crucial Section) -->
    <div class="bg-emerald-50 p-5 rounded-xl border border-emerald-100 shadow-sm relative overflow-hidden">
        <div class="absolute top-0 right-0 p-3 opacity-10 text-primary text-6xl transform rotate-12 -mt-4 -mr-4">
            <i class="fa-solid fa-address-card"></i>
        </div>

        <h2 class="text-sm font-bold text-emerald-800 uppercase tracking-wider mb-4 relative z-10">Delivery Details</h2>

        <div class="space-y-4 relative z-10">
            <div>
                <p class="text-xs text-emerald-600 font-semibold mb-1">Customer Name</p>
                <p class="font-bold text-gray-900 text-lg">Chuka Obi</p>
            </div>

            <div>
                <p class="text-xs text-emerald-600 font-semibold mb-1">Phone Number</p>
                <div class="flex items-center space-x-2">
                    <p class="font-bold text-gray-900 text-lg">0801 234 5678</p>
                    <a href="tel:08012345678" class="w-8 h-8 bg-emerald-200 rounded-full flex items-center justify-center text-emerald-800 hover:bg-emerald-300 transition">
                        <i class="fa-solid fa-phone text-sm"></i>
                    </a>
                    <a href="https://wa.me/2348012345678" target="_blank" class="w-8 h-8 bg-[#25D366] rounded-full flex items-center justify-center text-white hover:opacity-90 transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs text-emerald-600 font-semibold mb-1">Full Address</p>
                <p class="font-bold text-gray-900 leading-snug">
                    14b Admiralty Way<br>
                    Lekki Phase 1<br>
                    Lagos State
                </p>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div x-show="!shipped" class="pt-4">
        <button @click="markShipped" :disabled="loading" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg flex items-center justify-center">
            <span x-show="!loading"><i class="fa-solid fa-truck-fast mr-2"></i> Mark as Shipped</span>
            <span x-show="loading"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>
        <p class="text-center text-xs text-gray-500 mt-3">This will notify the customer that their order is on the way.</p>
    </div>

    <!-- Shipped State -->
    <div x-show="shipped" style="display: none;" class="pt-4">
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl text-center">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-2 text-xl">
                <i class="fa-solid fa-check-double"></i>
            </div>
            <h3 class="font-bold text-blue-900">Order Shipped!</h3>
            <p class="text-sm text-blue-700">The customer has been notified.</p>
        </div>
    </div>

</div>
@endsection
