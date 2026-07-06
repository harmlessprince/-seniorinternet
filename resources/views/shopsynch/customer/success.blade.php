@extends('shopsynch.layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="flex-grow flex flex-col items-center justify-center p-6 bg-white">
    <!-- Success Animation/Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 animate-bounce">
        <i class="fa-solid fa-check text-5xl text-green-500"></i>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-4 text-center">Payment Successful!</h1>

    <p class="text-center text-gray-600 mb-8 leading-relaxed">
        <strong>John's Kicks</strong> has received your order and delivery details. We've sent a receipt to your WhatsApp/Email.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-8 shadow-sm">
        <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-3">
            <span class="text-gray-500 text-sm">Amount Paid</span>
            <span class="font-bold text-lg text-gray-900">₦27,500</span>
        </div>
        <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-3">
            <span class="text-gray-500 text-sm">Reference</span>
            <span class="font-mono text-gray-900">#TRX-839201</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-gray-500 text-sm">Item</span>
            <span class="font-medium text-gray-900">AirForce 1 - Size 42 (x1)</span>
        </div>
    </div>

    <!-- Action -->
    <button class="w-full bg-[#25D366] text-white font-bold text-lg py-4 rounded-xl shadow-md hover:bg-green-600 transition flex justify-center items-center">
        <i class="fa-brands fa-whatsapp mr-2 text-2xl"></i> Return to Chat
    </button>
</div>
@endsection
