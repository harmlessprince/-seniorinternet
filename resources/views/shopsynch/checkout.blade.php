@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div class="p-0 bg-gray-50" x-data="checkoutFlow()">

    <!-- Payment Form -->
    <div x-show="!isSuccess" x-transition.opacity>
        <!-- Top Section: Product Info -->
        <div class="bg-white p-6 shadow-sm mb-2 rounded-b-2xl">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-500">
                    SO
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Buying from</p>
                    <p class="font-bold text-gray-900">ShopOwner</p>
                </div>
            </div>

            <div class="flex justify-between items-start">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Nike AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                </div>
                <div class="text-right">
                    <p class="text-xl font-bold text-gray-900">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Middle Section: Customer Info -->
        <div class="bg-white p-6 shadow-sm mb-2">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Your Details</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email (Optional)</label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Delivery -->
        <div class="bg-white p-6 shadow-sm mb-24">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Delivery Information</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="delivery.state" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Rivers">Rivers</option>
                    </select>
                </div>
                <div x-show="delivery.state === 'Lagos'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area</label>
                    <select x-model="delivery.area" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                        <option value="">Select Area</option>
                        <option value="Mainland">Lagos Mainland</option>
                        <option value="Island">Lagos Island</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                    <textarea x-model="delivery.address" rows="3" placeholder="123 Example Street, off Main Road" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border"></textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Summary & Payment -->
        <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20">
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-500 text-sm">Subtotal</span>
                <span class="font-medium text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-500 text-sm">Delivery</span>
                <span class="font-medium text-gray-900" x-text="deliveryFee ? '₦' + deliveryFee.toLocaleString() : 'Pending...'"></span>
            </div>

            <button @click="payNow()" :disabled="!isFormValid" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-md hover:bg-gray-800 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex justify-center items-center">
                Pay ₦<span x-text="(25000 + deliveryFee).toLocaleString()"></span>
            </button>

            <div class="flex items-center justify-center mt-3 text-xs text-gray-400 font-medium">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                Secured by ShopSynch & Paystack
            </div>
        </div>
    </div>

    <!-- Success Screen -->
    <div x-show="isSuccess" x-cloak class="min-h-screen flex flex-col items-center justify-center p-6 bg-white" x-transition.opacity>
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-center text-gray-500 mb-8 leading-relaxed">
            ShopOwner has received your order and delivery details.
        </p>

        <div class="bg-gray-50 rounded-xl p-5 w-full mb-8 border border-gray-100">
            <p class="text-sm text-gray-500 mb-1">Receipt Number</p>
            <p class="font-mono font-bold text-gray-900">#SHP-847291</p>
        </div>

        <a href="https://wa.me/" class="w-full bg-green-500 text-white font-bold py-4 rounded-xl shadow-md hover:bg-green-600 transition-colors flex justify-center items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.122l-1.472-1.423a10.428 10.428 0 0 1-3.238-7.518C7.321 6.556 11.905 2 17.5 2c5.594 0 10.179 4.556 10.179 10.181 0 5.626-4.585 10.182-10.179 10.182a10.274 10.274 0 0 1-5.469-1.572v.002zM17.5 4.036c-4.475 0-8.143 3.647-8.143 8.145 0 1.761.564 3.407 1.542 4.757l-1.026 3.018 3.125-.992a8.03 8.03 0 0 0 4.502 1.354c4.474 0 8.143-3.647 8.143-8.145 0-4.498-3.669-8.145-8.143-8.145z"></path></svg>
            Return to Chat
        </a>
    </div>

</div>

<script>
function checkoutFlow() {
    return {
        isSuccess: false,
        deliveryFee: 0,
        customer: { name: '', phone: '', email: '' },
        delivery: { state: '', area: '', address: '' },

        get isFormValid() {
            return this.customer.name.length > 2 &&
                   this.customer.phone.length > 8 &&
                   this.delivery.state !== '' &&
                   this.delivery.address.length > 5;
        },

        calculateDelivery() {
            if (this.delivery.area === 'Mainland') this.deliveryFee = 2500;
            else if (this.delivery.area === 'Island') this.deliveryFee = 4000;
            else this.deliveryFee = 0;
        },

        payNow() {
            // Mock payment gateway loading
            let btn = event.currentTarget;
            let originalText = btn.innerHTML;
            btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

            setTimeout(() => {
                this.isSuccess = true;
                window.scrollTo(0, 0);
            }, 1500);
        }
    }
}
</script>
@endsection
