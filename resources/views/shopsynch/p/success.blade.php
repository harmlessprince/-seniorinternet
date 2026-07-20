@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 items-center justify-center text-center bg-white min-h-screen">

    <!-- Success Animation/Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 relative">
        <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
        <i class="fas fa-check text-5xl text-green-500 relative z-10"></i>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h1>

    <p class="text-gray-600 mb-8 text-lg px-4 leading-relaxed">
        <span class="font-bold text-gray-900">Emeka's Kicks</span> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-gray-50 border border-gray-200 rounded-xl p-5 mb-8 text-left shadow-sm">
        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900">₦47,500</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Reference</span>
            <span class="font-mono text-xs text-gray-900 bg-gray-200 px-2 py-1 rounded">REF-8X9P2Q</span>
        </div>
        <div class="border-t border-gray-200 pt-3 mt-3">
            <p class="text-xs text-gray-500 text-center">A receipt has been sent to your email.</p>
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full mt-auto mb-8">
        <button onclick="window.location.href='https://wa.me/'" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-green-500 hover:bg-green-600 focus:outline-none transition-transform transform active:scale-95 mb-4">
            <i class="fab fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </button>

        <p class="text-xs text-gray-400 mt-4 flex items-center justify-center">
            Powered by <i class="fas fa-bolt text-blue-500 mx-1"></i> ShopSynch
        </p>
    </div>
</div>
@endsection