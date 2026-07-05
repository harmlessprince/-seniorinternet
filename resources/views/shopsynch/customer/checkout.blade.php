@extends('shopsynch.layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<!-- Checkout wrapper -->
<div class="bg-gray-50 min-h-screen" x-data="checkoutFlow()">
    <!-- Top Bar with Trust Markers -->
    <div class="bg-white border-b border-gray-200 p-4 sticky top-0 z-10 flex justify-center items-center shadow-sm">
        <i class="fas fa-lock text-green-600 mr-2"></i>
        <span class="text-sm font-semibold text-gray-800">Secure Checkout</span>
    </div>

    <!-- Step 1: Info & Logistics -->
    <div x-show="step === 1" x-transition.opacity class="p-6">
        <!-- Merchant Info & Product Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 text-center">
            <div class="w-16 h-16 bg-gray-200 rounded-full mx-auto mb-3 flex items-center justify-center font-bold text-gray-500 text-xl">
                CV
            </div>
            <h2 class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Chukwuemeka's Store</h2>
            <div class="mt-4 pt-4 border-t border-gray-100 text-left flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦45,000</p>
                </div>
            </div>
        </div>

        <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider ml-1">Your Details</h3>
        <!-- Customer Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" x-model="customer.phone" placeholder="080..." class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>
        </div>

        <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider ml-1">Delivery Info</h3>
        <!-- Logistics Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-8 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <select x-model="delivery.state" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900 bg-white">
                    <option value="" disabled>Select State</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Abuja">Abuja</option>
                    <option value="Rivers">Rivers</option>
                </select>
            </div>
            <div x-show="delivery.state === 'Lagos'">
                <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                <select x-model="delivery.lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900 bg-white">
                    <option value="" disabled>Select Area</option>
                    <option value="ikeja">Ikeja / Mainland</option>
                    <option value="lekki">Lekki / Island</option>
                    <option value="other">Other Lagos</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                <textarea x-model="delivery.address" rows="2" placeholder="123 Example Street..." class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900"></textarea>
            </div>
        </div>

        <button @click="goToSummary" :disabled="!isStep1Valid" :class="{'opacity-50 cursor-not-allowed': !isStep1Valid}" class="w-full bg-black text-white font-bold rounded-xl p-4 shadow-lg transition transform active:scale-95 text-lg">
            Continue to Payment
        </button>

        <div class="mt-6 text-center text-xs text-gray-500 flex justify-center items-center">
            <i class="fas fa-shield-alt mr-1"></i> Secured by ShopSynch
        </div>
    </div>

    <!-- Step 2: Summary & Payment -->
    <div x-show="step === 2" x-transition.opacity style="display: none;" class="p-6">
        <div class="flex items-center mb-6">
            <button @click="step = 1" class="text-gray-500 hover:text-gray-800 mr-3">
                <i class="fas fa-arrow-left text-xl"></i>
            </button>
            <h2 class="text-xl font-bold text-gray-900">Order Summary</h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-8">
            <div class="flex justify-between mb-3">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium text-gray-900">₦45,000</span>
            </div>
            <div class="flex justify-between mb-4">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium text-gray-900" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Calculated at checkout'"></span>
            </div>
            <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                <span class="font-bold text-gray-900 text-lg">Total</span>
                <span class="font-bold text-gray-900 text-2xl" x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <div class="bg-blue-50 rounded-lg p-4 mb-8 flex items-start border border-blue-100">
            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
            <p class="text-sm text-blue-800">You will be redirected to our secure payment partner to complete your transaction.</p>
        </div>

        <button @click="processPayment" class="w-full bg-green-600 text-white font-bold rounded-xl p-4 shadow-lg transition transform active:scale-95 text-lg flex justify-center items-center">
            <span x-show="!paying">Pay Now • <span x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span></span>
            <i x-show="paying" class="fas fa-spinner fa-spin text-xl"></i>
        </button>

        <div class="mt-6 flex justify-center space-x-4 opacity-70">
            <i class="fab fa-cc-visa text-3xl text-gray-800"></i>
            <i class="fab fa-cc-mastercard text-3xl text-gray-800"></i>
        </div>
    </div>

    <!-- Step 3: Success -->
    <div x-show="step === 3" x-transition.opacity style="display: none;" class="p-6 flex flex-col items-center justify-center min-h-[80vh] text-center">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 shadow-sm">
            <i class="fas fa-check text-green-500 text-4xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-600 mb-8 max-w-xs mx-auto">Chukwuemeka's Store has received your order and delivery details.</p>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 w-full p-4 mb-8 text-left">
            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Receipt</p>
            <p class="text-sm font-medium text-gray-900 mb-1">Order #SS-84729</p>
            <p class="text-sm text-gray-500">A confirmation has been sent to your WhatsApp.</p>
        </div>

        <button @click="returnToChat" class="w-full bg-[#25D366] text-white font-bold rounded-xl p-4 shadow-lg transition transform active:scale-95 text-lg flex items-center justify-center">
            <i class="fab fa-whatsapp mr-2 text-xl"></i> Return to Chat
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            step: 1,
            customer: {
                name: '',
                phone: '',
                email: ''
            },
            delivery: {
                state: '',
                lga: '',
                address: ''
            },
            deliveryFee: 0,
            paying: false,

            get isStep1Valid() {
                return this.customer.name.length > 2 &&
                       this.customer.phone.length >= 10 &&
                       this.delivery.state !== '' &&
                       this.delivery.address.length > 5;
            },

            calculateDelivery() {
                if (this.delivery.state === 'Lagos') {
                    if (this.delivery.lga === 'ikeja') this.deliveryFee = 2500;
                    else if (this.delivery.lga === 'lekki') this.deliveryFee = 4000;
                    else this.deliveryFee = 3000;
                } else {
                    this.deliveryFee = 6000;
                }
            },

            goToSummary() {
                if (this.isStep1Valid) {
                    this.calculateDelivery();
                    this.step = 2;
                }
            },

            processPayment() {
                this.paying = true;
                // Mock payment processing
                setTimeout(() => {
                    this.paying = false;
                    this.step = 3;
                }, 1500);
            },

            returnToChat() {
                // Mock deep link
                alert("Redirecting to WhatsApp...");
            }
        }))
    });
</script>
@endsection