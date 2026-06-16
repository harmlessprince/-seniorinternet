@extends('shopsynch.layouts.app')

@section('title', 'Checkout - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50" x-data="checkoutForm()">
    <!-- Top Section: Product Info -->
    <div class="bg-white p-6 shadow-sm border-b border-gray-100 relative z-10">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 rounded-full bg-gray-900 text-white flex items-center justify-center font-bold text-xs mr-2">JS</div>
            <p class="text-sm font-medium text-gray-500">John's Store</p>
        </div>

        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900 mb-1">AirForce 1 - Size 42</h1>
                <p class="text-gray-500 text-sm">Qty: 1</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-black text-gray-900">₦25,000</p>
            </div>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6">

        <!-- Middle Section: Customer Details -->
        <div>
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Your Details</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="e.g. Chukwudi Okafor" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border font-medium text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border font-medium text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" placeholder="for digital receipt" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-gray-900">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Logistics -->
        <div>
            <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Delivery Address</h2>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border bg-white text-gray-900">
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                            <option value="Rivers">Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA</label>
                        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border bg-white text-gray-900" x-model="selectedLga" @change="calculateDelivery">
                            <option value="" disabled selected>Select LGA</option>
                            <option value="Ikeja">Ikeja</option>
                            <option value="Lekki">Lekki</option>
                            <option value="Surulere">Surulere</option>
                            <option value="Other">Outside Lagos</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="e.g. 14 Awolowo Road..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-gray-900"></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- Summary & Payment -->
    <div class="bg-white border-t border-gray-200 p-6 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <div class="space-y-2 mb-4">
            <div class="flex justify-between text-gray-600 text-sm">
                <span>Subtotal</span>
                <span class="font-medium">₦25,000</span>
            </div>
            <div class="flex justify-between text-gray-600 text-sm">
                <span>Delivery Fee</span>
                <span class="font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Calculated at next step'"></span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-gray-100">
                <span class="font-bold text-gray-900">Total</span>
                <span class="text-xl font-black text-green-600" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <button @click="payNow" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg transition flex items-center justify-center disabled:opacity-50" :disabled="!isFormValid">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>

        <div class="flex items-center justify-center mt-4 text-xs text-gray-400 font-medium">
            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg>
            Secured by Paystack & ShopSynch
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('checkoutForm', () => ({
        fullName: '',
        phone: '',
        selectedLga: '',
        address: '',
        deliveryFee: 0,

        get isFormValid() {
            return this.fullName.length > 2 && this.phone.length > 8 && this.selectedLga !== '' && this.address.length > 5;
        },

        calculateDelivery() {
            if (this.selectedLga === 'Lekki') {
                this.deliveryFee = 4000;
            } else if (this.selectedLga === 'Other') {
                this.deliveryFee = 6000;
            } else if (this.selectedLga !== '') {
                this.deliveryFee = 2500;
            } else {
                this.deliveryFee = 0;
            }
        },

        payNow() {
            // Mock payment modal/redirect
            let btn = event.currentTarget;
            btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';

            setTimeout(() => {
                window.location.href = "{{ route('shopsynch.customer.success') }}";
            }, 1500);
        }
    }));
});
</script>
@endsection
