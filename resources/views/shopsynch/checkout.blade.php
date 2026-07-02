@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutFlow()" class="min-h-screen flex flex-col bg-gray-50 pb-6 relative">

    <!-- Trust Header -->
    <div class="bg-white py-3 border-b border-gray-100 flex items-center justify-center space-x-2 sticky top-0 z-20 shadow-sm">
        <i class="fa-solid fa-lock text-green-600"></i>
        <span class="text-xs font-bold text-gray-700 uppercase tracking-widest">Secure Checkout</span>
    </div>

    <!-- Main Content Container -->
    <div class="p-4 space-y-6 flex-grow">

        <!-- Merchant & Product Info -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center mb-4 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg mr-3">
                    CS
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Buying from</p>
                    <h2 class="font-bold text-gray-900">Chukwudi Stores</h2>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-xl text-gray-900">₦25,000</span>
                </div>
            </div>
        </div>

        <!-- Customer Information Form -->
        <div class="space-y-4">
            <h3 class="font-bold text-gray-900 px-1">Your Details</h3>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="e.g. John Doe" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="phone" placeholder="e.g. 08012345678" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" placeholder="For receipt" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900">
                </div>
            </div>
        </div>

        <!-- Delivery Information Form -->
        <div class="space-y-4">
            <h3 class="font-bold text-gray-900 px-1">Delivery Address</h3>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">

                <!-- State Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select x-model="selectedState" class="w-full border-gray-300 border rounded-lg py-3 px-4 appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm transition-colors text-base text-gray-900">
                            <option value="">Select State</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja (FCT)</option>
                            <option value="rivers">Rivers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <!-- LGA / Zone Selection (Triggers Fee Calc) -->
                <div x-show="selectedState === 'lagos'" x-transition>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                    <div class="relative">
                        <select x-model="selectedZone" @change="calculateFee" class="w-full border-gray-300 border rounded-lg py-3 px-4 appearance-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm transition-colors text-base text-gray-900">
                            <option value="">Select Area</option>
                            <option value="island">Lagos Island / Lekki (₦4,000)</option>
                            <option value="mainland">Lagos Mainland (₦2,500)</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="e.g. 14 Admiralty Way, Phase 1" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Summary & Payment -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mt-6">
            <h3 class="font-bold text-gray-900 mb-4">Summary</h3>

            <div class="space-y-3 text-sm mb-4 pb-4 border-b border-gray-100">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium text-gray-900">₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span class="font-medium text-gray-900" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '-'"></span>
                </div>
            </div>

            <div class="flex justify-between items-center mb-6">
                <span class="font-bold text-gray-500 uppercase tracking-wide text-xs">Total to Pay</span>
                <span class="font-black text-2xl text-green-600" x-text="'₦' + total.toLocaleString()"></span>
            </div>

            <button @click="payNow" :disabled="!isReadyToPay()" :class="{'opacity-50 cursor-not-allowed': !isReadyToPay()}" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
                <span x-show="!isProcessing"><i class="fa-solid fa-credit-card mr-2"></i> Pay Now</span>
                <i x-show="isProcessing" class="fa-solid fa-spinner fa-spin text-xl"></i>
            </button>

            <div class="mt-4 flex items-center justify-center space-x-2 text-xs text-gray-400">
                <span>Secured by</span>
                <span class="font-bold text-gray-800">Paystack</span>
                <span>/</span>
                <span class="font-bold text-blue-600">ShopSynch</span>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            fullName: '',
            phone: '',
            selectedState: '',
            selectedZone: '',
            address: '',
            subtotal: 25000,
            deliveryFee: 0,
            isProcessing: false,

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            calculateFee() {
                if (this.selectedZone === 'island') {
                    this.deliveryFee = 4000;
                } else if (this.selectedZone === 'mainland') {
                    this.deliveryFee = 2500;
                } else {
                    this.deliveryFee = 0;
                }
            },

            isReadyToPay() {
                return this.fullName.trim() !== '' &&
                       this.phone.trim().length >= 10 &&
                       this.selectedState !== '' &&
                       (this.selectedState !== 'lagos' || this.selectedZone !== '') &&
                       this.address.trim() !== '';
            },

            payNow() {
                if (this.isReadyToPay()) {
                    this.isProcessing = true;
                    // Mock payment processing delay
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.checkout.success', ['id' => $id]) }}";
                    }, 1500);
                }
            }
        }));
    });
</script>
@endsection
