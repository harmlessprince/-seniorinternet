@extends('layouts.shopsynch')

@section('content')
<div class="flex-1 bg-white flex flex-col items-center justify-center p-6 relative">

    <!-- Success Animation -->
    <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center shadow-lg shadow-green-200">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
    </div>

    <h1 class="text-2xl font-extrabold text-gray-900 mb-2 text-center">Payment Successful!</h1>
    <p class="text-gray-500 text-center mb-8 text-base">
        <span class="font-bold text-gray-800">Chukwuma Adebayo</span> has received your order and delivery details.
    </p>

    <!-- Receipt Mini-Card -->
    <div class="w-full bg-gray-50 rounded-2xl p-5 border border-gray-100 mb-8 border-dashed">
        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Amount Paid</span>
            <span class="font-bold text-gray-900">₦37,500</span>
        </div>
        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Date</span>
            <span class="font-medium text-gray-900">Today, 14:32</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="text-sm text-gray-500">Order ID</span>
            <span class="font-mono text-xs text-gray-900">ORD-8492</span>
        </div>
    </div>

    <div class="w-full bg-blue-50 text-blue-800 text-sm p-4 rounded-xl flex items-start mb-8">
        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
        <p>A receipt has been sent to your WhatsApp number.</p>
    </div>

    <!-- Actions -->
    <div class="w-full space-y-4">
        <a href="https://wa.me/2348012345678" class="w-full flex items-center justify-center py-4 px-4 rounded-xl text-lg font-bold text-white bg-gray-900 hover:bg-black transition-colors shadow-md">
            Return to WhatsApp Chat
        </a>
        <!-- Empty href to simulate closing/going away in this demo -->
        <a href="#" class="w-full flex items-center justify-center py-4 px-4 rounded-xl text-lg font-bold text-gray-500 bg-white hover:bg-gray-50 transition-colors">
            Close
        </a>
    </div>
</div>
@endsection
