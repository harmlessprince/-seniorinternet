@extends('shopsynch.layout')

@section('title', 'Payment Successful')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col justify-center px-6 py-12">
    <div class="bg-white p-8 rounded-3xl shadow-xl text-center max-w-sm mx-auto w-full">

        <!-- Celebratory Animation / Icon -->
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner relative">
            <svg class="w-12 h-12 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            <!-- Confetti dots -->
            <div class="absolute w-2 h-2 bg-yellow-400 rounded-full -top-2 left-4"></div>
            <div class="absolute w-2 h-2 bg-blue-400 rounded-full top-4 -right-2"></div>
            <div class="absolute w-2 h-2 bg-red-400 rounded-full bottom-2 -left-2"></div>
            <div class="absolute w-2 h-2 bg-purple-400 rounded-full -bottom-4 right-6"></div>
        </div>

        <h1 class="text-2xl font-black text-gray-900 mb-3">Payment Successful!</h1>

        <p class="text-gray-600 mb-8 leading-relaxed">
            <span class="font-bold text-gray-800">Sneaker Kings NG</span> has received your order and delivery details.
        </p>

        <div class="bg-gray-50 rounded-xl p-4 mb-8 border border-gray-100 text-left">
            <p class="text-sm text-gray-500 mb-1">Amount Paid</p>
            <p class="text-xl font-bold text-gray-900 mb-3">₦45,000</p>
            <p class="text-sm text-gray-500 mb-1">Order Reference</p>
            <p class="font-mono text-gray-800 font-medium">ORD-987654321</p>
        </div>

        <!-- Deep Link to WhatsApp -->
        <a href="#" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 rounded-xl shadow-md transition duration-150 ease-in-out flex items-center justify-center space-x-2">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span>Return to Chat</span>
        </a>

        <p class="text-xs text-gray-400 mt-6 text-center">
            A receipt has been sent to your WhatsApp.
        </p>
    </div>
</div>
@endsection
