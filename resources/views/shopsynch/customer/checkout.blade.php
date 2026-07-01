@extends('shopsynch.layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<div x-data="checkoutFlow()" class="space-y-6 pb-20">

    <!-- Success View -->
    <div x-show="showSuccess" x-cloak class="flex flex-col items-center justify-center text-center space-y-6 pt-10">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-2 animate-bounce">
            <i class="fas fa-check text-5xl text-green-500"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-800">Payment Successful!</h2>
        <p class="text-gray-500 max-w-xs"><strong>KicksNG</strong> has received your order and delivery details. You'll receive updates via WhatsApp.</p>

        <a href="https://wa.me/" class="w-full bg-green-500 text-white font-bold py-4 px-4 rounded-xl shadow-sm transition duration-200 hover:bg-green-600 flex justify-center items-center mt-8">
            <i class="fab fa-whatsapp mr-2 text-xl"></i> Return to Chat
        </a>
    </div>

    <!-- Checkout Form View -->
    <div x-show="!showSuccess" class="space-y-6">

        <!-- Trust Badge Header -->
        <div class="flex justify-center items-center space-x-2 pb-2">
            <i class="fas fa-lock text-gray-400 text-sm"></i>
            <span class="text-xs text-gray-500 uppercase tracking-widest font-semibold">Secured Checkout</span>
        </div>

        <!-- Product Summary -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex space-x-4 items-center">
            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 shrink-0">
                <i class="fas fa-shoe-prints text-3xl"></i>
            </div>
            <div class="flex-grow">
                <p class="text-xs text-blue-600 font-bold uppercase tracking-wide mb-1">KicksNG</p>
                <h2 class="font-bold text-gray-800 leading-tight">AirForce 1 - Size 42</h2>
                <div class="flex justify-between items-end mt-2">
                    <p class="font-bold text-lg text-gray-800">₦25,000</p>
                    <p class="text-xs text-gray-500">Qty: 1</p>
                </div>
            </div>
        </div>

        <!-- Customer Details Form -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-semibold text-gray-800 border-b pb-2">Contact Information</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="customer.name" placeholder="Emeka Okafor" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number</label>
                <input type="tel" x-model="customer.phone" placeholder="080..." class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors">
            </div>

             <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="customer.email" placeholder="For backup receipt" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors">
            </div>
        </div>

        <!-- Delivery Details Form -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-semibold text-gray-800 border-b pb-2">Delivery Details</h3>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA/Area</label>
                    <select x-model="customer.lga" @change="calculateDelivery()" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors">
                        <option value="">Select Area</option>
                        <option value="Mainland">Mainland</option>
                        <option value="Island">Island</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea x-model="customer.address" rows="2" placeholder="House number, Street name" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border bg-gray-50 focus:bg-white transition-colors"></textarea>
            </div>
        </div>

        <!-- Cost Breakdown -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-3">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span class="font-medium text-gray-800">₦25,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Delivery Fee</span>
                <span class="font-medium text-gray-800" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Select Area'"></span>
            </div>
            <div class="flex justify-between font-bold text-xl text-gray-800 pt-3 border-t border-dashed border-gray-200">
                <span>Total</span>
                <span x-text="'₦' + total.toLocaleString()"></span>
            </div>
        </div>

    </div>
</div>

<!-- Sticky Bottom Action Bar (Only when not showing success) -->
<div x-data="{ checkoutFlowRef: null }" x-init="checkoutFlowRef = Alpine.$data(document.querySelector('[x-data=checkoutFlow]'))" x-show="!checkoutFlowRef.showSuccess" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-40">
    <div class="max-w-md mx-auto flex items-center justify-between space-x-4">
        <div class="flex flex-col">
            <span class="text-xs text-gray-500">Total to Pay</span>
            <span class="font-bold text-xl text-gray-800" x-text="'₦' + checkoutFlowRef.total.toLocaleString()"></span>
        </div>
        <button @click="checkoutFlowRef.processPayment()" :disabled="!checkoutFlowRef.isFormValid() || checkoutFlowRef.processing" :class="{'opacity-50 cursor-not-allowed': !checkoutFlowRef.isFormValid() || checkoutFlowRef.processing}" class="flex-grow bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition duration-200 hover:bg-blue-700 flex justify-center items-center">
            <span x-show="!checkoutFlowRef.processing">Pay Now</span>
            <span x-show="checkoutFlowRef.processing" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            customer: { name: '', phone: '', email: '', state: '', lga: '', address: '' },
            subtotal: 25000,
            deliveryFee: 0,
            showSuccess: false,
            processing: false,

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            calculateDelivery() {
                if(this.customer.lga === 'Mainland') this.deliveryFee = 2500;
                else if(this.customer.lga === 'Island') this.deliveryFee = 4000;
                else this.deliveryFee = 0;
            },

            isFormValid() {
                return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
            },

            processPayment() {
                if(this.isFormValid()) {
                    this.processing = true;
                    // Simulate Paystack modal delay and successful callback
                    setTimeout(() => {
                        this.processing = false;
                        this.showSuccess = true;
                        window.scrollTo(0,0);
                    }, 1500);
                }
            }
        }))
    })
</script>
@endsection