@extends('layouts.customer')

@section('content')
<!-- Header: Merchant Info -->
<div class="bg-white px-4 py-4 flex items-center justify-center border-b border-gray-100 shadow-sm sticky top-0 z-20">
    <div class="h-8 w-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-xs mr-2">
        AK
    </div>
    <h1 class="text-sm font-bold text-gray-800">Adebayo Kicks</h1>
</div>

<!-- Product Info -->
<div class="bg-white p-6 border-b border-gray-100">
    <div class="flex items-start">
        <div class="h-20 w-20 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 overflow-hidden flex-shrink-0">
            <i class="fas fa-shoe-prints text-gray-300 text-3xl"></i>
            <!-- <img src="shoe.jpg" class="object-cover w-full h-full" /> -->
        </div>
        <div class="ml-4 flex-1">
            <h2 class="text-lg font-bold text-gray-900 leading-tight mb-1">AirForce 1 - Size 42</h2>
            <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
            <p class="text-xl font-extrabold text-gray-900">₦25,000</p>
        </div>
    </div>
</div>

<form action="/p/xyz123/success" method="GET">
<!-- Customer Details -->
<div class="p-6 space-y-6">
    <h3 class="font-bold text-gray-800 text-lg border-b border-gray-200 pb-2">Your Details</h3>

    <div class="space-y-4">
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
            <input type="text" placeholder="e.g. Chidi Okafor" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number</label>
            <input type="tel" placeholder="0801 234 5678" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base">
            <p class="text-xs text-gray-500 mt-1">Needed for delivery updates</p>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional)</span></label>
            <input type="email" placeholder="chidi@example.com" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base">
        </div>
    </div>

    <h3 class="font-bold text-gray-800 text-lg border-b border-gray-200 pb-2 mt-8">Delivery Address</h3>

    <div class="space-y-4">
        <div class="flex space-x-3">
            <div class="flex-1">
                <label class="block text-sm font-bold text-gray-700 mb-1">State</label>
                <div class="relative">
                    <select class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg border appearance-none bg-white">
                        <option>Lagos</option>
                        <option>Abuja</option>
                        <option>Rivers</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <i class="fas fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-bold text-gray-700 mb-1">LGA / Area</label>
                <div class="relative">
                    <select id="lga-select" onchange="updateDeliveryFee()" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 rounded-lg border appearance-none bg-white">
                        <option value="4000">Lekki</option>
                        <option value="2500">Ikeja</option>
                        <option value="2500">Surulere</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                        <i class="fas fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Street Address</label>
            <textarea rows="2" placeholder="15 Admiralty Way, Phase 1" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base"></textarea>
        </div>
    </div>
</div>

<!-- Order Summary & Payment Button (Sticky Bottom) -->
<div class="bg-white border-t border-gray-200 p-6 sticky bottom-0 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <div class="space-y-2 mb-4 text-sm text-gray-600">
        <div class="flex justify-between">
            <span>Subtotal</span>
            <span class="font-bold">₦25,000</span>
        </div>
        <div class="flex justify-between">
            <span>Delivery Fee</span>
            <span class="font-bold" id="delivery-fee-display">₦4,000</span>
        </div>
        <div class="flex justify-between pt-2 border-t border-gray-100 text-gray-900 text-lg">
            <span class="font-bold">Total to Pay</span>
            <span class="font-extrabold text-blue-600" id="total-fee-display">₦29,000</span>
        </div>
    </div>

    <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
        Pay Now
    </button>

    <div class="mt-4 flex items-center justify-center space-x-2 text-xs text-gray-500">
        <i class="fas fa-lock"></i>
        <span>Secured by <strong>ShopSynch</strong> & <strong>Paystack</strong></span>
    </div>
</div>
</form>

<script>
    function updateDeliveryFee() {
        const subtotal = 25000;
        const lgaSelect = document.getElementById('lga-select');
        const deliveryFee = parseInt(lgaSelect.value);
        const total = subtotal + deliveryFee;

        document.getElementById('delivery-fee-display').innerText = '₦' + deliveryFee.toLocaleString();
        document.getElementById('total-fee-display').innerText = '₦' + total.toLocaleString();
    }
</script>
@endsection