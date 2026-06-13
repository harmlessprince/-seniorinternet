@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-20">
    <div class="bg-white p-6 shadow-sm flex items-center mb-4">
        <a href="/shopsynch/orders" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #1024</h1>
    </div>

    <div class="p-4 space-y-4">
        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wide mb-3">Items</h3>
            <div class="flex justify-between items-center mb-2">
                <span class="font-medium text-gray-900">1x AirForce 1 - Size 42</span>
                <span class="text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between items-center text-sm text-gray-500 pb-3 border-b border-gray-100">
                <span>Delivery (Lagos Mainland)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between items-center pt-3">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-blue-600 text-lg">₦27,500</span>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wide mb-3">Customer</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-xs text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">Chinedu Okafor</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Phone</p>
                    <div class="flex items-center justify-between">
                        <p class="font-medium text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-full">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Delivery Address</p>
                    <p class="font-medium text-gray-900">14 Allen Avenue, Ikeja, Lagos State</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200">
        <button class="w-full bg-blue-600 text-white rounded-lg p-4 font-bold text-lg hover:bg-blue-700 shadow-md flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
