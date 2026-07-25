@extends('shopsynch.layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-white">
    <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
        <!-- Success Animation/Icon -->
        <div class="w-24 h-24 bg-green-100 rounded-full flex justify-center items-center mb-8 shadow-inner">
            <div class="w-16 h-16 bg-green-500 rounded-full flex justify-center items-center shadow-lg transform hover:scale-110 transition-transform duration-300">
                <i class="fas fa-check text-4xl text-white"></i>
            </div>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-4">Payment Successful!</h1>

        <p class="text-gray-600 text-lg mb-8 leading-relaxed">
            <span class="font-bold text-gray-800">Chukwuemeka Store</span> has received your order and delivery details.
        </p>

        <div class="bg-gray-50 p-6 rounded-2xl w-full border border-gray-100 mb-8 text-left space-y-3">
             <div class="flex justify-between border-b border-gray-200 pb-3">
                <span class="text-gray-500">Order ID</span>
                <span class="font-bold text-gray-800">#ORD-8372</span>
            </div>
            <div class="flex justify-between border-b border-gray-200 pb-3 pt-1">
                <span class="text-gray-500">Amount Paid</span>
                <span class="font-bold text-green-600">₦47,500</span>
            </div>
            <div class="pt-1 text-center">
                <p class="text-xs text-gray-500 italic mt-2">A receipt has been sent to your WhatsApp.</p>
            </div>
        </div>

        <button onclick="window.location.href='https://wa.me'" class="w-full py-4 bg-[#25D366] hover:bg-[#20bd5a] text-white rounded-xl font-bold text-lg shadow-lg flex justify-center items-center transition-colors">
            <i class="fab fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </button>

        <a href="#" class="mt-6 text-sm text-gray-400 hover:text-gray-600 font-medium">Download PDF Receipt</a>
    </div>
</div>
@endsection
