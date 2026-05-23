@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<!-- Merchant Header -->
<div class="text-center mb-6 pt-4">
    <div class="h-16 w-16 mx-auto rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xl mb-2">
        JS
    </div>
    <h1 class="text-lg font-bold text-gray-900">Jane's Sneakers</h1>
    <span class="trust-marker justify-center mt-1">
        <ion-icon name="lock-closed"></ion-icon> Secured by ShopSynch
    </span>
</div>

<!-- Product Review Card -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
    <div class="bg-gray-50 p-4 border-b border-gray-200 flex items-center">
        <div class="h-16 w-16 rounded bg-white flex items-center justify-center text-gray-400 mr-4 shadow-sm border border-gray-100 flex-shrink-0">
            <ion-icon name="shirt-outline" class="text-3xl"></ion-icon>
        </div>
        <div>
            <h2 class="font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</h2>
            <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
            <p class="font-bold text-lg text-gray-900 mt-1">₦45,000</p>
        </div>
    </div>
</div>

<form action="{{ url('/shopsynch/checkout-success') }}" method="GET" class="space-y-6">

    <!-- Customer Information -->
    <div>
        <h3 class="font-bold text-gray-900 mb-3 flex items-center">
            <span class="bg-blue-600 text-white rounded-full h-6 w-6 flex items-center justify-center text-xs mr-2">1</span>
            Your Details
        </h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                <input type="text" placeholder="e.g. Chinedu Okafor" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-lg py-3 px-3 border bg-gray-50" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" placeholder="08012345678" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-lg py-3 px-3 border bg-gray-50" required>
                <p class="text-xs text-gray-500 mt-1">Needed for delivery updates</p>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Email <span class="text-gray-400 font-normal text-xs">(Optional)</span></label>
                <input type="email" placeholder="you@example.com" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-lg py-3 px-3 border bg-gray-50">
            </div>
        </div>
    </div>

    <!-- Delivery Logistics -->
    <div>
        <h3 class="font-bold text-gray-900 mb-3 flex items-center">
            <span class="bg-blue-600 text-white rounded-full h-6 w-6 flex items-center justify-center text-xs mr-2">2</span>
            Delivery Address
        </h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 space-y-4">
            <div class="flex space-x-3">
                <div class="w-1/2">
                    <label class="block text-sm font-bold text-gray-700 mb-1">State</label>
                    <select class="block w-full py-3 px-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm border bg-gray-50">
                        <option>Lagos</option>
                        <option>Abuja</option>
                        <option>Rivers</option>
                    </select>
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Area (LGA)</label>
                    <select id="lga_select" onchange="calculateDelivery()" class="block w-full py-3 px-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm border bg-gray-50">
                        <option value="">Select...</option>
                        <option value="2500">Lekki / VI</option>
                        <option value="3500">Ikeja / Mainland</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Street Address</label>
                <textarea rows="2" placeholder="14 Admiralty Way, Phase 1" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-lg py-3 px-3 border bg-gray-50" required></textarea>
            </div>
        </div>
    </div>

    <!-- Summary & Payment -->
    <div class="bg-gray-900 text-white rounded-xl shadow-lg p-5 mt-8 border-t-4 border-green-500">
        <h3 class="font-bold mb-4">Order Summary</h3>
        <div class="space-y-2 mb-4 text-sm text-gray-300">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span class="font-bold text-white">₦45,000</span>
            </div>
            <div class="flex justify-between">
                <span>Delivery</span>
                <span id="delivery_fee" class="font-bold text-white">₦0</span>
            </div>
        </div>
        <div class="border-t border-gray-700 pt-3 flex justify-between items-center mb-6">
            <span class="font-bold text-lg">Total to Pay</span>
            <span id="total_fee" class="font-bold text-2xl text-green-400">₦45,000</span>
        </div>

        <button type="submit" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-gray-900 bg-green-400 hover:bg-green-500 transition-colors">
            Pay Now <ion-icon name="lock-closed" class="ml-2"></ion-icon>
        </button>
        <p class="text-center text-xs text-gray-500 mt-3 flex items-center justify-center">
            <ion-icon name="shield-checkmark-outline" class="mr-1"></ion-icon> Payments processed securely by Paystack
        </p>
    </div>
</form>

@endsection

@push('scripts')
<script>
    function calculateDelivery() {
        const lgaSelect = document.getElementById('lga_select');
        const fee = parseInt(lgaSelect.value) || 0;
        const subtotal = 45000;

        document.getElementById('delivery_fee').innerText = '₦' + fee.toLocaleString();
        document.getElementById('total_fee').innerText = '₦' + (subtotal + fee).toLocaleString();
    }
</script>
@endpush