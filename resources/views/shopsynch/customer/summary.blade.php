@extends('shopsynch.layout')

@section('title', 'Payment Summary')

@section('content')
<div class="h-full bg-gray-50 flex flex-col">
    <header class="p-6 border-b border-gray-200 bg-white flex items-center">
        <a href="javascript:history.back()" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Payment Summary</h1>
    </header>

    <main class="flex-1 p-6 overflow-y-auto">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Cost Breakdown</h2>

            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-600">AirForce 1 - Size 42</span>
                <span class="font-medium text-gray-900">₦35,000</span>
            </div>

            <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                <span class="text-gray-600">Delivery Fee (Lagos Mainland)</span>
                <span class="font-medium text-gray-900">₦2,500</span>
            </div>

            <div class="flex justify-between items-center">
                <span class="text-lg font-bold text-gray-900">Total to Pay</span>
                <span class="text-2xl font-black text-green-600">₦37,500</span>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl flex items-start">
            <svg class="w-6 h-6 text-blue-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-blue-800 font-medium">Your payment is held securely until the merchant confirms your order.</p>
        </div>
    </main>

    <div class="p-6 bg-white border-t border-gray-200">
        <a href="/shopsynch/p/xyz123/success" class="flex items-center justify-center w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-xl shadow-lg text-xl transition duration-150">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            Pay ₦37,500 Now
        </a>
        <div class="flex justify-center mt-4 space-x-2">
             <!-- Mock Payment Badges -->
             <div class="h-6 w-10 bg-gray-200 rounded"></div>
             <div class="h-6 w-10 bg-gray-200 rounded"></div>
             <div class="h-6 w-10 bg-gray-200 rounded"></div>
        </div>
    </div>
</div>
@endsection
