@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative bg-green-50 justify-center items-center px-6">

    <div class="bg-white p-8 rounded-3xl shadow-xl w-full text-center relative overflow-hidden">

        <!-- Confetti / Success Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 relative">
            <!-- Ping animation behind -->
            <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
            <i class="fas fa-check text-5xl text-green-500 relative z-10"></i>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>
        <p class="text-gray-600 mb-8">
            <span class="font-semibold text-gray-800">Oluwaseun's Store</span> has received your order and delivery details.
        </p>

        <!-- Receipt Summary Mini -->
        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 mb-8 text-left">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-500">Amount Paid</span>
                <span class="font-bold text-gray-900">₦45,000</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Reference</span>
                <span class="font-mono text-gray-900">REF_7382910</span>
            </div>
        </div>

        <!-- Return to Chat -->
        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-semibold py-4 rounded-xl shadow-md hover:bg-[#1EBE5D] transition-all flex justify-center items-center">
            <i class="fab fa-whatsapp text-xl mr-2"></i> Return to Chat
        </a>
    </div>

    <!-- Power By -->
    <div class="mt-8 text-center">
        <p class="text-xs text-gray-400 font-medium">Powered by <span class="font-bold text-gray-500">ShopSynch</span></p>
    </div>

</div>
@endsection