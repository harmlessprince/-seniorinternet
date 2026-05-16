@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
    <a href="{{ route('customer.product') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="font-bold text-xl text-gray-900">Order Summary</h1>
</header>

<div class="flex-1 overflow-y-auto pb-32 p-6 space-y-6 bg-gray-50">

    <!-- Cost Breakdown -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="space-y-4">
            <div class="flex justify-between items-center text-gray-600">
                <span>Subtotal (1 item)</span>
                <span class="font-medium">₦35,000</span>
            </div>

            <div class="flex justify-between items-center text-gray-600">
                <div class="flex items-center">
                    <span>Delivery Fee</span>
                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                        Lagos - Surulere
                    </span>
                </div>
                <span class="font-medium">₦2,500</span>
            </div>

            <div class="border-t border-gray-100 pt-4 mt-2">
                <div class="flex justify-between items-center">
                    <span class="text-lg font-bold text-gray-900">Total to Pay</span>
                    <span class="text-2xl font-extrabold text-green-600">₦37,500</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Review -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-3">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <div>
                <p class="text-sm font-medium text-gray-900">Toluwani Ojo</p>
                <p class="text-sm text-gray-500">08012345678</p>
            </div>
        </div>
        <hr class="border-gray-50">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <div>
                <p class="text-sm font-medium text-gray-900">14 Bode Thomas Street</p>
                <p class="text-sm text-gray-500">Surulere, Lagos</p>
            </div>
        </div>
    </div>

    <!-- Trust Markers -->
    <div class="flex flex-col items-center justify-center space-y-2 text-center mt-8">
        <div class="flex items-center space-x-2 text-sm text-gray-500">
            <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            <span>Payments are secure and encrypted</span>
        </div>
        <p class="text-xs text-gray-400">Powered by <span class="font-bold text-gray-500">ShopSynch</span> & <span class="font-bold text-blue-500">Paystack</span></p>
    </div>
</div>

<!-- Floating Action Button -->
<div class="fixed bottom-0 left-1/2 transform -translate-x-1/2 w-full max-w-md p-4 bg-white border-t border-gray-100 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] z-20">
    <form action="{{ route('customer.success') }}" method="GET">
        <button type="submit" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-green-600 hover:bg-green-700 transition-colors">
            Pay ₦37,500 Now
        </button>
    </form>
</div>
@endsection
