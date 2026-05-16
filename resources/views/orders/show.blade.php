@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
    <div class="flex items-center">
        <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="font-bold text-xl text-gray-900">#ORD-8492</h1>
    </div>
    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-yellow-100 text-yellow-800">
        Pending
    </span>
</header>

<div class="flex-1 overflow-y-auto pb-24 p-4 space-y-4">
    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Customer Details</h2>

        <div class="flex items-center mb-4">
            <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-lg mr-4">
                TO
            </div>
            <div>
                <p class="font-bold text-gray-900 text-lg">Toluwani O.</p>
                <div class="flex items-center text-blue-600 text-sm mt-1">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <a href="tel:+2348012345678" class="font-medium">+234 801 234 5678</a>
                </div>
            </div>
        </div>

        <div class="bg-gray-50 rounded-lg p-3 border border-gray-100">
            <p class="text-xs text-gray-500 font-medium mb-1">Delivery Address</p>
            <p class="text-sm text-gray-800 font-medium leading-relaxed">
                14 Bode Thomas Street,<br>
                Surulere, Lagos State.
            </p>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Order Summary</h2>

        <div class="flex justify-between items-center py-2 border-b border-gray-50 mb-2">
            <div class="flex items-center">
                <span class="text-sm font-bold text-gray-900 mr-2">1x</span>
                <span class="text-sm text-gray-700">AirForce 1 - Size 42</span>
            </div>
            <span class="text-sm font-bold text-gray-900">₦32,000</span>
        </div>

        <div class="space-y-2 pt-2">
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Subtotal</span>
                <span class="text-gray-900 font-medium">₦32,000</span>
            </div>
            <div class="flex justify-between items-center text-sm">
                <span class="text-gray-500">Delivery Fee (Lagos - Surulere)</span>
                <span class="text-gray-900 font-medium">₦3,000</span>
            </div>
            <div class="flex justify-between items-center pt-2 mt-2 border-t border-gray-100">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-extrabold text-green-600 text-lg">₦35,000</span>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Area -->
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 flex space-x-3 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <a href="https://wa.me/2348012345678" target="_blank" class="flex-1 flex items-center justify-center py-3 px-4 border border-gray-300 rounded-xl text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 transition-colors">
        Message
    </a>
    <button type="button" class="flex-[2] flex items-center justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-black transition-colors">
        Mark as Shipped
    </button>
</div>
@endsection
