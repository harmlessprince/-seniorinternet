@extends('shopsynch.layout')

@section('content')
<!-- Navigation -->
<div class="bg-white px-4 py-3 border-b border-gray-200 flex items-center">
    <a href="{{ route('shopsynch.orders') }}" class="text-gray-600 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="font-bold text-lg text-gray-800">Order #1042</h1>
</div>

<div class="flex-grow p-4 pb-24 overflow-y-auto">

    <!-- Order Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-4">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-900">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500">1 Item • Paid via Paystack</p>
            </div>
            <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-800">Pending</span>
        </div>

        <div class="border-t border-gray-100 pt-3">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium text-gray-900">₦42,000</span>
            </div>
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium text-gray-900">₦3,000</span>
            </div>
            <div class="flex justify-between text-base font-bold mt-3 pt-3 border-t border-gray-100">
                <span class="text-gray-900">Total Paid</span>
                <span class="text-green-600">₦45,000</span>
            </div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-4">
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Information</h3>

        <div class="mb-4">
            <p class="text-sm text-gray-500 mb-1">Name</p>
            <p class="font-medium text-gray-900">Chinedu Okafor</p>
        </div>

        <div class="mb-4 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Phone</p>
                <p class="font-medium text-gray-900">0801 234 5678</p>
            </div>
            <a href="tel:08012345678" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            </a>
        </div>

        <div>
            <p class="text-sm text-gray-500 mb-1">Delivery Address</p>
            <p class="font-medium text-gray-900 leading-tight">
                14 Admiralty Way,<br>
                Lekki Phase 1,<br>
                Lagos State
            </p>
        </div>
    </div>

</div>

<!-- Fixed Action Bottom -->
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 shadow-lg">
    <button class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-md hover:bg-indigo-700 transition" onclick="alert('Order marked as shipped!')">
        Mark as Shipped
    </button>
</div>
@endsection
