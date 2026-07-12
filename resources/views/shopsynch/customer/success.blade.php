@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="flex flex-col h-full bg-white px-6 py-12 text-center justify-between">

    <div class="flex-grow flex flex-col items-center justify-center">
        <!-- Success Animation/Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 relative">
            <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-50"></div>
            <i class="fas fa-check text-5xl text-green-600 relative z-10"></i>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-500 mb-8 max-w-xs mx-auto">
            Jane Doe Enterprises has received your order for <strong>AirForce 1 - Size 42</strong> and your delivery details.
        </p>

        <!-- Receipt Card -->
        <div class="w-full bg-gray-50 rounded-2xl p-6 border border-gray-100 shadow-sm text-left relative overflow-hidden">
            <!-- Receipt zigzag top -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-repeat-x" style="background-image: radial-gradient(circle at 10px 0, transparent 11px, #f9fafb 12px); background-size: 20px 20px; transform: rotate(180deg);"></div>

            <div class="flex justify-between items-center mb-4 pt-2">
                <span class="text-xs text-gray-400 font-bold uppercase tracking-wider">Amount Paid</span>
                <span class="font-bold text-green-600 text-xl">₦27,500</span>
            </div>

            <div class="space-y-3 text-sm text-gray-600 border-t border-dashed border-gray-200 pt-4">
                <div class="flex justify-between">
                    <span>Reference</span>
                    <span class="font-mono text-gray-900">REF_84N2K9L</span>
                </div>
                <div class="flex justify-between">
                    <span>Date</span>
                    <span class="text-gray-900">Today, 2:15 PM</span>
                </div>
                <div class="flex justify-between items-start mt-2">
                    <span>Delivery To</span>
                    <span class="text-gray-900 text-right max-w-[150px]">Samuel Olawale<br>Ikeja, Lagos</span>
                </div>
            </div>
        </div>

        <p class="text-xs text-gray-400 mt-6 flex items-center justify-center">
            <i class="fas fa-envelope mr-1.5"></i> A receipt has been sent to your WhatsApp/Email.
        </p>
    </div>

    <!-- Bottom Actions -->
    <div class="mt-8 space-y-4">
        <a href="https://wa.me/" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white py-4 rounded-xl font-bold text-lg shadow-md transition-colors flex justify-center items-center">
            <i class="fab fa-whatsapp text-2xl mr-2"></i>
            Return to WhatsApp Chat
        </a>
        <div class="text-xs text-gray-400 font-medium">
            Powered by <a href="#" class="text-green-600 hover:underline">ShopSynch</a>
        </div>
    </div>
</div>
@endsection
