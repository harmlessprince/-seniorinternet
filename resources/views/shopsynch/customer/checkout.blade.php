@extends('shopsynch.layout')

@section('content')
<div x-data="checkoutFlow()" class="flex flex-col min-h-screen bg-gray-50 pb-32">
    <!-- Trust Header -->
    <div class="bg-black text-white py-2 text-center text-xs font-bold flex items-center justify-center tracking-wide">
        <i class="fa-solid fa-lock mr-2"></i> SECURED BY SHOPSYNCH
    </div>

    <!-- Merchant Header -->
    <div class="bg-white p-6 border-b border-gray-100 flex items-center justify-center flex-col shadow-sm">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3 text-2xl overflow-hidden border border-gray-200">
            <i class="fa-solid fa-store"></i>
        </div>
        <h1 class="font-bold text-gray-900 text-lg">Vendor's Store</h1>
        <p class="text-gray-500 text-xs">Verified Merchant <i class="fa-solid fa-circle-check text-blue-500 ml-1"></i></p>
    </div>

    <div class="p-6 space-y-6">
        <!-- Order Summary (Top) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-start">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mr-4 shrink-0">
                    <i class="fa-solid fa-box text-xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500 text-sm mt-1">Qty: 1</p>
                </div>
                <div class="ml-auto text-right">
                    <p class="font-bold text-gray-900">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Customer Form -->
        <div class="space-y-6">
            <!-- Section 1: Who they are -->
            <div>
                <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-black text-white flex items-center justify-center text-xs mr-2">1</span> Contact Details
                </h3>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Full Name *</label>
                        <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Phone Number *</label>
                        <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email Address (Optional)</label>
                        <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors">
                    </div>
                </div>
            </div>

            <!-- Section 2: Where it's going -->
            <div>
                <h3 class="text-sm font-bold text-gray-900 mb-3 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-black text-white flex items-center justify-center text-xs mr-2">2</span> Delivery Address
                </h3>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">State *</label>
                        <select x-model="customer.state" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none bg-white">
                            <option value="">Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">City / LGA *</label>
                        <select x-model="customer.lga" @change="calculateDelivery" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none bg-white">
                            <option value="">Select LGA</option>
                            <option value="ikeja">Ikeja</option>
                            <option value="lekki">Lekki / Eti-Osa</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Detailed Street Address *</label>
                        <textarea x-model="customer.address" rows="2" placeholder="e.g. 14 Allen Avenue, beside the GTBank" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-black outline-none transition-colors"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Summary & Pay Button -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)] z-20 rounded-t-2xl">
        <div class="p-5">
            <div class="flex justify-between items-center mb-1">
                <span class="text-gray-500 text-sm">Subtotal</span>
                <span class="font-medium text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-500 text-sm flex items-center">Delivery <i class="fa-solid fa-circle-info ml-1 text-gray-300 text-xs"></i></span>
                <span class="font-medium text-gray-900" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Calculated at next step'"></span>
            </div>
            <div class="flex justify-between items-center mb-5 border-t border-gray-100 pt-3">
                <span class="font-bold text-gray-900 text-lg">Total</span>
                <span class="font-bold text-black text-2xl" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
            </div>

            <button @click="processPayment" :disabled="!isFormValid" :class="{'opacity-50 cursor-not-allowed': !isFormValid, 'hover:bg-gray-800': isFormValid}" class="w-full bg-black text-white font-bold py-4 rounded-xl text-lg transition-colors flex items-center justify-center shadow-lg">
                <span x-show="!isProcessing">Pay Now</span>
                <i x-show="isProcessing" class="fa-solid fa-spinner fa-spin"></i>
            </button>
            <div class="text-center mt-3 flex items-center justify-center text-gray-400 text-xs">
                <i class="fa-solid fa-shield-halved mr-1"></i> Payments secured by Paystack
            </div>
        </div>
    </div>
</div>

<script>
function checkoutFlow() {
    return {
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

        get isFormValid() {
            return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
        },

        calculateDelivery() {
            if (this.customer.lga === 'ikeja') this.deliveryFee = 2500;
            else if (this.customer.lga === 'lekki') this.deliveryFee = 4000;
            else if (this.customer.lga === 'other') this.deliveryFee = 6000;
            else this.deliveryFee = 0;
        },

        processPayment() {
            this.isProcessing = true;
            // Simulate Payment Modal delay
            setTimeout(() => {
                const urlParts = window.location.pathname.split('/');
                const id = urlParts[urlParts.length - 1]; // get ID from URL
                window.location.href = `/shopsynch/p/${id}/success`;
            }, 1500);
        }
    }
}
</script>
@endsection
