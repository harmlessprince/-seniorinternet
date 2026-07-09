@extends('shopsynch.layout')

@section('title', 'Payment Successful')

@section('header')
    <!-- Minimal header -->
    <div class="flex items-center mx-auto">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-2">S</div>
        <span class="font-bold text-gray-800">SneakerHub NG</span>
    </div>
@endsection

@section('content')
<div class="p-6 flex flex-col items-center justify-center min-h-[70vh] text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">

    <!-- Animated Checkmark -->
    <div class="mb-6 transform transition-all duration-700 ease-out" :class="show ? 'scale-100 opacity-100' : 'scale-50 opacity-0'">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto border-4 border-green-500">
            <i class="fa-solid fa-check text-5xl text-green-500"></i>
        </div>
    </div>

    <!-- Success Message -->
    <div class="transform transition-all duration-700 delay-150 ease-out" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 text-lg mb-8">SneakerHub NG has received your order and delivery details. Your receipt has been sent via WhatsApp.</p>
    </div>

    <!-- Order Summary Brief -->
    <div class="bg-gray-50 rounded-xl p-4 w-full border border-gray-200 mb-8 transform transition-all duration-700 delay-300 ease-out" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
        <p class="text-sm text-gray-500 mb-1">Order Total</p>
        <p class="text-2xl font-bold text-gray-900 mb-3">₦47,500</p>
        <p class="text-xs text-gray-500">Order ID: #ORD-{{ 8492 + $id }}</p>
    </div>

    <!-- Action Button -->
    <div class="w-full transform transition-all duration-700 delay-500 ease-out" :class="show ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'">
        <!-- Deep link to WhatsApp (fallback to just wa.me if specific chat isn't known in MVP) -->
        <a href="https://wa.me/" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg flex items-center justify-center mb-4">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </a>
        <a href="#" class="text-gray-500 hover:text-gray-700 text-sm font-medium">Download Receipt</a>
    </div>

</div>
@endsection
