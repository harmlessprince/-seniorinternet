@extends('layouts.shopsynch')

@section('title', '| Secure Checkout')

@section('content')
<div class="bg-gray-50 min-h-screen pb-32">
    <!-- Top Section (What they are buying) -->
    <div class="bg-white px-6 py-8 shadow-sm rounded-b-3xl">
        <div class="flex items-center justify-center mb-6">
            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-700 mr-3">JD</div>
            <div>
                <p class="text-sm text-gray-500">You are buying from</p>
                <h2 class="font-bold text-lg text-gray-900">John's Store</h2>
            </div>
        </div>

        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center mr-4 text-2xl">👟</div>
                <div>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-lg text-gray-900">₦45,000</p>
        </div>
    </div>

    <div class="px-6 py-6 space-y-6">
        <!-- Middle Section (Who they are) -->
        <div>
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">1</span>
                Your Details
            </h3>
            <div class="space-y-4">
                <input type="text" placeholder="Full Name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border">
                <input type="tel" placeholder="Phone Number (for delivery)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border">
                <input type="email" placeholder="Email Address (Optional)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border">
            </div>
        </div>

        <!-- Bottom Section (Where it's going) -->
        <div>
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">2</span>
                Delivery Address
            </h3>
            <div class="space-y-4">
                <div class="flex space-x-4">
                    <select class="w-1/2 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border text-gray-700">
                        <option>State</option>
                        <option selected>Lagos</option>
                        <option>Abuja</option>
                    </select>
                    <select class="w-1/2 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border text-gray-700" onchange="updateDeliveryFee(this)">
                        <option>LGA / Area</option>
                        <option value="2500">Ikeja (Mainland)</option>
                        <option value="4000" selected>Lekki (Island)</option>
                    </select>
                </div>
                <textarea placeholder="Detailed Street Address" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-white border"></textarea>
            </div>
        </div>
    </div>

    <!-- Summary & Payment (Sticky Bottom) -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-6 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] rounded-t-3xl">
        <div class="flex justify-between items-center mb-2 text-sm text-gray-600">
            <span>Subtotal</span>
            <span>₦45,000</span>
        </div>
        <div class="flex justify-between items-center mb-4 text-sm text-gray-600">
            <span>Delivery Fee</span>
            <span id="delivery-fee">₦4,000</span>
        </div>
        <div class="flex justify-between items-center mb-6">
            <span class="font-bold text-gray-900">Total to Pay</span>
            <span class="font-bold text-2xl text-gray-900" id="total-price">₦49,000</span>
        </div>

        <button onclick="window.location.href='/p/success'" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95 flex justify-center items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>

        <div class="flex items-center justify-center mt-4 text-xs text-gray-400">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            Secured by Paystack • ShopSynch
        </div>
    </div>
</div>

<script>
    function updateDeliveryFee(select) {
        const fee = select.value ? parseInt(select.value) : 0;
        const subtotal = 45000;
        document.getElementById('delivery-fee').textContent = '₦' + fee.toLocaleString();
        document.getElementById('total-price').textContent = '₦' + (subtotal + fee).toLocaleString();
    }
</script>
@endsection