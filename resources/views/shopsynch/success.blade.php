@extends('shopsynch.layout')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="flex flex-col h-full bg-white justify-center items-center p-6 text-center">

    <!-- Animated Checkmark (using Alpine transition for simple effect) -->
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" class="mb-8">
        <div x-show="show"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 transform scale-50"
             x-transition:enter-end="opacity-100 transform scale-100"
             class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 relative">
            <i class="fas fa-check text-4xl text-green-500 z-10"></i>
            <!-- Pulse ring -->
            <div class="absolute inset-0 rounded-full bg-green-200 animate-ping opacity-75"></div>
        </div>
    </div>

    <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h1>

    <p class="text-gray-600 mb-8 max-w-xs mx-auto">
        <strong>John Doe Merchants</strong> has received your order and delivery details.
    </p>

    <!-- Receipt Details -->
    <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 w-full max-w-sm mb-10 text-left space-y-3 shadow-sm">
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900">₦26,500</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Order Ref</span>
            <span class="font-bold text-gray-900">#ORD-{{ strtoupper(substr($linkId ?? 'demo', 0, 6)) }}</span>
        </div>
        <div class="pt-3 border-t border-gray-200 mt-2 text-xs text-center text-gray-500">
            A receipt has been sent to your WhatsApp.
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full max-w-sm space-y-4">
        <!-- Mock Deep Link back to WhatsApp -->
        <a href="https://wa.me/" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none transition-colors">
            <i class="fab fa-whatsapp text-xl mr-2"></i> Return to Chat
        </a>

        <p class="text-xs text-gray-400 mt-6 flex items-center justify-center space-x-1">
            <i class="fas fa-lock"></i>
            <span>Processed securely by Paystack & ShopSynch</span>
        </p>
    </div>

</div>
@endsection