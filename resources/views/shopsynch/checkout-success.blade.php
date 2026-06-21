@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Payment Successful')

@section('content')
<div class="h-full flex flex-col bg-gray-50 p-6 items-center justify-center text-center">

    <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center text-5xl mb-6 shadow-sm border-4 border-white animate-[bounce_1s_ease-in-out]">
        <i class="fas fa-check"></i>
    </div>

    <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h1>

    <p class="text-gray-600 mb-8 max-w-xs mx-auto">
        <strong>Ade's Kicks</strong> has received your order and delivery details.
    </p>

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 w-full mb-8">
        <p class="text-xs text-gray-500 mb-1">Amount Paid</p>
        <p class="text-2xl font-bold text-gray-900">₦27,500</p>
        <div class="border-t border-gray-100 mt-3 pt-3 flex justify-between text-sm">
            <span class="text-gray-500">Order ID</span>
            <span class="font-medium text-gray-900">#ORD-124</span>
        </div>
    </div>

    <div class="w-full space-y-3">
        <a href="https://wa.me/" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 flex items-center justify-center gap-2">
            <i class="fab fa-whatsapp text-lg"></i> Return to Chat
        </a>
        <p class="text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">
            <i class="fas fa-shield-alt"></i> Secured by ShopSynch
        </p>
    </div>
</div>
@endsection
