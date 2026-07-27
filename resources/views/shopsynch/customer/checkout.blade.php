@extends('shopsynch.layouts.app')

@section('title', 'Checkout - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col h-full bg-gray-50 relative" x-data="checkoutData()">

    <!-- Top Product Header (Trust Header) -->
    <div class="bg-white border-b border-gray-100 p-6 flex flex-col items-center justify-center sticky top-0 z-10 shadow-sm">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mb-3 font-bold text-xl">
            SJ
        </div>
        <h1 class="text-sm text-gray-500 font-medium">Sarah's Kicks</h1>
        <h2 class="text-xl font-bold text-gray-900 mt-1">AirForce 1 - Size 42</h2>
        <div class="mt-2 text-2xl font-black text-gray-900">
            ₦25,000
        </div>
    </div>

    <!-- Main Form Content -->
    <div class="flex-grow p-4 overflow-y-auto pb-48">

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-4">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <i class="fa-solid fa-user-circle text-blue-600 mr-2 text-lg"></i>
                Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <i class="fa-solid fa-location-dot text-blue-600 mr-2 text-lg"></i>
                Delivery Address
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select x-model="address.state" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none">
                            <option value="" disabled selected>Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                            <option value="Rivers">Rivers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                    <div class="relative">
                        <select x-model="address.lga" @change="calculateDelivery" :disabled="!address.state" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none disabled:bg-gray-100 disabled:text-gray-400">
                            <option value="" disabled selected>Select Area</option>
                            <!-- Mock LGAs for Lagos -->
                            <template x-if="address.state === 'Lagos'">
                                <optgroup label="Mainland">
                                    <option value="Ikeja">Ikeja</option>
                                    <option value="Surulere">Surulere</option>
                                    <option value="Yaba">Yaba</option>
                                </optgroup>
                            </template>
                            <template x-if="address.state === 'Lagos'">
                                <optgroup label="Island">
                                    <option value="Lekki">Lekki</option>
                                    <option value="Victoria Island">Victoria Island</option>
                                    <option value="Ikoyi">Ikoyi</option>
                                </optgroup>
                            </template>
                            <!-- Mock LGAs for Others -->
                             <template x-if="address.state !== 'Lagos' && address.state !== ''">
                                <option value="Other">Other Areas</option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="address.street" rows="2" placeholder="e.g. 14 Admiralty Way, Flat 3B" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 resize-none"></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Footer Summary & Pay -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] p-5 z-20">

        <div class="flex justify-between items-center mb-2 text-sm">
            <span class="text-gray-500">Subtotal</span>
            <span class="font-medium text-gray-800">₦25,000</span>
        </div>

        <div class="flex justify-between items-center mb-4 text-sm">
            <span class="text-gray-500">Delivery Fee <span x-show="address.lga" class="text-xs text-gray-400" x-text="`(${address.lga})`"></span></span>
            <span class="font-medium text-gray-800" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
        </div>

        <div class="border-t border-gray-100 pt-3 flex justify-between items-end mb-5">
            <span class="font-bold text-gray-900">Total to Pay</span>
            <span class="text-2xl font-black text-gray-900" x-text="'₦' + total.toLocaleString()"></span>
        </div>

        <button
            @click="processPayment"
            :disabled="!isValid || isLoading"
            :class="(!isValid || isLoading) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-[#092240] text-white shadow-md hover:bg-[#061830]'"
            class="w-full font-bold rounded-xl text-lg px-5 py-4 text-center transition flex items-center justify-center">

            <i x-show="isLoading" class="fa-solid fa-circle-notch fa-spin mr-2" style="display: none;"></i>
            <span x-text="isLoading ? 'Processing...' : 'Pay ₦' + total.toLocaleString()"></span>
        </button>

        <div class="mt-4 flex items-center justify-center space-x-1 text-xs text-gray-400 font-medium">
            <i class="fa-solid fa-lock text-gray-400"></i>
            <span>Secured by <span class="font-bold text-gray-600">Paystack</span> / ShopSynch</span>
        </div>
    </div>

</div>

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

        address: {
            state: '',
            lga: '',
            street: ''
        },

        isLoading: false,

        get total() {
            return this.basePrice + this.deliveryFee;
        },

        get isValid() {
            return this.customer.name.length > 2 &&
                   this.customer.phone.length >= 10 &&
                   this.address.state &&
                   this.address.lga &&
                   this.address.street.length > 5;
        },

        calculateDelivery() {
            // Mock delivery calculation based on LGA
            const islandLGAs = ['Lekki', 'Victoria Island', 'Ikoyi'];
            const mainlandLGAs = ['Ikeja', 'Surulere', 'Yaba'];

            if (this.address.state === 'Lagos') {
                if (islandLGAs.includes(this.address.lga)) {
                    this.deliveryFee = 4000;
                } else if (mainlandLGAs.includes(this.address.lga)) {
                    this.deliveryFee = 2500;
                } else {
                    this.deliveryFee = 3500;
                }
            } else if (this.address.state) {
                this.deliveryFee = 6000;
            } else {
                this.deliveryFee = 0;
            }
        },

        processPayment() {
            if (!this.isValid) return;

            this.isLoading = true;

            // Mock payment processing and redirect to success
            setTimeout(() => {
                window.location.href = '/shopsynch/p/success';
            }, 1500);
        }
    }
}
</script>
@endsection