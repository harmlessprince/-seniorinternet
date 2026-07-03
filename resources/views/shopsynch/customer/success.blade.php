@extends('shopsynch.layouts.mobile')

@section('header_title', 'Payment Successful')

@section('content')
<div class="h-full flex flex-col items-center justify-center pt-10 px-4">

    <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-6 text-5xl shadow-inner mx-auto">
        <i class="fas fa-check"></i>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-2 text-center">Payment Successful!</h2>
    <p class="text-gray-500 text-center mb-8 px-4 leading-relaxed">
        <strong>Chinedu's Emporium</strong> has received your order and delivery details.
    </p>

    <div class="bg-white w-full p-6 rounded-xl shadow-sm border border-gray-100 mb-8">
        <h3 class="font-bold text-gray-800 border-b pb-3 mb-3 text-center">Order Receipt</h3>

        <div class="flex justify-between mb-2 text-sm">
            <span class="text-gray-500">Amount Paid:</span>
            <span class="font-bold text-gray-800">₦27,500</span>
        </div>
        <div class="flex justify-between mb-2 text-sm">
            <span class="text-gray-500">Date:</span>
            <span class="font-bold text-gray-800">Today</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Order ID:</span>
            <span class="font-bold text-gray-800 font-mono">#1025</span>
        </div>
    </div>

    <!-- The deep link intent back to WhatsApp -->
    <a href="https://wa.me/" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg transition-all flex items-center justify-center text-lg">
        <i class="fab fa-whatsapp text-2xl mr-2"></i> Return to Chat
    </a>

    <p class="text-xs text-gray-400 mt-6 text-center">
        A receipt has been sent to your WhatsApp.
    </p>
</div>
@endsection
