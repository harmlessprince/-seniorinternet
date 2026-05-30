@extends('shopsynch.layout')

@section('content')
<!-- Checkout Header (No Navigation back to dashboard, customer view) -->
<div class="bg-white px-4 py-3 border-b border-gray-200 text-center">
    <div class="flex justify-center items-center gap-2 text-gray-500 text-sm font-medium">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        Secured by ShopSynch
    </div>
</div>

<div x-data="checkoutFlow()" class="flex-grow p-4 pb-24 overflow-y-auto">

    <div x-show="!paymentSuccess" x-transition>
        <!-- Product Summary -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gray-200 rounded-full mx-auto mb-2 flex items-center justify-center text-gray-500 font-bold text-xl">
                O
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Okafor's Store</p>
            <h1 class="text-xl font-bold text-gray-900 mb-2">AirForce 1 - Size 42</h1>
            <p class="text-2xl font-bold text-indigo-600" x-text="'₦' + formatPrice(subtotal)"></p>
        </div>

        <form @submit.prevent="processPayment">
            <!-- Customer Info -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-4">
                <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Your Details</h2>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" x-model="customer.email" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                </div>
            </div>

            <!-- Logistics -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-4">
                <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Address</h2>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                        <option value="">Select State</option>
                        <option value="lagos">Lagos</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                    <select x-model="customer.lga" @change="calculateDelivery" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                        <option value="">Select Area</option>
                        <option value="mainland">Mainland</option>
                        <option value="island">Island</option>
                        <option value="outside">Outside Lagos</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="customer.address" required rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border"></textarea>
                </div>
            </div>

            <!-- Summary & Payment -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-4">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + formatPrice(subtotal)"></span>
                </div>
                <div class="flex justify-between text-sm mb-3">
                    <span class="text-gray-600">Delivery Fee</span>
                    <span class="font-medium text-gray-900" x-text="deliveryFee === 0 ? 'TBD' : '₦' + formatPrice(deliveryFee)"></span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-3 border-t border-gray-100">
                    <span class="text-gray-900">Total</span>
                    <span class="text-indigo-600" x-text="'₦' + formatPrice(total)"></span>
                </div>
            </div>

            <button
                type="submit"
                :disabled="isProcessing"
                class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-indigo-700 transition flex justify-center items-center disabled:opacity-75"
            >
                <span x-show="!isProcessing">Pay <span x-text="'₦' + formatPrice(total)"></span></span>
                <svg x-show="isProcessing" x-cloak class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>

    <!-- Success Screen -->
    <div x-show="paymentSuccess" x-cloak x-transition class="h-full flex flex-col justify-center items-center text-center mt-12 px-4">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 text-green-500">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-600 mb-8">Okafor's Store has received your order and delivery details. We've sent a receipt to your WhatsApp.</p>

        <button onclick="window.history.back()" class="w-full bg-gray-100 text-gray-800 font-bold py-4 rounded-xl shadow-sm border border-gray-200 hover:bg-gray-200 transition">
            Return to Chat
        </button>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutFlow', () => ({
        subtotal: 45000,
        deliveryFee: 0,
        isProcessing: false,
        paymentSuccess: false,

        customer: {
            name: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: ''
        },

        get total() {
            return this.subtotal + this.deliveryFee;
        },

        formatPrice(price) {
            return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        },

        calculateDelivery() {
            if (this.customer.lga === 'mainland') this.deliveryFee = 2500;
            else if (this.customer.lga === 'island') this.deliveryFee = 4000;
            else if (this.customer.lga === 'outside') this.deliveryFee = 6000;
            else this.deliveryFee = 0;
        },

        processPayment() {
            this.isProcessing = true;
            // Mock payment processing delay
            setTimeout(() => {
                this.isProcessing = false;
                this.paymentSuccess = true;
            }, 2000);
        }
    }))
})
</script>
@endsection
