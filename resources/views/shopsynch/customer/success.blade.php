@extends('shopsynch.layouts.app')

@section('content')
<div class="min-h-screen bg-emerald-50 flex flex-col items-center justify-center p-6 text-center -m-4 relative overflow-hidden">

    <!-- Background Confetti (Simulated via CSS) -->
    <div class="absolute inset-0 pointer-events-none opacity-20">
        <div class="absolute top-10 left-10 w-4 h-4 bg-yellow-400 rounded-full"></div>
        <div class="absolute top-20 right-20 w-3 h-3 bg-blue-400 rounded-full"></div>
        <div class="absolute bottom-40 left-20 w-5 h-5 bg-red-400 rounded-full"></div>
        <div class="absolute bottom-20 right-10 w-4 h-4 bg-purple-400 rounded-full"></div>
    </div>

    <!-- Success Icon Container -->
    <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center shadow-lg mb-8 relative z-10 animate-bounce">
        <i class="fa-solid fa-check text-5xl text-primary"></i>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-3 relative z-10">Payment Successful!</h1>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-emerald-100 max-w-sm w-full relative z-10 mb-8">
        <p class="text-gray-600 leading-relaxed mb-4">
            <span class="font-bold text-gray-900">SneakerKings NG</span> has received your order and delivery details.
        </p>

        <div class="border-t border-gray-100 pt-4 mt-2 text-left">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-2">Order Summary</p>
            <div class="flex justify-between items-center mb-1">
                <span class="text-sm font-medium text-gray-700">AirForce 1 - Size 42</span>
                <span class="text-sm font-bold text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between items-center text-xs text-gray-500 mb-3">
                <span>Delivery (Mainland)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between items-center bg-gray-50 p-2 rounded-lg">
                <span class="text-sm font-bold text-gray-700">Total Paid</span>
                <span class="text-base font-bold text-primary">₦27,500</span>
            </div>
        </div>
    </div>

    <a href="https://wa.me/?text=Hi! I just made a payment for my order." class="w-full max-w-sm bg-gray-900 hover:bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-200 text-lg flex items-center justify-center relative z-10">
        Return to WhatsApp Chat <i class="fa-brands fa-whatsapp ml-2 text-xl text-[#25D366]"></i>
    </a>

    <p class="text-xs text-gray-400 mt-6 relative z-10">A receipt has been sent to your WhatsApp automatically.</p>

</div>
@endsection
