@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 flex-grow pb-24" x-data="summaryData()">
    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center">
        <a href="javascript:history.back()" class="text-gray-500 hover:text-gray-900 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl font-bold">Review & Pay</h1>
    </div>

    <div class="p-4 space-y-4 mt-2">
        <!-- Order Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Order Summary</h2>

            <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded mr-3"></div>
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Kicks & Co.</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-semibold text-gray-900">₦25,000</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Delivery Fee (<span x-text="lgaName"></span>)</span>
                    <span class="font-semibold text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 flex justify-between items-center">
                <span class="text-lg font-bold text-gray-900">Total to Pay</span>
                <span class="text-2xl font-extrabold text-green-600" x-text="'₦' + (25000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <!-- Trust Marker -->
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 mr-3 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <div>
                <p class="font-bold text-blue-900 text-sm mb-1">100% Secure Payment</p>
                <p class="text-xs text-blue-700">Your payment is processed securely. ShopSynch holds funds in escrow until delivery is confirmed.</p>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Action -->
    <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-30">
        <button @click="payNow()" class="w-full py-4 bg-green-600 hover:bg-green-700 text-white rounded-xl font-bold text-lg shadow-md transition-all flex justify-center items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <span x-text="'Pay ₦' + (25000 + deliveryFee).toLocaleString()"></span>
        </button>
        <div class="flex justify-center items-center mt-3 space-x-2">
            <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Secured by</span>
            <!-- Mock Paystack Badge -->
            <div class="font-bold text-gray-600 text-sm tracking-tight">paystack</div>
        </div>
    </div>
</div>

<script>
    function summaryData() {
        // Simple logic to extract LGA from query params and calculate fee
        const urlParams = new URLSearchParams(window.location.search);
        const lgaCode = urlParams.get('lga') || 'Island';

        let fee = 4000;
        let name = "Lagos Island";

        if (lgaCode === 'Mainland') { fee = 2500; name = "Lagos Mainland"; }
        if (lgaCode === 'Outside') { fee = 6000; name = "Outside Lagos"; }

        return {
            deliveryFee: fee,
            lgaName: name,
            payNow() {
                // Simulate payment gateway redirect/modal
                window.location.href = "{{ route('shopsynch.success', $code) }}";
            }
        }
    }
</script>
@endsection