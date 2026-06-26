@extends('shopsynch.layout')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center p-6 text-center">

    <!-- Success Animation / Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 relative">
        <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-20"></div>
        <i class="fas fa-check text-5xl text-green-600 z-10"></i>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h1>

    <p class="text-gray-600 mb-8 text-lg px-4 leading-relaxed">
        <strong class="text-gray-900">SneakerHouse NG</strong> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-10 text-left">
        <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-50">
            <span class="text-gray-500 text-sm">Amount Paid</span>
            <span class="font-bold text-xl text-gray-900">₦47,500</span>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Item</span>
                <span class="font-semibold">AirForce 1 - Size 42</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Reference</span>
                <span class="font-mono text-gray-900">REF-98765432</span>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-4">
        <!-- Return to WhatsApp Deep Link (Simulated) -->
        <a href="#" onclick="alert('In production, this deep links back to the WhatsApp chat.')" class="w-full bg-[#25D366] hover:bg-[#1ebe5d] py-4 rounded-xl text-white font-bold text-lg shadow-md transition-colors flex justify-center items-center space-x-2 block">
            <i class="fab fa-whatsapp text-2xl"></i>
            <span>Return to Chat</span>
        </a>

        <p class="text-xs text-gray-400 mt-4">
            A receipt has been sent to your WhatsApp.
        </p>
    </div>

    <!-- Powered By -->
    <div class="mt-auto pt-10 pb-4">
        <p class="text-xs text-gray-400 font-semibold flex items-center justify-center space-x-1">
            <span>Powered by</span>
            <span class="text-gray-900">ShopSynch</span>
        </p>
    </div>
</div>
@endsection