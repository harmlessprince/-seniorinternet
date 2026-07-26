@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkout()" class="flex-grow flex flex-col bg-gray-50 pb-32 h-screen overflow-hidden">

    <!-- Header with Trust Markers -->
    <div class="bg-white px-4 py-3 shadow-sm flex items-center justify-between z-10 sticky top-0 shrink-0 border-b border-gray-100">
        <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gray-900 rounded-full flex items-center justify-center text-white font-bold text-xs">
                ES
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">Paying to</p>
                <h1 class="text-sm font-bold text-gray-900 leading-tight">Emeka's Store</h1>
            </div>
        </div>
        <div class="flex items-center text-gray-400 bg-gray-50 px-2 py-1 rounded border border-gray-200">
            <i class="fas fa-lock text-[10px] mr-1"></i>
            <span class="text-[10px] font-semibold uppercase tracking-wide">Secure</span>
        </div>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow overflow-y-auto p-4 space-y-4">

        <!-- Product Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center shrink-0">
                    <i class="fas fa-image text-gray-300 text-xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="font-bold text-gray-900 text-base leading-snug">Nike AirForce 1 - Size 42</h2>
                    <p class="text-xs text-gray-500 mt-1">Qty: 1</p>
                    <p class="font-bold text-primary mt-2">₦45,000</p>
                </div>
            </div>
        </div>

        <!-- Customer Information Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-4 uppercase tracking-wider">Your Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="E.g. John Doe" class="block w-full rounded-lg border border-gray-300 bg-gray-50 focus:bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="customer.phone" placeholder="080..." class="block w-full rounded-lg border border-gray-300 bg-gray-50 focus:bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email (Optional)</label>
                    <input type="email" x-model="customer.email" placeholder="For receipt" class="block w-full rounded-lg border border-gray-300 bg-gray-50 focus:bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm transition-colors">
                </div>
            </div>
        </div>

        <!-- Delivery Address Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-4 uppercase tracking-wider">Where are we delivering?</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select disabled class="block w-full rounded-lg border border-gray-300 bg-gray-100 py-3 pl-4 pr-10 shadow-sm focus:outline-none appearance-none text-sm text-gray-600">
                            <option>Lagos State</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-400">
                            <i class="fas fa-lock text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Local Government Area (LGA)</label>
                    <div class="relative">
                        <select x-model="customer.lga" @change="calculateDelivery" class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-4 pr-10 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary appearance-none text-sm font-medium text-gray-800">
                            <option value="">Select LGA...</option>
                            <template x-for="lga in lgas" :key="lga.name">
                                <option :value="lga.name" x-text="lga.name"></option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="customer.address" rows="2" placeholder="House number, street name..." class="block w-full rounded-lg border border-gray-300 bg-gray-50 focus:bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-sm transition-colors resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Trust Badges -->
        <div class="flex justify-center items-center space-x-4 py-2 opacity-60">
            <i class="fab fa-cc-visa text-2xl text-gray-600"></i>
            <i class="fab fa-cc-mastercard text-2xl text-gray-600"></i>
            <span class="text-xs font-semibold text-gray-500">Secured by Paystack</span>
        </div>
    </div>

    <!-- Fixed Bottom Payment Summary -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] rounded-t-2xl">

        <div class="flex justify-between items-end mb-4 px-2">
            <div>
                <p class="text-xs text-gray-500 font-medium mb-1">Subtotal: ₦45,000</p>
                <div class="flex items-center text-xs text-gray-500 font-medium">
                    <span>Delivery:</span>
                    <span x-show="customer.lga === ''" class="ml-1 text-gray-400 italic">Select LGA</span>
                    <span x-show="customer.lga !== ''" class="ml-1 text-gray-900 font-semibold" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[10px] text-gray-500 uppercase tracking-wide font-bold mb-0.5">Total to Pay</p>
                <p class="text-2xl font-black text-gray-900" x-text="'₦' + total.toLocaleString()"></p>
            </div>
        </div>

        <button
            @click="processPayment"
            :disabled="!isReady || loading"
            :class="(!isReady || loading) ? 'bg-gray-300 cursor-not-allowed' : 'bg-dark hover:bg-gray-800 shadow-xl shadow-gray-900/20 active:scale-95'"
            class="w-full text-white font-bold py-4 rounded-xl text-lg transition-all flex justify-center items-center relative overflow-hidden">
            <span x-show="!loading" class="relative z-10 flex items-center">
                <i class="fas fa-lock mr-2 text-sm opacity-80"></i> Pay Now
            </span>
            <span x-show="loading" style="display: none;" class="relative z-10">
                <i class="fas fa-spinner fa-spin mr-2"></i> Processing Securely...
            </span>
            <!-- Shine effect -->
            <div x-show="isReady && !loading" class="absolute top-0 -inset-full h-full w-1/2 z-5 block transform -skew-x-12 bg-gradient-to-r from-transparent to-white opacity-20" style="animation: shine 2s infinite;"></div>
        </button>
    </div>

    <style>
        @keyframes shine {
            100% { left: 125%; }
        }
    </style>
</div>

<script>
    function checkout() {
        return {
            itemPrice: 45000,
            deliveryFee: 0,
            loading: false,

            customer: {
                name: '',
                phone: '',
                email: '',
                lga: '',
                address: ''
            },

            // Mock LGAs and their zone logic
            lgas: [
                { name: 'Eti-Osa (Lekki/VI/Ikoyi)', fee: 2500 },
                { name: 'Ikeja', fee: 3500 },
                { name: 'Surulere', fee: 3500 },
                { name: 'Yaba / Mainland', fee: 3500 },
                { name: 'Alimosho', fee: 4000 },
                { name: 'Ikorodu', fee: 4500 },
                { name: 'Epe', fee: 5000 }
            ],

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            get isReady() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.customer.lga !== '' &&
                       this.customer.address.trim() !== '';
            },

            calculateDelivery() {
                if (this.customer.lga === '') {
                    this.deliveryFee = 0;
                    return;
                }
                const selectedLga = this.lgas.find(l => l.name === this.customer.lga);
                this.deliveryFee = selectedLga ? selectedLga.fee : 0;
            },

            processPayment() {
                if (!this.isReady) return;

                this.loading = true;

                // Simulate payment gateway redirect/modal
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.customer.success') }}";
                }, 2000);
            }
        }
    }
</script>
@endsection
