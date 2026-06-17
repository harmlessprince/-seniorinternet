@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50 overflow-y-auto" x-data="{
    subtotal: 25000,
    deliveryFee: 2500,
    get total() { return this.subtotal + this.deliveryFee; }
}">

    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center z-10 relative">
        <a href="/shopsynch/p/xyz123" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Summary & Payment</h1>
    </div>

    <div class="p-4 space-y-4 pb-24">

        <!-- Summary Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Order Summary</h3>

            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex justify-between">
                    <span>1x AirForce 1 - Size 42</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + subtotal.toLocaleString()"></span>
                </div>
                <div class="flex justify-between border-b border-gray-100 pb-3">
                    <span>Delivery (Lagos Island)</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <span class="font-bold text-gray-900 text-base">Total to Pay</span>
                    <span class="font-bold text-2xl text-gray-900" x-text="'₦' + total.toLocaleString()"></span>
                </div>
            </div>
        </div>

        <!-- Trust & Security Markers -->
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <p class="text-xs text-blue-800">
                Your payment is secure and encrypted. <br>
                <span class="font-semibold">Secured by Paystack / ShopSynch</span>
            </p>
        </div>

    </div>

    <!-- Bottom Action Bar -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <button
            @click="window.location.href='/shopsynch/p/xyz123/success'"
            class="w-full bg-green-500 text-white font-semibold text-xl py-4 rounded-xl shadow-md hover:bg-green-600 transition-all flex justify-center items-center"
        >
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span x-text="'Pay ₦' + total.toLocaleString()"></span>
        </button>
    </div>
</div>
@endsection
