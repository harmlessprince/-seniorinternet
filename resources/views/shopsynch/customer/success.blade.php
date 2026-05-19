@extends('shopsynch.layout')

@section('title', 'Payment Successful')

@section('content')
<div class="h-full flex flex-col items-center justify-center pt-10 pb-20 px-4">

    <!-- Celebratory Animation / Icon -->
    <div class="relative w-24 h-24 mb-8">
        <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
        <div class="relative w-full h-full bg-green-500 rounded-full flex items-center justify-center shadow-lg border-4 border-white">
            <i class="fa-solid fa-check text-4xl text-white"></i>
        </div>
    </div>

    <!-- Success Message -->
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-base text-gray-600">
            <strong>Chuks Enterprises</strong> has received your order for <span class="font-semibold text-gray-800">AirForce 1 - Size 42</span>.
        </p>
    </div>

    <!-- Receipt Details (Simplified) -->
    <div class="bg-white w-full rounded-2xl shadow-sm border border-gray-100 p-5 mb-8">
        <div class="flex justify-between items-center py-2 border-b border-gray-50">
            <span class="text-sm text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-800">₦ 32,500</span>
        </div>
        <div class="flex justify-between items-center py-2 border-b border-gray-50">
            <span class="text-sm text-gray-500">Ref Number</span>
            <span class="font-mono text-xs text-gray-800">TXN_987654321</span>
        </div>
        <div class="py-2 text-center mt-2">
            <p class="text-xs text-gray-500">
                A receipt has been sent to your WhatsApp.
            </p>
        </div>
    </div>

    <!-- Action Button -->
    <div class="w-full">
        <button type="button" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#25D366] transition-colors">
            <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Return to Chat
        </button>
    </div>

</div>
@endsection
