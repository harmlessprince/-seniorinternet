@extends('shopsynch.layouts.app')

@section('content')
<div class="h-full bg-white flex flex-col justify-center items-center px-6 pb-24 pt-12">

    <!-- Success Animation / Graphic -->
    <div class="relative w-24 h-24 mb-8">
        <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
        <div class="relative w-full h-full bg-green-500 rounded-full flex items-center justify-center shadow-lg border-4 border-white z-10">
            <i class="fas fa-check text-4xl text-white"></i>
        </div>
    </div>

    <!-- Success Message -->
    <h1 class="text-3xl font-black text-gray-900 mb-3 text-center tracking-tight">Payment Successful!</h1>

    <p class="text-gray-600 text-center mb-8 leading-relaxed">
        We've received your payment of <span class="font-bold text-gray-900">₦47,500</span>.
        <span class="font-bold text-gray-900">JD Sneakers</span> has been notified and is preparing your order for delivery.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-8 shadow-sm">
        <div class="flex items-center mb-4 pb-4 border-b border-gray-200">
            <div class="w-10 h-10 bg-gray-200 rounded-lg flex items-center justify-center text-gray-500 mr-3">
                <i class="fas fa-receipt"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Receipt Number</p>
                <p class="font-bold text-gray-900">TX-REF-893247</p>
            </div>
        </div>

        <p class="text-sm text-gray-500 text-center mb-3">A digital receipt has been sent to your WhatsApp.</p>

        <!-- Action Button -->
        <a
            href="https://wa.me/?text=Hi%20JD%20Sneakers!%20I%20just%20paid%20for%20my%20order.%20Ref:%20TX-REF-893247"
            target="_blank"
            class="w-full bg-[#25D366] text-white font-medium rounded-xl text-lg px-5 py-4 text-center flex justify-center items-center shadow-md hover:bg-[#20bd5a] transition"
        >
            <i class="fab fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </a>
    </div>

    <!-- Secure Footer -->
    <div class="mt-auto text-center flex flex-col items-center justify-center space-y-1 text-gray-400 text-xs">
        <div class="flex items-center space-x-1">
            <i class="fas fa-lock"></i>
            <span>Secured by Paystack</span>
        </div>
        <p>Powered by <span class="font-bold text-gray-500">ShopSynch</span></p>
    </div>

</div>
@endsection
