@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkout()" class="flex flex-col h-full bg-gray-50 relative">

    <!-- Top Area: What they are buying -->
    <div class="bg-white p-6 shadow-sm border-b border-gray-100">
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center text-white font-bold text-xl">
                EK
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">You are paying</p>
                <p class="font-bold text-gray-900 text-lg">Emeka Kicks</p>
            </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 flex items-center space-x-4">
            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                <i class="fas fa-shoe-prints text-2xl"></i>
            </div>
            <div class="flex-grow">
                <p class="font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
        </div>
    </div>

    <!-- Main Form Area -->
    <div class="p-6 space-y-6 overflow-y-auto flex-grow pb-32">

        <!-- Who they are -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b pb-2">Your Details</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input x-model="customer.name" type="text" placeholder="First and Last Name"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex space-x-3">
                <div class="w-1/3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
                    <select class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none">
                        <option>+234</option>
                    </select>
                </div>
                <div class="w-2/3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input x-model="customer.phone" type="tel" placeholder="080..."
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                <input x-model="customer.email" type="email" placeholder="For your receipt"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>
        </div>

        <!-- Where it's going -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b pb-2">Delivery Details</h2>

            <div class="flex space-x-3">
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="delivery.state" class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none">
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA/Area</label>
                    <select x-model="delivery.lga" @change="calculateDelivery" class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none">
                        <option value="" disabled>Select Area</option>
                        <option value="mainland">Mainland</option>
                        <option value="island">Island</option>
                        <option value="outside">Outside Lagos</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea x-model="delivery.address" rows="2" placeholder="House number and street name"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
            </div>
        </div>

    </div>

    <!-- Fixed Bottom Action Area -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-10">

        <!-- Summary -->
        <div class="flex justify-between text-sm text-gray-600 mb-1">
            <span>Subtotal</span>
            <span class="font-medium">₦25,000</span>
        </div>
        <div class="flex justify-between text-sm text-gray-600 mb-3 border-b border-gray-100 pb-2">
            <span>Delivery Fee</span>
            <span class="font-medium" x-text="'₦' + deliveryFee.toLocaleString()"></span>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="font-bold text-gray-900">Total to Pay</span>
            <span class="text-2xl font-black text-gray-900" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
        </div>

        <button @click="payNow" :disabled="!isFormValid"
            class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center transition-all">
            <span x-show="!isProcessing"><i class="fas fa-lock mr-2"></i> Pay Now</span>
            <i x-show="isProcessing" class="fas fa-spinner fa-spin"></i>
        </button>

        <div class="mt-3 flex justify-center items-center text-xs text-gray-400 space-x-2">
            <i class="fas fa-shield-alt"></i>
            <span>Secured by ShopSynch & Paystack</span>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" x-transition.opacity class="absolute inset-0 bg-white z-20 flex flex-col h-full">
        <div class="flex-grow flex flex-col items-center justify-center p-6 text-center space-y-6">

            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 text-4xl mb-2">
                <i class="fas fa-check"></i>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900">Payment Successful!</h2>
                <p class="text-gray-500 mt-2">Emeka Kicks has received your order and delivery details.</p>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 w-full border border-gray-100 text-left">
                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Amount Paid</p>
                <p class="font-bold text-xl text-gray-900 mb-3" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></p>

                <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">Delivering to</p>
                <p class="font-medium text-gray-900" x-text="delivery.address"></p>
                <p class="text-sm text-gray-600 capitalize" x-text="delivery.lga + ', ' + delivery.state"></p>
            </div>

        </div>

        <div class="p-6 pb-8">
            <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center">
                <i class="fas fa-comment-dots mr-2"></i> Return to WhatsApp
            </a>
            <p class="text-center text-xs text-gray-400 mt-4">A receipt has been sent to your WhatsApp/Email.</p>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkout', () => ({
        customer: {
            name: '',
            phone: '',
            email: ''
        },
        delivery: {
            state: 'lagos',
            lga: '',
            address: ''
        },
        deliveryFee: 0,
        isProcessing: false,
        showSuccess: false,

        get isFormValid() {
            return this.customer.name && this.customer.phone && this.delivery.lga && this.delivery.address;
        },

        calculateDelivery() {
            // Mock delivery calculation based on LGA
            if(this.delivery.lga === 'mainland') this.deliveryFee = 2500;
            else if(this.delivery.lga === 'island') this.deliveryFee = 4000;
            else if(this.delivery.lga === 'outside') this.deliveryFee = 6000;
            else this.deliveryFee = 0;
        },

        payNow() {
            if(!this.isFormValid) return;

            this.isProcessing = true;
            // Mock Paystack/Flutterwave interaction delay
            setTimeout(() => {
                this.isProcessing = false;
                this.showSuccess = true;
            }, 1500);
        }
    }))
})
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
