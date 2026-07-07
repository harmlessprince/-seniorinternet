@extends('shopsynch.layouts.app')

@section('main-classes', 'p-0')

@section('content')
<div x-data="{
        step: 1,
        name: '',
        phone: '',
        email: '',
        state: '',
        lga: '',
        address: '',
        subtotal: 25000,
        deliveryFee: 0,
        loading: false,

        get total() {
            return this.subtotal + this.deliveryFee;
        },

        calculateDelivery() {
            // Simple mockup logic
            if(this.lga === 'island') {
                this.deliveryFee = 3000;
            } else if(this.lga === 'mainland') {
                this.deliveryFee = 2500;
            } else {
                this.deliveryFee = 0;
            }
        },

        goToPayment() {
            this.step = 2;
            window.scrollTo(0, 0);
        },

        processPayment() {
            this.loading = true;
            setTimeout(() => {
                window.location.href = '{{ route('shopsynch.customer.success') }}';
            }, 1500);
        }
    }" class="bg-gray-50 min-h-screen">

    <!-- Top Merchant Header -->
    <div class="bg-gray-900 text-white p-6 pt-10 pb-8 text-center rounded-b-[2rem] shadow-md relative z-10">
        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm text-gray-900 text-xl font-bold">
            SK
        </div>
        <h1 class="text-xl font-bold mb-1">SneakerKings NG</h1>
        <p class="text-gray-400 text-xs font-medium"><i class="fa-solid fa-check-circle text-primary"></i> Verified Merchant</p>
    </div>

    <!-- Product Summary Card (Always visible) -->
    <div class="px-4 -mt-6 relative z-20 mb-6">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5 flex items-center space-x-4">
            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                <i class="fa-solid fa-shoe-prints text-2xl"></i>
            </div>
            <div class="flex-grow">
                <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                <p class="font-bold text-primary text-lg mt-1">₦25,000</p>
            </div>
        </div>
    </div>

    <!-- STEP 1: Information Capture -->
    <div x-show="step === 1" x-transition.opacity class="px-4 space-y-6 pb-24">

        <!-- Personal Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Your Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="name" placeholder="Jane Doe" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                <input type="tel" x-model="phone" placeholder="080..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="font-normal text-gray-400">(Optional)</span></label>
                <input type="email" x-model="email" placeholder="jane@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50">
            </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Delivery Address</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <select x-model="state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50">
                    <option value="" disabled selected>Select State</option>
                    <option value="lagos">Lagos</option>
                    <option value="abuja">Abuja</option>
                </select>
            </div>

            <div x-show="state === 'lagos'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Area / Zone</label>
                <select x-model="lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50">
                    <option value="" disabled selected>Select Area</option>
                    <option value="island">Lagos Island (₦3,000)</option>
                    <option value="mainland">Lagos Mainland (₦2,500)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                <textarea x-model="address" rows="2" placeholder="House number and street name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-base border bg-gray-50"></textarea>
            </div>
        </div>

        <!-- Fixed Bottom Button -->
        <div class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-30 max-w-md mx-auto">
            <button @click="goToPayment" :disabled="!name || !phone || !address || !lga" :class="{'opacity-50 cursor-not-allowed': !name || !phone || !address || !lga}" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-200 text-lg">
                Continue to Payment
            </button>
        </div>
    </div>

    <!-- STEP 2: Summary & Payment -->
    <div x-show="step === 2" style="display: none;" x-transition.opacity class="px-4 space-y-6 pb-24">

        <button @click="step = 1" class="text-sm font-bold text-gray-500 mb-2 flex items-center hover:text-gray-800">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to details
        </button>

        <!-- Payment Breakdown -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Payment Summary</h3>

            <div class="space-y-3 text-base">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium" x-text="'₦' + subtotal.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span class="font-medium" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="flex justify-between font-bold text-xl text-gray-900 pt-4 border-t border-gray-100 mt-2">
                    <span>Total to Pay</span>
                    <span class="text-primary" x-text="'₦' + total.toLocaleString()"></span>
                </div>
            </div>
        </div>

        <!-- Trust Markers -->
        <div class="flex flex-col items-center justify-center space-y-3 mt-8">
            <div class="flex items-center space-x-2 text-gray-500 text-sm font-medium">
                <i class="fa-solid fa-lock"></i>
                <span>Secured by ShopSynch & Paystack</span>
            </div>
            <div class="flex space-x-2 opacity-50">
                <!-- Mock Payment Logos -->
                <div class="w-10 h-6 bg-gray-300 rounded"></div>
                <div class="w-10 h-6 bg-gray-300 rounded"></div>
                <div class="w-10 h-6 bg-gray-300 rounded"></div>
            </div>
        </div>

        <!-- Fixed Bottom Button -->
        <div class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-30 max-w-md mx-auto">
            <button @click="processPayment" :disabled="loading" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-200 text-lg flex items-center justify-center">
                <span x-show="!loading">Pay <span x-text="'₦' + total.toLocaleString()"></span></span>
                <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Processing securely...</span>
            </button>
        </div>
    </div>

</div>
@endsection
