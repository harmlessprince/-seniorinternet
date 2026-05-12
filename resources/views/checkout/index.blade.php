@extends('layouts.app')

@section('content')
<!-- Merchant Branding Header -->
<div class="bg-gray-900 text-white p-4 flex items-center justify-center sticky top-0 z-10 shadow-md">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center font-bold">K</div>
        <span class="font-medium tracking-wide">Kicks by Ken</span>
    </div>
</div>

<div class="p-4 space-y-6 pb-24">
    <!-- Product Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 flex items-start space-x-4">
            <!-- Mock Product Image -->
            <div class="w-20 h-20 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1">
                <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                <p class="font-bold text-blue-600 mt-2">₦35,000</p>
            </div>
        </div>
    </div>

    <!-- Checkout Form -->
    <form class="space-y-6" onsubmit="event.preventDefault(); window.location.href='/p/{{ $id }}/success';">

        <!-- Contact Info -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-2">Your Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" required placeholder="e.g. Chukwudi Obi" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" required placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50">
                <p class="text-xs text-gray-500 mt-1">For delivery updates</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" placeholder="e.g. you@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50">
            </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-bold text-gray-900 border-b border-gray-100 pb-2">Delivery Address</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50" required>
                    <option value="">Select State</option>
                    <option value="lagos" selected>Lagos</option>
                    <option value="abuja">Abuja</option>
                    <option value="rivers">Rivers</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">City / LGA</label>
                <select id="lgaSelect" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50" required onchange="calculateDelivery()">
                    <option value="">Select Area</option>
                    <option value="island">Lekki / V.I / Ikoyi</option>
                    <option value="mainland">Ikeja / Surulere / Yaba</option>
                    <option value="outskirts">Ikorodu / Epe / Badagry</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea rows="2" required placeholder="House number, street name" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-gray-50"></textarea>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium text-gray-900">₦35,000</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium text-gray-900" id="deliveryFeeText">Select area</span>
            </div>
            <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-bold text-xl text-blue-600" id="totalText">₦35,000</span>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="flex items-center justify-center space-x-2 text-xs text-gray-500 py-2">
            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            <span>Payments secured by Paystack</span>
        </div>

        <!-- Fixed Bottom Pay Button -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 max-w-md mx-auto z-20">
            <button type="submit" id="payBtn" disabled class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-gray-400 cursor-not-allowed transition-colors">
                Pay ₦35,000
            </button>
        </div>
    </form>
</div>

<script>
    const basePrice = 35000;

    function calculateDelivery() {
        const select = document.getElementById('lgaSelect');
        const deliveryText = document.getElementById('deliveryFeeText');
        const totalText = document.getElementById('totalText');
        const payBtn = document.getElementById('payBtn');

        let fee = 0;

        if (select.value === 'island') {
            fee = 4000;
        } else if (select.value === 'mainland') {
            fee = 2500;
        } else if (select.value === 'outskirts') {
            fee = 5000;
        }

        if (fee > 0) {
            deliveryText.innerText = '₦' + fee.toLocaleString();
            totalText.innerText = '₦' + (basePrice + fee).toLocaleString();
            payBtn.innerText = 'Pay ₦' + (basePrice + fee).toLocaleString();

            // Enable button
            payBtn.disabled = false;
            payBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
            payBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
        } else {
            deliveryText.innerText = 'Select area';
            totalText.innerText = '₦' + basePrice.toLocaleString();
            payBtn.innerText = 'Pay ₦' + basePrice.toLocaleString();

            // Disable button
            payBtn.disabled = true;
            payBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
            payBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        }
    }
</script>
@endsection
