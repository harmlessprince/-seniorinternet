@extends('shopsynch.layouts.main')

@section('title', 'Payment Successful')

@section('main-classes', 'p-0 flex items-center justify-center min-h-screen')

@section('content')
<div class="w-full px-6 py-12 flex flex-col items-center justify-center text-center">

    <!-- Celebratory Checkmark -->
    <div class="relative w-24 h-24 mb-8">
        <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
        <div class="relative w-full h-full bg-green-500 rounded-full flex items-center justify-center shadow-lg border-4 border-white z-10">
            <i class="fa-solid fa-check text-4xl text-white"></i>
        </div>
    </div>

    <h1 class="text-3xl font-extrabold text-gray-900 mb-3 tracking-tight">Payment Successful!</h1>

    <p class="text-gray-500 text-base mb-8 max-w-[280px] mx-auto leading-relaxed">
        <strong>Chukwuemeka Store</strong> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-8 text-left">
        <div class="flex justify-between items-center border-b border-gray-50 pb-3 mb-3">
            <span class="text-xs text-gray-500 uppercase font-bold tracking-wider">Amount Paid</span>
            <span class="font-bold text-gray-900">₦ 37,500</span>
        </div>

        <div class="flex items-start space-x-3 text-sm">
            <i class="fa-solid fa-bag-shopping text-gray-400 mt-0.5"></i>
            <div>
                <p class="font-medium text-gray-900">Nike Air Force 1 - Size 42 (x1)</p>
                <p class="text-xs text-gray-500 mt-1">Order #ORD-8A9B2C</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-3">
        <a href="https://wa.me/2348000000000" class="block w-full text-white bg-[#25D366] hover:bg-[#20bd5a] focus:ring-4 focus:ring-green-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95 flex items-center justify-center space-x-2">
            <i class="fa-brands fa-whatsapp text-xl"></i>
            <span>Return to Chat</span>
        </a>

        <p class="text-xs text-gray-400 mt-4 text-center">
            A receipt has been sent to your email (if provided).
        </p>
    </div>

</div>
@endsection
