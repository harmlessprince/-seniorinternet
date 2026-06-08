@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutFlow()" class="flex flex-col h-full bg-gray-50 flex-grow relative pb-24">

    <!-- Top Section: Product Review -->
    <div class="bg-white px-6 pt-8 pb-6 border-b border-gray-100 shadow-sm relative">
        <!-- Trust Badge -->
        <div class="absolute top-4 right-6 flex items-center text-gray-400">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            <span class="text-xs font-medium">Secure</span>
        </div>

        <div class="flex items-center space-x-3 mb-6 mt-2">
            <div class="w-10 h-10 bg-brand-100 text-brand-600 rounded-full flex items-center justify-center font-bold text-lg">
                CA
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Paying</p>
                <h2 class="text-sm font-bold text-gray-900">Chukwuemeka Adebayo</h2>
            </div>
        </div>

        <div class="flex bg-gray-50 p-4 rounded-xl border border-gray-100 items-center">
            <div class="w-16 h-16 bg-white rounded-lg border border-gray-200 flex items-center justify-center mr-4 shadow-sm">
                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-grow">
                <h3 class="text-base font-bold text-gray-900">AirForce 1 - Size 42</h3>
                <p class="text-sm text-gray-500">Qty: 1</p>
                <p class="text-lg font-bold text-gray-900 mt-1">₦25,000</p>
            </div>
        </div>
    </div>

    <!-- Main Content: Information Capture -->
    <div class="flex-grow px-6 py-6 overflow-y-auto space-y-8">

        <!-- Who they are -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center">
                <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-xs mr-2">1</span>
                Contact Details
            </h3>

            <div>
                <input type="text" x-model="customer.name" placeholder="Full Name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3.5 px-4 border text-base placeholder-gray-400" required>
            </div>
            <div>
                <input type="tel" x-model="customer.phone" placeholder="Phone Number (for delivery)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3.5 px-4 border text-base placeholder-gray-400" required>
            </div>
            <div>
                <input type="email" x-model="customer.email" placeholder="Email Address (Optional)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3.5 px-4 border text-base placeholder-gray-400">
            </div>
        </div>

        <!-- Where it's going -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center">
                <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-xs mr-2">2</span>
                Delivery Address
            </h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <select x-model="customer.state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3.5 px-4 border text-base bg-white" required>
                        <option value="" disabled selected>State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                </div>
                <div>
                    <select x-model="customer.lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3.5 px-4 border text-base bg-white" required>
                        <option value="" disabled selected>LGA / Area</option>
                        <option value="ikeja">Ikeja (Mainland)</option>
                        <option value="surulere">Surulere (Mainland)</option>
                        <option value="lekki">Lekki (Island)</option>
                        <option value="vi">Victoria Island (Island)</option>
                    </select>
                </div>
            </div>

            <div>
                <textarea x-model="customer.address" rows="2" placeholder="Detailed Street Address (e.g. 14 Awolowo Way)" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border text-base placeholder-gray-400" required></textarea>
            </div>
        </div>

    </div>

    <!-- Bottom Action: Summary & Payment -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-5 z-20 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)] rounded-t-2xl">

        <div class="flex justify-between items-center mb-1">
            <span class="text-sm text-gray-500">Subtotal</span>
            <span class="text-sm font-medium text-gray-900">₦25,000</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Delivery Fee</span>
            <span class="text-sm font-medium text-gray-900" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
        </div>

        <div class="flex justify-between items-end mb-4 border-t border-gray-100 pt-3">
            <span class="text-base font-bold text-gray-900">Total</span>
            <span class="text-2xl font-black text-brand-600" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
        </div>

        <button @click="payNow()" :disabled="!isFormValid" :class="{'opacity-50 cursor-not-allowed': !isFormValid}" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-all flex justify-center items-center text-lg">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>

        <div class="text-center mt-3 flex items-center justify-center space-x-1 text-xs text-gray-400">
            <span>Secured by</span>
            <span class="font-bold text-gray-600">Paystack</span>
            <span>/</span>
            <span class="font-bold text-gray-600">ShopSynch</span>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },
            deliveryFee: 0,

            get isFormValid() {
                return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
            },

            calculateDelivery() {
                // Mock calculation based on LGA
                const island = ['lekki', 'vi'];
                const mainland = ['ikeja', 'surulere'];

                if (island.includes(this.customer.lga)) {
                    this.deliveryFee = 4000;
                } else if (mainland.includes(this.customer.lga)) {
                    this.deliveryFee = 2500;
                } else {
                    this.deliveryFee = 0;
                }
            },

            payNow() {
                if (this.isFormValid) {
                    // Redirect to success page
                    window.location.href = "{{ route('shopsynch.success') }}";
                }
            }
        }))
    })
</script>
@endsection