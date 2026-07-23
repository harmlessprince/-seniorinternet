@extends('shopsynch.layouts.main')

@section('title', 'Payment Successful')

@section('main_classes', 'bg-white flex flex-col items-center justify-center')

@section('content')
<div class="p-6 w-full max-w-sm mx-auto text-center">

    <!-- Animated Checkmark (Static visual for MVP) -->
    <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border-4 border-white ring-4 ring-green-50">
        <i class="fa-solid fa-check text-5xl"></i>
    </div>

    <h2 class="text-2xl font-bold text-gray-900 mb-3">Payment Successful!</h2>
    <p class="text-gray-600 mb-8 text-lg">
        <strong class="text-gray-900">Premium Kicks NG</strong> has received your order and delivery details.
    </p>

    <!-- Receipt Card -->
    <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 mb-8 text-left">
        <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-3">
            <span class="text-sm text-gray-500">Amount Paid</span>
            <span class="font-bold text-lg text-gray-900">₦ 37,500</span>
        </div>
        <div class="flex justify-between items-center mb-1">
            <span class="text-sm text-gray-500">Order ID</span>
            <span class="font-medium text-sm text-gray-900">#ORD-9823</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Date</span>
            <span class="font-medium text-sm text-gray-900">Today, 2:30 PM</span>
        </div>
    </div>

    <!-- Actions -->
    <div class="space-y-4 w-full">
        <!-- Deep link to WhatsApp simulation -->
        <a href="https://wa.me/2348012345678" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-md hover:bg-[#20bd5a] transition text-lg flex justify-center items-center">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </a>

        <p class="text-xs text-gray-400 mt-6">
            A receipt has also been sent to your WhatsApp.
        </p>
    </div>
</div>
@endsection
