@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="h-screen flex flex-col items-center justify-center p-6 bg-gradient-to-b from-green-50 to-white text-center">

    <!-- Success Animation / Icon -->
    <div class="mb-8 relative">
        <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
        <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center relative z-10 shadow-xl shadow-green-500/30">
            <i class="fa-solid fa-check text-5xl text-white"></i>
        </div>
    </div>

    <!-- Message -->
    <h1 class="text-3xl font-black text-gray-900 mb-2">Payment Successful!</h1>
    <p class="text-gray-600 mb-8 max-w-[280px]">
        <span class="font-bold text-gray-800">SneakerHead NG</span> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 w-full mb-10 text-left">
        <div class="flex justify-between items-center mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase">Amount Paid</span>
            <span class="font-bold text-green-600 text-lg">₦27,500</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <span class="text-xs font-bold text-gray-400 uppercase">Order Ref</span>
            <span class="font-bold text-gray-800 text-sm">#8924</span>
        </div>
        <hr class="border-gray-100 my-3">
        <p class="text-xs text-center text-gray-500">
            A receipt has been sent to your WhatsApp.
        </p>
    </div>

    <!-- Action -->
    <a href="https://wa.me/2348012345678" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-transform active:scale-95 text-lg flex items-center justify-center gap-2">
        <i class="fa-brands fa-whatsapp text-2xl"></i> Return to Chat
    </a>

    <div class="mt-8 text-xs text-gray-400 font-medium flex items-center gap-1">
        <i class="fa-solid fa-lock"></i> Secured by ShopSynch
    </div>
</div>
@endsection