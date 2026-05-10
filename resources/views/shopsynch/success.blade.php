@extends('layouts.shopsynch')

@section('content')
<div class="h-full min-h-screen flex flex-col justify-between bg-white px-6 py-12">

    <div class="flex-grow flex flex-col items-center justify-center text-center">
        <!-- Success Animation/Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 relative">
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
            <i class="fa-solid fa-check text-5xl text-green-600 relative z-10"></i>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h1>
        <p class="text-gray-500 mb-8 max-w-xs mx-auto">
            ShoeHub NG has received your order and delivery details.
        </p>

        <!-- Receipt Details -->
        <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 w-full text-left space-y-3 mb-8">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Order Ref</span>
                <span class="font-medium text-gray-900">#ORD-{{ rand(1000, 9999) }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Item</span>
                <span class="font-medium text-gray-900">AirForce 1 - Size 42</span>
            </div>
            <div class="flex justify-between text-sm border-t border-gray-200 pt-3">
                <span class="text-gray-500">Amount Paid</span>
                <span class="font-bold text-green-600">₦27,500</span>
            </div>
        </div>

        <p class="text-xs text-gray-400">
            A receipt has been sent to your WhatsApp number.
        </p>
    </div>

    <!-- Bottom Action -->
    <div class="pt-6 pb-safe" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
        <a href="https://wa.me/2348012345678" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-[#25D366] hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
            <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Return to Chat
        </a>
    </div>

</div>
@endsection
