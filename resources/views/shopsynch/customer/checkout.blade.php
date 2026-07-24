@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-32" x-data="{
    step: 1,
    deliveryFee: 0,
    lga: '',
    calculateDelivery() {
        if (this.lga === 'Ikeja') this.deliveryFee = 2500;
        else if (this.lga === 'Lekki') this.deliveryFee = 4000;
        else this.deliveryFee = 0;
    }
}">
    <!-- Header -->
    <div class="px-6 py-6 bg-white border-b border-gray-100 sticky top-0 z-10 text-center shadow-sm">
        <div class="w-12 h-12 bg-black text-white rounded-xl mx-auto flex items-center justify-center font-bold text-xl mb-2">
            OO
        </div>
        <h1 class="text-sm font-semibold text-gray-500">Oluwaseun's Store</h1>
    </div>

    <!-- Scrollable Content -->
    <div class="px-6 py-6 overflow-y-auto flex-grow space-y-8">

        <!-- Product Section -->
        <div>
            <div class="bg-gray-50 rounded-2xl p-4 flex items-start border border-gray-100">
                <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center text-gray-400 mr-4 shrink-0">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                    <div class="text-gray-500 text-sm mt-1">Qty: 1</div>
                    <div class="font-bold text-gray-900 mt-2">₦40,000</div>
                </div>
            </div>
        </div>

        <hr class="border-gray-100">

        <!-- Personal Info -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4">Your Details</h3>
            <div class="space-y-4">
                <div>
                    <input type="text" placeholder="Full Name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
                </div>
                <div>
                    <input type="tel" placeholder="Phone Number (Important for delivery)" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
                </div>
                <div>
                    <input type="email" placeholder="Email Address (Optional)" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
                </div>
            </div>
        </div>

        <hr class="border-gray-100">

        <!-- Delivery Info -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Address</h3>
            <div class="space-y-4">
                <div>
                    <select class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all text-gray-700">
                        <option>Lagos State</option>
                    </select>
                </div>
                <div>
                    <select x-model="lga" @change="calculateDelivery()" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all text-gray-700">
                        <option value="">Select LGA...</option>
                        <option value="Ikeja">Ikeja</option>
                        <option value="Lekki">Lekki</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <textarea placeholder="Detailed Street Address" rows="2" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-gray-50 p-5 rounded-2xl border border-gray-200">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium text-gray-900">₦40,000</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600">Delivery</span>
                <span class="font-medium text-gray-900" x-text="deliveryFee === 0 ? 'Enter LGA' : '₦' + deliveryFee.toLocaleString()"></span>
            </div>
            <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total</span>
                <span class="font-bold text-gray-900 text-xl" x-text="'₦' + (40000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <!-- Trust Markers -->
        <div class="flex items-center justify-center space-x-2 text-xs text-gray-400 font-medium">
            <i class="fas fa-lock"></i>
            <span>Payments secured by</span>
            <span class="text-blue-600 font-bold">Paystack</span>
        </div>

    </div>

    <!-- Sticky Pay Button -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button onclick="window.location.href='{{ route('shopsynch.customer.success') }}'" class="w-full bg-[#0ba4db] text-white font-bold text-lg py-4 rounded-xl shadow-md hover:bg-[#0988b5] transition-all flex justify-center items-center">
            Pay <span x-text="'₦' + (40000 + deliveryFee).toLocaleString()" class="ml-1"></span>
        </button>
    </div>
</div>
@endsection