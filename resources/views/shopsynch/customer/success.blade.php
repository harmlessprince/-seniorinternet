@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col items-center justify-center bg-gray-50 p-6 text-center">

    <!-- Animated Checkmark -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 relative">
        <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
        <i class="fas fa-check text-4xl text-primary relative z-10"></i>
    </div>

    <h1 class="text-3xl font-black text-gray-900 mb-2 tracking-tight">Payment Successful!</h1>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mt-4 mb-8 w-full">
        <p class="text-sm text-gray-600 leading-relaxed mb-4">
            <span class="font-bold text-gray-900">Emeka's Store</span> has received your order and delivery details.
        </p>

        <div class="border-t border-gray-100 pt-4 flex justify-between items-center text-sm">
            <span class="text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900 text-lg">₦47,500</span>
        </div>
    </div>

    <!-- Contextual Info -->
    <p class="text-xs text-gray-500 mb-8 max-w-xs mx-auto">
        A receipt has been sent to your email and via WhatsApp.
    </p>

    <!-- Action Buttons -->
    <div class="w-full space-y-3 mt-auto">
        <a href="https://wa.me/2348012345678" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl text-lg flex justify-center items-center space-x-2 transition-colors shadow-lg shadow-green-500/20 active:scale-95">
            <i class="fab fa-whatsapp text-xl"></i>
            <span>Return to Chat</span>
        </a>

        <div class="pt-4 flex justify-center items-center opacity-50">
            <i class="fas fa-bolt text-[10px] text-gray-400 mr-1"></i>
            <span class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase">Powered by ShopSynch</span>
        </div>
    </div>
</div>
@endsection
