@extends('shopsynch.layout')

@section('content')
<div x-data="checkoutForm()" class="pb-24">

    <!-- Header Image / Merchant Info -->
    <div class="bg-gray-900 text-white p-6 pb-8 rounded-b-[2rem] shadow-md relative z-10">
        <div class="flex items-center space-x-3 mb-6">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-900 font-bold text-lg">
                S
            </div>
            <div>
                <p class="text-sm text-gray-400">Buying from</p>
                <p class="font-bold">SneakerHouse NG</p>
            </div>
        </div>

        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-bold mb-1">AirForce 1 - Size 42</h1>
                <p class="text-3xl font-bold text-green-400">₦45,000</p>
            </div>
            <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center shadow-inner overflow-hidden">
                <i class="fas fa-shoe-prints text-3xl text-gray-300"></i>
            </div>
        </div>
    </div>

    <form @submit.prevent="payNow" class="p-5 space-y-6 -mt-4 relative z-20">

        <!-- Section 1: Customer Details -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-4 flex items-center space-x-2">
                <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs">1</div>
                <span>Your Details</span>
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Full Name</label>
                    <input type="text" x-model="name" placeholder="John Doe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Phone Number</label>
                    <input type="tel" x-model="phone" placeholder="080..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg font-mono">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Email (Optional)</label>
                    <input type="email" placeholder="For receipt" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg">
                </div>
            </div>
        </div>

        <!-- Section 2: Delivery Details -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-4 flex items-center space-x-2">
                <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center text-xs">2</div>
                <span>Delivery Address</span>
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">State</label>
                    <select class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg bg-white">
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">City / LGA</label>
                    <select x-model="lga" @change="updateDeliveryFee" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg bg-white">
                        <option value="" disabled selected>Select Area</option>
                        <option value="ikeja">Ikeja (Mainland)</option>
                        <option value="lekki">Lekki (Island)</option>
                        <option value="outside">Ikorodu (Outside)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Full Address</label>
                    <textarea x-model="address" rows="2" placeholder="House number and street name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none text-lg resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Section 3: Summary -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Order Summary</h3>

            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-semibold">₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery</span>
                    <span class="font-semibold" x-text="deliveryFee === 0 ? 'Select Area' : '₦' + deliveryFee.toLocaleString()"></span>
                </div>
            </div>

            <div class="flex justify-between items-center pt-3 border-t border-gray-100">
                <span class="font-bold text-lg">Total to Pay</span>
                <span class="font-bold text-2xl text-gray-900" x-text="'₦' + total.toLocaleString()"></span>
            </div>
        </div>

    </form>

    <!-- Fixed Bottom Action Area -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 z-30 pb-safe">
        <div class="flex items-center justify-center space-x-2 mb-3 text-xs text-gray-500">
            <i class="fas fa-lock text-green-600"></i>
            <span>Payments secured by <strong>ShopSynch</strong></span>
        </div>
        <button @click="payNow" :disabled="!isValid" :class="isValid ? 'bg-gray-900 hover:bg-black' : 'bg-gray-300 cursor-not-allowed'" class="w-full py-4 rounded-xl text-white font-bold text-lg shadow-xl transition-colors flex justify-center items-center space-x-2">
            <span x-show="!isLoading">Pay Now • <span x-text="'₦' + total.toLocaleString()"></span></span>
            <i x-show="isLoading" class="fas fa-spinner fa-spin"></i>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutForm', () => ({
            name: '',
            phone: '',
            address: '',
            lga: '',
            basePrice: 45000,
            deliveryFee: 0,
            isLoading: false,

            get total() {
                return this.basePrice + this.deliveryFee;
            },

            get isValid() {
                return this.name.length > 2 && this.phone.length >= 10 && this.address.length > 5 && this.lga !== '';
            },

            updateDeliveryFee() {
                if (this.lga === 'ikeja') this.deliveryFee = 2500;
                else if (this.lga === 'lekki') this.deliveryFee = 4000;
                else if (this.lga === 'outside') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            payNow() {
                if (!this.isValid) return;
                this.isLoading = true;

                // Simulate payment gateway redirect/modal
                setTimeout(() => {
                    const linkId = window.location.pathname.split('/')[3] || 'demo';
                    window.location.href = `/shopsynch/p/${linkId}/success`;
                }, 1500);
            }
        }))
    })
</script>
@endsection