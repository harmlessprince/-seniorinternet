@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Checkout')

@section('content')
<div x-data="checkout()" class="h-full flex flex-col bg-gray-50 pb-24">
    <!-- Merchant Header -->
    <header class="bg-white px-6 py-4 shadow-sm z-10 sticky top-0 flex items-center gap-3 justify-center">
        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
            A
        </div>
        <h1 class="text-sm font-bold text-gray-900">Ade's Kicks</h1>
    </header>

    <!-- Content -->
    <div class="p-4 flex-1 overflow-y-auto space-y-4">

        <!-- Product Summary -->
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-100 h-40 flex items-center justify-center">
                <i class="fas fa-shoe-prints text-4xl text-gray-300"></i>
            </div>
            <div class="p-4">
                <h2 class="text-lg font-bold text-gray-900">AirForce 1 - Size 42</h2>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-2xl font-bold text-gray-900">₦25,000</p>
                    <div class="bg-gray-100 px-3 py-1 rounded-lg text-sm font-medium">Qty: 1</div>
                </div>
            </div>
        </section>

        <!-- Customer Details -->
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-user text-blue-500"></i> Your Details
            </h3>
            <div class="space-y-3">
                <div>
                    <input type="text" x-model="name" placeholder="Full Name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-sm">
                </div>
                <div>
                    <input type="tel" x-model="phone" placeholder="Phone Number (e.g. 08012345678)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-sm">
                </div>
                <div>
                    <input type="email" x-model="email" placeholder="Email Address (Optional)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-sm">
                </div>
            </div>
        </section>

        <!-- Delivery Details -->
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-blue-500"></i> Delivery Address
            </h3>
            <div class="space-y-3">
                <div class="relative">
                    <select x-model="state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border appearance-none text-gray-700 text-sm">
                        <option value="">Select State...</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
                <div class="relative">
                    <select x-model="lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border appearance-none text-gray-700 text-sm">
                        <option value="">Select Area (LGA)...</option>
                        <template x-if="state === 'lagos'">
                            <>
                                <option value="ikeja">Ikeja</option>
                                <option value="lekki">Lekki</option>
                                <option value="vi">Victoria Island</option>
                            </>
                        </template>
                        <template x-if="state !== 'lagos'">
                            <option value="other">Other Area</option>
                        </template>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
                <div>
                    <textarea x-model="address" placeholder="Detailed Street Address" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-sm resize-none"></textarea>
                </div>
            </div>
        </section>

    </div>

    <!-- Sticky Payment Bottom Sheet -->
    <div class="absolute bottom-0 left-0 w-full bg-white p-4 border-t border-gray-200 z-20 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)] rounded-t-2xl">
        <div class="flex justify-between items-end mb-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Total to pay</p>
                <div class="flex items-center gap-2">
                    <p class="text-2xl font-bold text-gray-900" x-text="'₦' + total.toLocaleString()"></p>
                    <span x-show="deliveryFee > 0" class="text-[10px] bg-gray-100 text-gray-600 px-2 py-1 rounded-full font-medium">Incl. ₦<span x-text="deliveryFee.toLocaleString()"></span> delivery</span>
                </div>
            </div>
        </div>

        <button @click="pay" :disabled="!isValid" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="fas" :class="isLoading ? 'fa-spinner fa-spin' : 'fa-lock'"></i> <span x-text="isLoading ? 'Processing...' : 'Pay Now'"></span>
        </button>

        <div class="text-center mt-3 flex items-center justify-center gap-2 text-[10px] text-gray-400 font-medium">
            <i class="fas fa-shield-alt"></i> Secured by ShopSynch & Paystack
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkout', () => ({
        price: 25000,
        name: '',
        phone: '',
        email: '',
        state: '',
        lga: '',
        address: '',
        deliveryFee: 0,
        isLoading: false,

        get total() {
            return this.price + this.deliveryFee;
        },

        get isValid() {
            return this.name.length > 2 && this.phone.length > 8 && this.state && this.lga && this.address.length > 5;
        },

        calculateDelivery() {
            if (this.state === 'lagos') {
                if (this.lga === 'lekki' || this.lga === 'vi') {
                    this.deliveryFee = 4000;
                } else {
                    this.deliveryFee = 2500;
                }
            } else if (this.state) {
                this.deliveryFee = 6000;
            } else {
                this.deliveryFee = 0;
            }
        },

        pay() {
            if (!this.isValid) return;
            // Simulate payment processing then redirect
            this.isLoading = true;

            setTimeout(() => {
                window.location.href = "{{ route('shopsynch.checkout-success', ['code' => $code]) }}";
            }, 1500);
        }
    }))
})
</script>
@endsection
