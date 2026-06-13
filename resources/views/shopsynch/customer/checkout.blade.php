@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 min-h-screen pb-6" x-data="{
    step: 1,
    lga: '',
    deliveryFee: 0,
    price: 25000,
    updateDelivery() {
        if (this.lga === 'mainland') this.deliveryFee = 2500;
        else if (this.lga === 'island') this.deliveryFee = 4000;
        else if (this.lga === 'outside') this.deliveryFee = 6000;
        else this.deliveryFee = 0;
    }
}">

    <!-- Top Section (Product Info) -->
    <div class="bg-white px-6 pt-8 pb-6 shadow-sm z-10 relative rounded-b-3xl mb-4">
        <div class="flex items-center justify-center mb-6">
            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-xl font-bold text-gray-500 overflow-hidden shadow-sm">
                <!-- Placeholder for Merchant Logo -->
                <span>M</span>
            </div>
            <span class="ml-3 font-medium text-gray-600">Secure Checkout</span>
        </div>

        <div class="flex gap-4">
            <div class="w-24 h-24 bg-gray-100 rounded-xl flex-shrink-0 border border-gray-200 flex items-center justify-center text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1 flex flex-col justify-center">
                <h1 class="text-xl font-bold text-gray-900 leading-tight mb-1">AirForce 1 - Size 42</h1>
                <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                <p class="text-xl font-bold text-blue-600">₦25,000</p>
            </div>
        </div>
    </div>

    <!-- Step 1: Info Capture -->
    <div x-show="step === 1" class="px-6 flex-1 flex flex-col">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">1. Your Details</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg p-3 text-lg" placeholder="John Doe">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" class="w-full border border-gray-300 rounded-lg p-3 text-lg" placeholder="0801 234 5678">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" class="w-full border border-gray-300 rounded-lg p-3 text-lg" placeholder="john@example.com">
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">2. Delivery Address</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select class="w-full border border-gray-300 rounded-lg p-3 text-lg bg-white">
                        <option>Lagos</option>
                        <option>Abuja</option>
                        <option>Rivers</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Zone</label>
                    <select x-model="lga" @change="updateDelivery()" class="w-full border border-gray-300 rounded-lg p-3 text-lg bg-white">
                        <option value="" disabled selected>Select LGA...</option>
                        <option value="mainland">Lagos Mainland</option>
                        <option value="island">Lagos Island</option>
                        <option value="outside">Outside Lagos</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea class="w-full border border-gray-300 rounded-lg p-3 text-lg" rows="2" placeholder="123 Example Street"></textarea>
                </div>
            </div>
        </div>

        <button @click="if(lga) step = 2" :class="{ 'opacity-50 cursor-not-allowed': !lga }" class="mt-auto w-full bg-blue-600 text-white rounded-xl p-4 font-bold text-xl hover:bg-blue-700 shadow-lg flex justify-between items-center transition-all">
            <span>Continue to Payment</span>
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
    </div>

    <!-- Step 2: Summary & Payment -->
    <div x-show="step === 2" style="display: none;" class="px-6 flex-1 flex flex-col">
        <button @click="step = 1" class="text-blue-600 font-medium flex items-center mb-4">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Back to details
        </button>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex-1">
            <h2 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Order Summary</h2>

            <div class="space-y-4 mb-6">
                <div class="flex justify-between text-lg text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + price.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-lg text-gray-600">
                    <span>Delivery Fee</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-xl font-bold border-t border-dashed border-gray-300 pt-4 mt-2">
                    <span class="text-gray-900">Total to Pay</span>
                    <span class="text-blue-600" x-text="'₦' + (price + deliveryFee).toLocaleString()"></span>
                </div>
            </div>

            <div class="flex items-center justify-center space-x-2 text-sm text-gray-500 mt-8 mb-4">
                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                <span>Secured by Paystack & ShopSynch</span>
            </div>
        </div>

        <button @click="step = 3" class="mt-auto w-full bg-[#0aa574] text-white rounded-xl p-4 font-bold text-xl hover:bg-[#088c62] shadow-lg flex justify-center items-center mb-2">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2-2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            Pay Now
        </button>
    </div>

    <!-- Step 3: Success -->
    <div x-show="step === 3" style="display: none;" class="px-6 flex-1 flex flex-col items-center justify-center text-center">
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-6 shadow-sm border-4 border-white">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 mb-3">Payment Successful!</h2>
        <p class="text-lg text-gray-600 mb-8 max-w-sm">The merchant has received your order and delivery details. You'll receive a receipt shortly.</p>

        <button onclick="window.location.href='#'" class="w-full bg-white border-2 border-[#25D366] text-[#25D366] rounded-xl p-4 font-bold text-lg flex justify-center items-center shadow-sm">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
            Return to WhatsApp
        </button>
    </div>
</div>
@endsection
