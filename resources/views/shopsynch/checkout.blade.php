@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-28 relative" x-data="{
        subtotal: 25000,
        deliveryFee: 0,
        lga: '',

        get total() {
            return this.subtotal + this.deliveryFee;
        },

        updateDelivery() {
            if(this.lga === 'ikeja') this.deliveryFee = 2500;
            else if(this.lga === 'lekki') this.deliveryFee = 4000;
            else if(this.lga === 'others') this.deliveryFee = 6000;
            else this.deliveryFee = 0;
        }
    }">

    <!-- Merchant Header -->
    <div class="bg-white p-6 border-b flex flex-col items-center justify-center text-center shadow-sm">
        <div class="w-16 h-16 bg-gray-900 text-white rounded-full flex items-center justify-center text-2xl font-bold mb-3 shadow-md">
            SV
        </div>
        <h1 class="text-xl font-bold text-gray-900">Sneaker Vault</h1>
        <div class="flex items-center space-x-1 mt-1 text-green-600 bg-green-50 px-2 py-0.5 rounded text-xs font-semibold uppercase tracking-wider">
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span>Verified Merchant</span>
        </div>
    </div>

    <form @submit.prevent="window.location.href='{{ route('shopsynch.checkout.success', $id ?? 1) }}'" class="p-4 space-y-6">

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Order Summary</h2>
            <div class="flex space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-3xl flex-shrink-0">
                    👟
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h3 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h3>
                    <p class="text-gray-500 mt-1">Qty: 1</p>
                    <p class="font-bold text-gray-900 mt-1">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Your Details</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" required placeholder="John Doe" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" required placeholder="0800 000 0000" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" placeholder="john@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border">
            </div>
        </div>

        <!-- Logistics Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Delivery Address</h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border">
                    <option value="lagos">Lagos</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Local Government Area (LGA)</label>
                <select x-model="lga" @change="updateDelivery" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border font-medium">
                    <option value="">Select LGA...</option>
                    <option value="ikeja">Ikeja (Mainland) - ₦2,500</option>
                    <option value="lekki">Lekki (Island) - ₦4,000</option>
                    <option value="others">Other LGAs - ₦6,000</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea required rows="2" placeholder="House number and street name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border"></textarea>
            </div>
        </div>

        <div class="h-4"></div> <!-- Spacer -->

        <!-- Sticky Bottom Payment Action -->
        <div class="fixed bottom-0 w-full max-w-md bg-white border-t p-4 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-20">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600 font-medium">Total to Pay</span>
                <span class="text-2xl font-black text-gray-900 tracking-tight">₦<span x-text="total.toLocaleString()"></span></span>
            </div>
            <button type="submit" :disabled="!lga" class="w-full bg-[#0ba4db] text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-[#098bbd] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0ba4db] disabled:opacity-50 disabled:cursor-not-allowed transition-all text-lg flex justify-center items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <span>Pay Now</span>
            </button>
            <div class="flex items-center justify-center space-x-1 mt-3 text-xs text-gray-400 font-medium">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                <span>Secured by Paystack / ShopSynch</span>
            </div>
        </div>
    </form>
</div>
@endsection
