@extends('shopsynch.layouts.app')

@section('content')
<div class="h-full bg-gray-50 pb-24" x-data="checkoutForm()">

    <!-- Top Bar with Trust Indicator -->
    <div class="bg-white px-4 py-3 border-b border-gray-200 flex justify-between items-center sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs mr-2">
                JD
            </div>
            <span class="font-bold text-gray-800 text-sm">JD Sneakers</span>
        </div>
        <div class="flex items-center text-green-700 bg-green-50 px-2 py-1 rounded border border-green-200">
            <i class="fas fa-lock text-xs mr-1"></i>
            <span class="text-xs font-semibold">Secure</span>
        </div>
    </div>

    <form @submit.prevent="submitPayment" class="p-4 space-y-6">

        <!-- Order Summary -->
        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
            <div class="flex items-start">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mr-4 flex-shrink-0">
                    <i class="fas fa-shoe-prints text-2xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="font-bold text-gray-900 leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <div class="flex justify-between items-end">
                        <span class="text-sm text-gray-500">Qty: 1</span>
                        <span class="font-bold text-gray-900 text-lg">₦45,000</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div>
            <h3 class="text-sm font-bold text-gray-800 mb-3 ml-1 uppercase tracking-wider">Your Details</h3>
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 space-y-4">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3" required>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Email (Optional)</label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
                </div>
            </div>
        </div>

        <!-- Delivery Details -->
        <div>
            <h3 class="text-sm font-bold text-gray-800 mb-3 ml-1 uppercase tracking-wider">Delivery</h3>
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 space-y-4">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">State</label>
                        <div class="relative">
                            <select x-model="delivery.state" @change="updateLgaOptions" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none">
                                <option value="" disabled>Select State</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Abuja">Abuja</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Area / LGA</label>
                        <div class="relative">
                            <select x-model="delivery.lga" @change="calculateDeliveryFee" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none" :disabled="!delivery.state">
                                <option value="" disabled>Select Area</option>
                                <template x-for="lga in lgas" :key="lga.name">
                                    <option :value="lga.name" x-text="lga.name"></option>
                                </template>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Full Street Address</label>
                    <textarea x-model="delivery.address" rows="2" placeholder="e.g. 14 Awolowo Road, Flat 3" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3" required></textarea>
                </div>
            </div>
        </div>

        <!-- Totals & Pay Button -->
        <div class="bg-gray-900 text-white rounded-2xl p-5 shadow-lg mt-6">
            <div class="space-y-2 mb-4 text-sm text-gray-300 border-b border-gray-700 pb-4">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="text-white font-medium">₦45,000</span>
                </div>
                <div class="flex justify-between">
                    <span>Delivery</span>
                    <span class="text-white font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '--'"></span>
                </div>
            </div>

            <div class="flex justify-between items-center mb-6">
                <span class="text-gray-300">Total to Pay</span>
                <span class="text-3xl font-bold text-white" x-text="'₦' + totalAmount.toLocaleString()"></span>
            </div>

            <button
                type="submit"
                class="w-full text-blue-900 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-white/50 font-bold rounded-xl text-lg px-5 py-4 text-center shadow transition flex justify-center items-center"
                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                :disabled="!isFormValid || loading"
            >
                <span x-show="!loading"><i class="fas fa-lock mr-2 text-blue-600"></i> Pay Now</span>
                <span x-show="loading" style="display: none;">
                    <i class="fas fa-circle-notch fa-spin mr-2 text-blue-600"></i> Processing...
                </span>
            </button>
            <div class="mt-3 text-center flex items-center justify-center space-x-2 text-gray-400 text-xs">
                <span>Secured by</span>
                <span class="font-bold text-white">Paystack</span>
            </div>
        </div>

    </form>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutForm', () => ({
            basePrice: 45000,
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

            lgas: [],
            loading: false,

            // Mock data for zones
            zonesData: {
                'Lagos': [
                    { name: 'Ikeja', fee: 2500 },
                    { name: 'Yaba', fee: 2500 },
                    { name: 'Lekki', fee: 3500 },
                    { name: 'Victoria Island', fee: 3500 }
                ],
                'Abuja': [
                    { name: 'Garki', fee: 5000 },
                    { name: 'Wuse', fee: 5000 }
                ]
            },

            get totalAmount() {
                return this.basePrice + this.deliveryFee;
            },

            get isFormValid() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.delivery.state !== '' &&
                       this.delivery.lga !== '' &&
                       this.delivery.address.trim() !== '';
            },

            updateLgaOptions() {
                this.delivery.lga = '';
                this.deliveryFee = 0;
                this.lgas = this.zonesData[this.delivery.state] || [];
            },

            calculateDeliveryFee() {
                const selectedLga = this.lgas.find(l => l.name === this.delivery.lga);
                this.deliveryFee = selectedLga ? selectedLga.fee : 0;
            },

            submitPayment() {
                if (!this.isFormValid) return;

                this.loading = true;

                // Simulate payment processing delay, then redirect to success
                setTimeout(() => {
                    this.loading = false;
                    window.location.href = "{{ route('shopsynch.customer.success', ['linkId' => $linkId]) }}";
                }, 2000);
            }
        }))
    })
</script>
@endsection
