@extends('shopsynch.layout')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Header -->
    <div class="bg-white p-4 border-b border-gray-200 flex items-center justify-between shadow-sm sticky top-0 z-10">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-lg font-bold">Order Details</h1>
        </div>
        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">Pending</span>
    </div>

    <div class="p-4 space-y-4">
        <!-- Item Info -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 mb-3 uppercase">Order Summary</h2>
            <div class="flex items-center mb-3">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-gray-500 text-sm">Qty: 1</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium">₦ 32,500</span>
            </div>
            <div class="flex justify-between items-center mt-1">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium">₦ 2,500</span>
            </div>
            <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                <span class="font-bold text-gray-800">Total Paid</span>
                <span class="font-bold text-xl text-blue-600">₦ 35,000</span>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 mb-4 uppercase">Customer Information</h2>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-1">Name</p>
                <p class="font-medium text-gray-800">Ngozi Adeleke</p>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                <div class="flex justify-between items-center">
                    <p class="font-medium text-gray-800">0801 234 5678</p>
                    <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                <p class="font-medium text-gray-800">14 Herbert Macaulay Way, Yaba, Lagos</p>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection