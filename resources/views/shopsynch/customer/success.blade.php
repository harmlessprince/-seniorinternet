@extends('shopsynch.layouts.app')

@section('title', 'Payment Successful - ShopSynch')

@section('content')
<div class="h-full flex flex-col items-center justify-center bg-green-50 p-6 relative">

    <!-- Background Confetti Mock -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-50">
        <div class="absolute top-10 left-10 w-3 h-3 bg-green-400 rounded-full"></div>
        <div class="absolute top-20 right-20 w-4 h-4 bg-yellow-400 rotate-45"></div>
        <div class="absolute bottom-40 left-20 w-3 h-3 bg-blue-400 rounded-full"></div>
        <div class="absolute top-40 right-10 w-2 h-2 bg-pink-400 rounded-full"></div>
    </div>

    <!-- Success Content -->
    <div class="bg-white p-8 rounded-3xl shadow-xl w-full text-center relative z-10 border border-green-100">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 relative">
            <!-- Pulsing ring -->
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
            <svg class="w-12 h-12 text-green-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h1 class="text-2xl font-black text-gray-900 mb-2">Payment Successful!</h1>

        <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-100">
            <p class="text-gray-600 text-sm leading-relaxed">
                <span class="font-bold text-gray-900">John's Store</span> has received your order and delivery details for <span class="font-medium text-gray-800">AirForce 1 - Size 42</span>.
            </p>
        </div>

        <div class="text-left bg-white border border-gray-100 rounded-xl p-4 mb-8 shadow-sm">
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-2">Transaction Details</p>
            <div class="flex justify-between items-center mb-1">
                <span class="text-sm text-gray-500">Amount Paid</span>
                <span class="text-sm font-bold text-gray-900">₦27,500</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-500">Ref ID</span>
                <span class="text-sm font-mono text-gray-700">TXN-849201</span>
            </div>
        </div>

        <!-- Return Action -->
        <a href="#" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center transition mb-3">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.347-.272.271-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Return to WhatsApp
        </a>

        <p class="text-[10px] text-gray-400">A receipt has been sent to your email and WhatsApp.</p>
    </div>
</div>
@endsection
