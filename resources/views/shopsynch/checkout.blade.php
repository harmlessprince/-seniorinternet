@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div x-data="checkoutFlow()" class="flex-grow flex flex-col bg-gray-50 h-full">

    <!-- Step 1 & 2: Info & Summary (Scrollable) -->
    <div x-show="step === 1" class="flex-grow flex flex-col overflow-y-auto pb-32 hide-scrollbar" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <!-- Header (Merchant Info) -->
        <div class="bg-gray-900 text-white px-6 pt-12 pb-6 text-center shadow-md relative">
            <div class="absolute top-4 left-0 w-full flex justify-center">
                <span class="bg-black/30 backdrop-blur-sm text-xs px-3 py-1 rounded-full flex items-center space-x-1 border border-white/10">
                    <i class="fa-solid fa-lock text-gray-300"></i>
                    <span class="text-gray-300">Secured by ShopSynch</span>
                </span>
            </div>
            <div class="w-16 h-16 bg-white text-gray-900 rounded-full flex items-center justify-center mx-auto mb-3 mt-4 text-2xl font-bold shadow-lg">
                J
            </div>
            <h1 class="text-lg font-bold">Jules Kicks & Wear</h1>
            <p class="text-sm text-gray-400">Trusted Merchant</p>
        </div>

        <!-- Product Summary -->
        <div class="p-6 pb-2">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 flex-shrink-0">
                    <i class="fa-solid fa-image text-3xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="font-bold text-gray-800 text-lg leading-tight">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500 text-sm mt-1">Qty: 1</p>
                    <p class="font-bold text-gray-900 text-lg mt-1">₦35,000</p>
                </div>
            </div>
        </div>

        <!-- Form: Personal Info -->
        <div class="px-6 py-4 space-y-4">
            <h3 class="text-xs uppercase font-bold text-gray-400 tracking-wider">Your Details</h3>

            <div>
                <input type="text" x-model="customerName" placeholder="Full Name" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg shadow-sm">
            </div>
            <div>
                <input type="tel" x-model="customerPhone" placeholder="Phone Number (for delivery)" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg shadow-sm">
            </div>
            <div>
                <input type="email" placeholder="Email Address (Optional)" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg shadow-sm">
            </div>
        </div>

        <!-- Form: Delivery Info -->
        <div class="px-6 py-4 space-y-4">
            <h3 class="text-xs uppercase font-bold text-gray-400 tracking-wider">Where should we send this?</h3>

            <div class="grid grid-cols-2 gap-4">
                <select x-model="selectedState" @change="updateLGAs" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 outline-none shadow-sm text-gray-800 text-base">
                    <option value="" disabled>State</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Abuja">Abuja</option>
                </select>

                <select x-model="selectedLGA" @change="calculateDelivery" :disabled="!selectedState" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 outline-none shadow-sm text-gray-800 text-base disabled:bg-gray-100 disabled:text-gray-400">
                    <option value="" disabled>LGA</option>
                    <template x-for="lga in availableLGAs" :key="lga">
                        <option :value="lga" x-text="lga"></option>
                    </template>
                </select>
            </div>
            <div>
                <textarea rows="2" placeholder="Full Street Address" class="w-full p-4 border border-gray-300 rounded-xl bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-lg shadow-sm resize-none"></textarea>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Payment Bar (Step 1) -->
    <div x-show="step === 1" class="absolute bottom-0 w-full bg-white rounded-t-3xl shadow-[0_-10px_40px_rgba(0,0,0,0.1)] p-6 z-20">

        <!-- Breakdown -->
        <div class="flex justify-between items-center text-sm text-gray-500 mb-1">
            <span>Subtotal</span>
            <span class="font-medium text-gray-800">₦35,000</span>
        </div>
        <div class="flex justify-between items-center text-sm text-gray-500 mb-3 pb-3 border-b border-gray-100">
            <span>Delivery</span>
            <span class="font-medium text-gray-800" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Select LGA'"></span>
        </div>
        <div class="flex justify-between items-center mb-6">
            <span class="font-bold text-gray-800 text-lg">Total</span>
            <span class="font-black text-blue-600 text-2xl" x-text="'₦' + (35000 + deliveryFee).toLocaleString()"></span>
        </div>

        <button
            @click="processPayment"
            :disabled="!isFormValid || isProcessing"
            :class="{'opacity-50 cursor-not-allowed': !isFormValid || isProcessing, 'hover:bg-gray-800': isFormValid && !isProcessing}"
            class="w-full bg-gray-900 text-white font-bold text-lg py-4 rounded-xl shadow-xl transition duration-200 flex justify-center items-center h-16">

            <template x-if="!isProcessing">
                <div class="flex items-center space-x-2">
                    <span>Pay Now</span>
                    <i class="fa-solid fa-lock text-sm text-gray-400"></i>
                </div>
            </template>
            <template x-if="isProcessing">
                <span><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Processing Securely...</span>
            </template>
        </button>

        <div class="text-center mt-3 flex justify-center items-center space-x-2 text-xs text-gray-400">
            <span>Powered by</span>
            <span class="font-bold text-gray-600">Paystack</span>
        </div>
    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 2" style="display: none;" class="flex-grow flex flex-col justify-center items-center p-8 text-center" x-transition:enter="transition ease-out duration-500 delay-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">

        <div class="relative mb-8">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center relative z-10">
                <i class="fa-solid fa-check text-5xl text-green-500"></i>
            </div>
            <!-- Pulse ring -->
            <div class="absolute top-0 left-0 w-24 h-24 bg-green-200 rounded-full animate-ping z-0 opacity-50"></div>
        </div>

        <h2 class="text-3xl font-black text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 text-lg leading-relaxed mb-8">
            Jules Kicks & Wear has received your order and delivery details.
        </p>

        <div class="bg-gray-100 rounded-2xl p-6 w-full text-left mb-8 shadow-inner border border-gray-200">
            <p class="text-xs text-gray-400 uppercase tracking-wider font-bold mb-1">Receipt Number</p>
            <p class="font-mono text-gray-800 font-bold mb-4">#8839-PAY</p>

            <p class="text-xs text-gray-400 uppercase tracking-wider font-bold mb-1">Amount Paid</p>
            <p class="font-bold text-gray-800 text-xl" x-text="'₦' + (35000 + deliveryFee).toLocaleString()"></p>
        </div>

        <a href="#" class="w-full bg-green-500 text-white font-bold text-lg py-4 rounded-xl shadow-lg flex items-center justify-center space-x-2 hover:bg-green-600 transition">
            <i class="fa-brands fa-whatsapp text-2xl"></i>
            <span>Return to Chat</span>
        </a>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            step: 1, // 1: Checkout, 2: Success

            customerName: '',
            customerPhone: '',
            selectedState: '',
            selectedLGA: '',

            availableLGAs: [],
            deliveryFee: 0,
            isProcessing: false,

            // Mock Data
            stateData: {
                'Lagos': {
                    'Mainland (Yaba, Ikeja)': 2500,
                    'Island (Lekki, VI)': 4000
                },
                'Abuja': {
                    'City Center': 3000,
                    'Gwarinpa': 3500
                }
            },

            get isFormValid() {
                return this.customerName.length > 2 &&
                       this.customerPhone.length > 8 &&
                       this.selectedState &&
                       this.selectedLGA;
            },

            updateLGAs() {
                this.selectedLGA = '';
                this.deliveryFee = 0;
                if (this.selectedState && this.stateData[this.selectedState]) {
                    this.availableLGAs = Object.keys(this.stateData[this.selectedState]);
                } else {
                    this.availableLGAs = [];
                }
            },

            calculateDelivery() {
                if (this.selectedState && this.selectedLGA) {
                    this.deliveryFee = this.stateData[this.selectedState][this.selectedLGA];
                }
            },

            processPayment() {
                this.isProcessing = true;
                // Simulate Paystack modal delay
                setTimeout(() => {
                    this.isProcessing = false;
                    this.step = 2; // Move to success
                    window.scrollTo(0,0);
                }, 2000);
            }
        }))
    })
</script>
@endsection