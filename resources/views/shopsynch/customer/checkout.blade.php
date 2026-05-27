@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50" x-data="{
    step: 'checkout', // checkout, success
    fullName: '',
    phone: '',
    state: '',
    lga: '',
    address: '',

    itemPrice: 45000,

    zones: {
        'Lagos Mainland': 2500,
        'Lagos Island': 4000,
        'Outside Lagos': 6000
    },

    get deliveryFee() {
        if (!this.lga) return 0;
        return this.zones[this.lga] || 0;
    },

    get total() {
        return this.itemPrice + this.deliveryFee;
    },

    payNow() {
        if(this.fullName && this.phone && this.lga && this.address) {
            // Simulate Payment Processing
            setTimeout(() => {
                this.step = 'success';
            }, 800);
        }
    }
}">

    <!-- Header (Merchant Info) -->
    <div x-show="step === 'checkout'" class="bg-white px-6 py-4 border-b border-gray-200 flex items-center justify-center shadow-sm z-10 sticky top-0" x-transition>
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <span class="font-bold text-gray-900">Adebayo Kicks</span>
        </div>
    </div>

    <!-- View: Checkout Form -->
    <div x-show="step === 'checkout'" class="flex-1 overflow-y-auto pb-32" x-transition>

        <!-- Order Summary (Top) -->
        <div class="bg-white p-6 mb-2">
            <div class="flex space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex-shrink-0 flex items-center justify-center border border-gray-200">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500 text-sm mb-1">Qty: 1</p>
                    <p class="font-bold text-blue-600 text-lg">₦45,000</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="bg-white p-6 mb-2">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Your Details</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="phone" placeholder="08012345678" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                </div>
            </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white p-6 mb-6">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Delivery Address</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="state" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Region / Zone</label>
                    <select x-model="lga" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                        <option value="">Select Region</option>
                        <option value="Lagos Mainland">Lagos Mainland</option>
                        <option value="Lagos Island">Lagos Island</option>
                        <option value="Outside Lagos">Outside Lagos</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="House number and street name" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg"></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- Fixed Payment Bar (Bottom) -->
    <div x-show="step === 'checkout'" class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 pb-6 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20" x-transition>
        <div class="flex justify-between text-sm mb-1 text-gray-600">
            <span>Subtotal</span>
            <span class="font-medium" x-text="'₦' + itemPrice.toLocaleString()"></span>
        </div>
        <div class="flex justify-between text-sm mb-3 text-gray-600">
            <span>Delivery</span>
            <span class="font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
        </div>
        <div class="flex justify-between items-end mb-4">
            <span class="font-bold text-gray-900">Total</span>
            <span class="font-bold text-2xl text-blue-600" x-text="'₦' + total.toLocaleString()"></span>
        </div>

        <button @click="payNow()" :disabled="!fullName || !phone || !lga || !address" :class="(fullName && phone && lga && address) ? 'bg-blue-600 hover:bg-blue-700 shadow-lg' : 'bg-gray-300 cursor-not-allowed'" class="w-full text-white font-bold py-4 rounded-xl transition-all text-lg flex justify-center items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>
        <div class="text-center mt-3">
            <span class="text-xs text-gray-400 font-medium flex justify-center items-center">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Secured by ShopSynch & Paystack
            </span>
        </div>
    </div>

    <!-- View: Success Screen -->
    <div x-show="step === 'success'" class="flex-1 flex flex-col items-center justify-center p-6 bg-white" style="display: none;" x-transition.opacity>
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-center text-gray-500 mb-8 px-4">Adebayo Kicks has received your order and delivery details. You will get a receipt on WhatsApp shortly.</p>

        <button onclick="window.location.reload()" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg flex justify-center items-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Return to Chat
        </button>
    </div>
</div>
@endsection
