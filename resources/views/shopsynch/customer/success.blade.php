@extends('shopsynch.layouts.app')

@section('title', 'Payment Successful')

@section('content')
    <div class="flex-grow flex flex-col bg-white overflow-hidden justify-center items-center p-6 text-center" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">

        <!-- Confetti/Celebration Container -->
        <div class="relative w-32 h-32 mb-8">
            <!-- Animated rings -->
            <div class="absolute inset-0 bg-green-100 rounded-full scale-0 transition-transform duration-700 ease-out" :class="show ? 'scale-150 opacity-0' : ''"></div>
            <div class="absolute inset-0 bg-green-50 rounded-full scale-0 transition-transform duration-1000 delay-150 ease-out" :class="show ? 'scale-150 opacity-0' : ''"></div>

            <!-- Main checkmark icon -->
            <div class="absolute inset-0 bg-[#25D366] text-white rounded-full flex items-center justify-center transform scale-0 transition-transform duration-500 ease-out shadow-xl" :class="show ? 'scale-100' : ''">
                <i class="fas fa-check text-5xl"></i>
            </div>
        </div>

        <h1 class="text-2xl font-black text-gray-900 mb-2 transform translate-y-4 opacity-0 transition-all duration-500 delay-300" :class="show ? 'translate-y-0 opacity-100' : ''">
            Payment Successful!
        </h1>

        <p class="text-gray-500 mb-8 transform translate-y-4 opacity-0 transition-all duration-500 delay-400" :class="show ? 'translate-y-0 opacity-100' : ''">
            <span class="font-bold text-gray-900">SneakerHub Lagos</span> has received your order and delivery details. We've sent a receipt to your WhatsApp.
        </p>

        <!-- Receipt Summary -->
        <div class="w-full bg-gray-50 rounded-xl p-4 border border-gray-100 mb-8 transform translate-y-4 opacity-0 transition-all duration-500 delay-500 text-left" :class="show ? 'translate-y-0 opacity-100' : ''">
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs text-gray-500">Amount Paid</span>
                <span class="font-bold text-gray-900">₦47,500</span>
            </div>
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs text-gray-500">Order Ref</span>
                <span class="font-mono text-xs text-gray-900">SH-849201</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-xs text-gray-500">Status</span>
                <span class="text-xs font-bold text-green-600 flex items-center gap-1"><i class="fas fa-shield-check"></i> Secured</span>
            </div>
        </div>

        <!-- Action Button -->
        <div class="w-full transform translate-y-4 opacity-0 transition-all duration-500 delay-600" :class="show ? 'translate-y-0 opacity-100' : ''">
            <a href="https://wa.me/" class="block w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-600 transition flex justify-center items-center gap-2 text-lg">
                <i class="fab fa-whatsapp text-xl"></i> Return to Chat
            </a>

            <a href="#" class="block w-full mt-4 text-sm font-bold text-gray-500 hover:text-gray-900 transition">
                Download Receipt
            </a>
        </div>

    </div>
@endsection