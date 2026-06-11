@extends('shopsynch.layout')

@section('content')
<!-- Merchant Branding Header -->
<header class="bg-black text-white px-4 py-6 text-center z-10 relative rounded-b-3xl shadow-md">
    <div class="mx-auto w-16 h-16 bg-white rounded-full flex items-center justify-center text-black font-bold text-xl mb-2 shadow-inner">
        KS
    </div>
    <h1 class="font-bold text-lg">Kicks Store</h1>
    <p class="text-xs text-gray-400">Trusted Merchant</p>
</header>

<main class="flex-1 p-4 overflow-y-auto" x-data="checkoutProcess()">

    <!-- What they are buying -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 -mt-4 relative z-20">
        <div class="flex items-center mb-4">
            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center mr-4 shadow-inner">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <h2 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h2>
                <div class="text-sm text-gray-500 mb-1">Qty: 1</div>
                <div class="font-bold text-black text-xl">₦25,000</div>
            </div>
        </div>
    </div>

    <form @submit.prevent="processPayment">
        <!-- Who they are -->
        <div class="mb-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider pl-1">Your Details</h3>

            <div>
                <input type="text" required
                       x-model="customer.name"
                       placeholder="Full Name"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
            </div>

            <div class="flex space-x-3">
                <div class="flex-1">
                    <input type="tel" required
                           x-model="customer.phone"
                           placeholder="Phone Number"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
                </div>
            </div>

            <div>
                <input type="email"
                       x-model="customer.email"
                       placeholder="Email Address (Optional)"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
            </div>
        </div>

        <!-- Where it's going -->
        <div class="mb-6 space-y-4">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider pl-1">Delivery Address</h3>

            <div class="flex space-x-3">
                <div class="flex-1">
                    <select required x-model="customer.state" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900 appearance-none">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Rivers">Rivers</option>
                    </select>
                </div>
                <div class="flex-1">
                    <select required x-model="customer.lga" @change="calculateDelivery" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900 appearance-none">
                        <option value="">Select LGA</option>
                        <template x-if="customer.state === 'Lagos'">
                            <optgroup label="Lagos">
                                <option value="Mainland">Ikeja / Mainland</option>
                                <option value="Island">Lekki / Island</option>
                            </optgroup>
                        </template>
                        <option value="Other">Other Area</option>
                    </select>
                </div>
            </div>

            <div>
                <textarea required
                          x-model="customer.address"
                          rows="2"
                          placeholder="Detailed Street Address (e.g. 14 Awolowo Rd, Flat 3B)"
                          class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900 resize-none"></textarea>
            </div>
        </div>

        <!-- Summary & Payment -->
        <div class="bg-gray-100 rounded-2xl p-5 mb-6 border border-gray-200">
            <div class="flex justify-between text-sm mb-2 text-gray-600">
                <span>Subtotal</span>
                <span class="font-medium text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between text-sm mb-4 text-gray-600">
                <span>Delivery Fee</span>
                <span class="font-medium text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
            </div>
            <div class="flex justify-between font-bold text-xl border-t border-gray-300 pt-4 text-black">
                <span>Total to Pay</span>
                <span x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <!-- Action Button -->
        <button type="submit"
                class="w-full bg-green-600 text-white font-bold py-4 px-6 rounded-xl shadow-lg hover:bg-green-700 transition-colors flex justify-center items-center text-lg mb-4">
            <svg x-show="isProcessing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="isProcessing ? 'Processing...' : 'Pay Now'"></span>
        </button>

        <!-- Trust Markers -->
        <div class="flex flex-col items-center justify-center space-y-2 text-gray-500 pb-8">
            <div class="flex items-center text-xs font-medium">
                <svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Secured by Paystack / ShopSynch
            </div>
        </div>
    </form>
</main>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutProcess', () => ({
        customer: {
            name: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: ''
        },
        deliveryFee: 0,
        isProcessing: false,

        calculateDelivery() {
            if (this.customer.state === 'Lagos') {
                if (this.customer.lga === 'Mainland') this.deliveryFee = 2500;
                else if (this.customer.lga === 'Island') this.deliveryFee = 4000;
                else this.deliveryFee = 3000;
            } else if (this.customer.state) {
                this.deliveryFee = 6000; // Outside Lagos
            } else {
                this.deliveryFee = 0;
            }
        },

        processPayment() {
            this.isProcessing = true;
            // Simulate payment modal and process
            setTimeout(() => {
                this.isProcessing = false;
                // Redirect to success
                window.location.href = "{{ route('shopsynch.customer.success', ['id' => $id]) }}";
            }, 1500);
        }
    }))
})
</script>
@endsection