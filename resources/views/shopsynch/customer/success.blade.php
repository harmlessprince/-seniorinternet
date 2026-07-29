@extends('shopsynch.layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="flex-1 flex flex-col items-center justify-center p-6 bg-white">

    <!-- Animated Checkmark Container -->
    <div class="mb-8 relative" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
        <div class="absolute inset-0 bg-green-100 rounded-full scale-0 transition-transform duration-500 ease-out"
             :class="show ? 'scale-150 opacity-0' : ''"></div>
        <div class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center text-white relative z-10 shadow-lg transform scale-0 transition-transform duration-500 ease-out delay-100"
             :class="show ? 'scale-100' : ''">
            <i class="fa-solid fa-check text-4xl"></i>
        </div>
    </div>

    <!-- Success Message -->
    <div class="text-center mb-10 opacity-0 transition-opacity duration-700 ease-out delay-300"
         x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)"
         :class="show ? 'opacity-100' : ''">
        <h1 class="text-2xl font-bold text-gray-900 mb-3">Payment Successful!</h1>
        <p class="text-gray-500 text-base leading-relaxed px-4">
            <span class="font-semibold text-gray-700">Vendor Name</span> has received your order and delivery details.
        </p>
    </div>

    <!-- Receipt Info -->
    <div class="bg-gray-50 rounded-2xl p-5 w-full border border-gray-100 mb-10 opacity-0 transition-opacity duration-700 ease-out delay-500"
         x-data="{ show: false }" x-init="setTimeout(() => show = true, 500)"
         :class="show ? 'opacity-100' : ''">
        <div class="flex justify-between items-center mb-3 text-sm">
            <span class="text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900">₦27,500</span>
        </div>
        <div class="flex justify-between items-center mb-3 text-sm">
            <span class="text-gray-500">Order Ref</span>
            <span class="font-medium text-gray-700">ORD-{{ rand(1000, 9999) }}</span>
        </div>
        <hr class="border-gray-200 my-3">
        <div class="flex items-start text-xs text-gray-500 mt-2">
            <i class="fa-solid fa-circle-info text-blue-500 mt-0.5 mr-2"></i>
            <p>A receipt has been sent to your WhatsApp number.</p>
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full opacity-0 transition-opacity duration-700 ease-out delay-700 mt-auto pb-6"
         x-data="{ show: false }" x-init="setTimeout(() => show = true, 700)"
         :class="show ? 'opacity-100' : ''">

        <button onclick="window.location.href='https://wa.me'" class="w-full bg-[#25D366] hover:bg-[#20bd5a] text-white font-semibold rounded-xl text-lg px-5 py-4 text-center transition-colors shadow-md flex items-center justify-center mb-4">
            <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Return to Chat
        </button>

        <p class="text-center text-xs text-gray-400">
            Powered by <span class="font-semibold text-gray-500">ShopSynch</span>
        </p>
    </div>
</div>
@endsection
