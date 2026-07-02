@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="h-screen flex flex-col bg-white">

    <div class="flex-grow flex flex-col items-center justify-center p-6 text-center">

        <!-- Celebratory Animation / Icon -->
        <div class="relative mb-8">
            <div class="absolute inset-0 bg-green-100 rounded-full scale-150 animate-pulse"></div>
            <div class="w-24 h-24 bg-green-500 text-white rounded-full flex items-center justify-center relative z-10 shadow-lg border-4 border-white">
                <i class="fa-solid fa-check text-5xl"></i>
            </div>
        </div>

        <h1 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">Payment Successful!</h1>

        <div class="bg-gray-50 rounded-2xl p-5 mb-8 w-full border border-gray-100">
            <p class="text-gray-600 mb-2 leading-relaxed">
                <span class="font-bold text-gray-900">Chukwudi Stores</span> has received your order and delivery details.
            </p>
            <p class="text-sm text-gray-500">
                A receipt has been sent to your email and WhatsApp.
            </p>
        </div>

        <!-- Order Summary Snapshot -->
        <div class="w-full bg-white border border-gray-200 rounded-xl p-4 text-left mb-8 shadow-sm">
            <div class="flex justify-between items-center mb-2 pb-2 border-b border-gray-100">
                <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Amount Paid</span>
                <span class="font-bold text-green-600 text-lg">₦29,000</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Order Reference</span>
                <span class="font-mono text-gray-900 font-bold text-sm">#ORD-1092</span>
            </div>
        </div>

    </div>

    <!-- Action -->
    <div class="p-6 mt-auto">
        <a href="https://wa.me/" class="w-full bg-[#25D366] hover:bg-[#1da851] text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
            <i class="fa-brands fa-whatsapp text-2xl mr-3"></i> Return to Chat
        </a>
    </div>

</div>
@endsection
