@extends('shopsynch.layouts.app')

@section('title', 'Success - ShopSynch')

@section('content')
<div class="flex flex-col h-full bg-white justify-center items-center p-6 text-center">

    <!-- Success Animation / Icon -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
        <i class="fas fa-check text-5xl text-green-500"></i>
    </div>

    <!-- Message -->
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h1>
    <p class="text-gray-500 text-sm mb-8">
        John's Boutique has received your order for <strong>AirForce 1 - Size 42</strong> and your delivery details.
    </p>

    <div class="bg-gray-50 border border-gray-100 p-4 rounded-xl w-full mb-8">
        <p class="text-xs text-gray-500 mb-1">Amount Paid</p>
        <p class="text-xl font-bold text-gray-800">₦37,500</p>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-4">
        <a href="https://wa.me/2348012345678" target="_blank" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition">
            Return to Chat
        </a>
        <a href="#" class="block w-full bg-white text-gray-500 hover:text-gray-800 font-bold py-4 px-4 rounded-xl transition">
            Download Receipt
        </a>
    </div>

</div>
@endsection