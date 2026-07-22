@extends('shopsynch.layout')

@section('title', 'Payment Successful')

@section('content')
<div class="flex-grow flex flex-col items-center justify-center p-6 bg-gray-50 h-full min-h-screen">

    <div class="bg-white p-8 rounded-3xl shadow-xl w-full text-center relative overflow-hidden border border-gray-100">
        <!-- Confetti effect base -->
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-green-400 to-primary"></div>

        <!-- Success Icon -->
        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6 relative">
            <!-- Pulsing ring -->
            <div class="absolute inset-0 rounded-full border-4 border-green-200 animate-ping opacity-50"></div>
            <i class="fas fa-check text-5xl text-primary relative z-10"></i>
        </div>

        <h2 class="text-3xl font-black text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 mb-8 leading-relaxed">
            <strong class="text-gray-900">John's Denim Store</strong> has received your order and delivery details.
        </p>

        <!-- Receipt Summary Box -->
        <div class="bg-gray-50 rounded-xl p-4 mb-8 text-left border border-gray-100">
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs text-gray-500 uppercase font-bold">Amount Paid</span>
                <span class="font-black text-gray-900">₦27,500</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500 uppercase font-bold">Reference</span>
                <span class="font-mono text-xs text-gray-700 bg-gray-200 px-2 py-1 rounded">SHP-847291A</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            <a href="https://wa.me/" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-md text-base font-bold text-white bg-[#25D366] hover:bg-[#20bd5a] transition-transform active:scale-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                <i class="fab fa-whatsapp text-2xl mr-3"></i> Return to WhatsApp
            </a>

            <p class="text-xs text-gray-400 pt-2 flex items-center justify-center">
                <i class="fas fa-info-circle mr-1"></i> A receipt has been sent to your WhatsApp.
            </p>
        </div>
    </div>

    <div class="mt-8 text-center text-xs text-gray-400 font-medium">
        Powered by <strong class="text-gray-900">ShopSynch</strong>
    </div>
</div>
@endsection
