@extends('shopsynch.layouts.app')

@section('title', 'Success - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col items-center justify-center p-6 bg-white h-full relative text-center">

    <!-- Success Animation/Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-6 shadow-sm">
        <i class="fa-solid fa-check text-4xl"></i>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-3">Payment Successful!</h1>

    <p class="text-gray-600 mb-8 max-w-xs mx-auto">
        <span class="font-bold text-gray-800">Sarah's Kicks</span> has received your order and delivery details.
    </p>

    <!-- Order Summary Card -->
    <div class="w-full bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-10 text-left shadow-sm">
        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-3">Receipt Summary</p>
        <div class="flex justify-between items-center mb-2">
            <span class="text-gray-700 font-medium">AirForce 1 - Size 42</span>
            <span class="text-gray-900 font-bold">₦25,000</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <span class="text-gray-500 text-sm">Delivery (Lekki)</span>
            <span class="text-gray-700 text-sm">₦4,000</span>
        </div>
        <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
            <span class="text-gray-900 font-bold">Total Paid</span>
            <span class="text-gray-900 font-black">₦29,000</span>
        </div>
    </div>

    <p class="text-xs text-gray-400 mb-4 px-4">
        A copy of this receipt has been sent to your WhatsApp.
    </p>

    <!-- Deep Link to WhatsApp -->
    <a href="#" class="w-full bg-blue-600 text-white font-bold rounded-xl text-lg px-5 py-4 text-center shadow-md hover:bg-blue-700 transition flex items-center justify-center">
        Return to Chat
    </a>

    <div class="mt-8">
        <span class="text-xs text-gray-400 font-medium">Powered by <span class="font-bold text-gray-500">ShopSynch</span></span>
    </div>

</div>
@endsection