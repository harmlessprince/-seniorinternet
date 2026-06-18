@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50 overflow-y-auto" x-data="{
    quantity: 1,
    basePrice: 25000,
    deliveryFee: 0,
    state: '',
    lga: '',
    fullName: '',
    phone: '',
    address: '',

    get subtotal() {
        return this.basePrice * this.quantity;
    },

    get total() {
        return this.subtotal + this.deliveryFee;
    },

    updateDeliveryFee() {
        // Mock dynamic calculation
        if (this.state === 'lagos') {
            if (['ikeja', 'mainland'].includes(this.lga)) {
                this.deliveryFee = 2500;
            } else if (['lekki', 'vi'].includes(this.lga)) {
                this.deliveryFee = 4000;
            } else {
                this.deliveryFee = 3000;
            }
        } else if (this.state) {
            this.deliveryFee = 6000;
        } else {
            this.deliveryFee = 0;
        }
    },

    processPayment() {
        // Mock payment processing
        const btn = document.getElementById('payBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<svg class=\"animate-spin h-5 w-5 text-white\" xmlns=\"http://www.w3.org/2000/svg\" fill=\"none\" viewBox=\"0 0 24 24\"><circle class=\"opacity-25\" cx=\"12\" cy=\"12\" r=\"10\" stroke=\"currentColor\" stroke-width=\"4\"></circle><path class=\"opacity-75\" fill=\"currentColor\" d=\"M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\"></path></svg>';
        btn.disabled = true;

        setTimeout(() => {
            window.location.href = '{{ route('shopsynch.customer.success') }}';
        }, 1500);
    }
}">
    <!-- Merchant Header -->
    <div class="bg-white px-6 py-4 flex items-center justify-between border-b border-gray-100 shadow-sm sticky top-0 z-20">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-green-100 text-green-700 rounded-full flex items-center justify-center font-bold">
                JS
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Paying to</p>
                <h1 class="text-sm font-bold text-gray-900">John's Store</h1>
            </div>
        </div>
        <div class="text-green-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        </div>
    </div>

    <div class="p-6 space-y-8 pb-32">
        <!-- Section 1: What they are buying -->
        <div>
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex gap-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex-1">
                    <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                    <p class="text-green-600 font-bold mt-1" x-text="'₦' + basePrice.toLocaleString()"></p>
                    <div class="mt-3 flex items-center space-x-3">
                        <button @click="if(quantity > 1) quantity--" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200">-</button>
                        <span class="font-medium w-4 text-center" x-text="quantity"></span>
                        <button @click="quantity++" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200">+</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Who they are -->
        <div>
            <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Your Details</h3>
            <div class="space-y-4 bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="e.g. Chinedu Okeke" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email (Optional)</label>
                    <input type="email" placeholder="For email receipt" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border">
                </div>
            </div>
        </div>

        <!-- Section 3: Where it's going -->
        <div>
            <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Delivery Address</h3>
            <div class="space-y-4 bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select x-model="state" @change="updateDeliveryFee" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border bg-white">
                            <option value="" disabled selected>Select</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA</label>
                        <select x-model="lga" @change="updateDeliveryFee" :disabled="!state" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border bg-white disabled:bg-gray-100 disabled:opacity-50">
                            <option value="" disabled selected>Select</option>
                            <option value="ikeja" x-show="state === 'lagos'">Ikeja</option>
                            <option value="mainland" x-show="state === 'lagos'">Mainland</option>
                            <option value="lekki" x-show="state === 'lagos'">Lekki/Ajah</option>
                            <option value="vi" x-show="state === 'lagos'">VI/Ikoyi</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="House number and street name" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border resize-none"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Action Area -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] p-6 z-20">
        <!-- Summary -->
        <div class="mb-4 space-y-2 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span class="font-medium" x-text="'₦' + subtotal.toLocaleString()"></span>
            </div>
            <div class="flex justify-between text-gray-600" x-show="deliveryFee > 0">
                <span>Delivery Fee</span>
                <span class="font-medium" x-text="'₦' + deliveryFee.toLocaleString()"></span>
            </div>
            <div class="flex justify-between text-gray-900 font-bold text-lg pt-2 border-t border-gray-100">
                <span>Total</span>
                <span x-text="'₦' + total.toLocaleString()"></span>
            </div>
        </div>

        <button id="payBtn" @click="processPayment" :disabled="!fullName || !phone || !state || !lga || !address" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors text-lg flex justify-center items-center">
            Pay Now
        </button>

        <!-- Trust Markers -->
        <div class="flex items-center justify-center space-x-2 mt-4 text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span class="text-xs font-medium uppercase tracking-wider">Secured by Paystack</span>
        </div>
    </div>
</div>
@endsection
