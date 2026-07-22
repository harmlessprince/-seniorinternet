@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-32" x-data="checkoutData()">
    <!-- Top Section: What they are buying -->
    <div class="bg-white p-6 rounded-b-3xl shadow-sm z-10">
        <!-- Merchant Info -->
        <div class="flex items-center justify-center mb-6">
            <div class="h-10 w-10 rounded-full bg-gray-200 border-2 border-white shadow-sm flex items-center justify-center font-bold text-gray-500 mr-3">
                JD
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide">You are paying</p>
                <p class="font-bold text-gray-900">John's Denim Store</p>
            </div>
        </div>

        <!-- Product Info -->
        <div class="flex items-center border border-gray-100 rounded-xl p-4 bg-gray-50 shadow-inner">
            <div class="h-16 w-16 rounded-lg bg-gray-200 object-cover overflow-hidden mr-4 flex-shrink-0 flex items-center justify-center text-gray-400">
                <i class="fas fa-box text-2xl"></i>
            </div>
            <div class="flex-grow">
                <p class="font-bold text-gray-900 text-lg line-clamp-2">Vintage Denim Jacket</p>
                <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
            </div>
            <div class="text-right ml-4">
                <p class="font-bold text-primary text-xl">₦25,000</p>
            </div>
        </div>
    </div>

    <form @submit.prevent="submitPayment" class="p-4 space-y-6 flex-grow">
        <!-- Middle Section: Who they are -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-circle text-primary mr-2"></i> Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">Full Name *</label>
                    <input type="text" x-model="customer.name" required class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">Phone Number *</label>
                    <input type="tel" x-model="customer.phone" required class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">Email (Optional for receipt)</label>
                    <input type="email" x-model="customer.email" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Logistics -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-truck text-primary mr-2"></i> Delivery Info
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">State *</label>
                    <select x-model="delivery.state" required class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50 appearance-none">
                        <option value="" disabled>Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Rivers">Rivers</option>
                    </select>
                </div>

                <div x-show="delivery.state === 'Lagos'">
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">Area (LGA) *</label>
                    <select x-model="delivery.lga" @change="calculateFee" required class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50 appearance-none">
                        <option value="" disabled>Select Area</option>
                        <option value="Mainland">Mainland</option>
                        <option value="Island">Island</option>
                    </select>
                </div>

                <div x-show="delivery.state && delivery.state !== 'Lagos'">
                     <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">City *</label>
                     <select x-model="delivery.lga" @change="calculateFee" required class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50 appearance-none">
                         <option value="" disabled>Select City</option>
                         <option value="Outside">Outside Lagos</option>
                     </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wide">Full Street Address *</label>
                    <textarea x-model="delivery.address" required rows="2" placeholder="House number, street name" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50"></textarea>
                </div>
            </div>
        </div>
    </form>

    <!-- Fixed Bottom Summary & Payment Bar -->
    <div class="fixed bottom-0 w-full max-w-md mx-auto bg-white border-t border-gray-200 p-4 z-20 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)]">
        <div class="flex justify-between items-center mb-4 px-2">
            <div>
                <p class="text-sm text-gray-500">Total to Pay</p>
                <div class="flex items-end">
                    <span class="text-2xl font-black text-gray-900" x-text="'₦' + totalAmount.toLocaleString()"></span>
                    <span x-show="deliveryFee > 0" class="text-xs text-gray-400 ml-2 mb-1">(Inc. ₦<span x-text="deliveryFee.toLocaleString()"></span> delivery)</span>
                </div>
            </div>
        </div>

        <button @click="submitPayment" :disabled="!isFormValid || processing" :class="(!isFormValid) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary_dark shadow-lg'" class="w-full bg-primary text-white font-bold py-4 rounded-xl flex items-center justify-center transition-colors text-lg relative overflow-hidden group">
            <span x-show="!processing" class="relative z-10 flex items-center">
                <i class="fas fa-lock mr-2 text-sm opacity-80"></i> Pay Now
            </span>
            <span x-show="processing" class="relative z-10 flex items-center">
                <i class="fas fa-circle-notch fa-spin mr-2"></i> Processing...
            </span>
            <!-- Shimmer effect -->
            <div class="absolute top-0 -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent to-white opacity-20 group-hover:animate-shimmer"></div>
        </button>

        <div class="mt-3 flex items-center justify-center space-x-2 text-xs text-gray-400">
            <i class="fas fa-shield-alt"></i>
            <span>Secured by Paystack / ShopSynch</span>
        </div>
    </div>
</div>

<style>
    @keyframes shimmer {
        100% {
            left: 125%;
        }
    }
    .animate-shimmer {
        animation: shimmer 1.5s infinite;
    }
</style>

<script>
    function checkoutData() {
        return {
            basePrice: 25000,
            deliveryFee: 0,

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

            processing: false,

            get totalAmount() {
                return this.basePrice + this.deliveryFee;
            },

            get isFormValid() {
                return this.customer.name &&
                       this.customer.phone &&
                       this.delivery.state &&
                       this.delivery.lga &&
                       this.delivery.address;
            },

            calculateFee() {
                if (this.delivery.lga === 'Mainland') {
                    this.deliveryFee = 2500;
                } else if (this.delivery.lga === 'Island') {
                    this.deliveryFee = 3500;
                } else if (this.delivery.lga === 'Outside') {
                    this.deliveryFee = 5000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            submitPayment() {
                if (!this.isFormValid) return;

                this.processing = true;

                // Simulate payment gateway redirect/modal then success
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.customer.success') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
