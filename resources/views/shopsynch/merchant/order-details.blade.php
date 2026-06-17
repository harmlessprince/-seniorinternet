@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50">

    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center z-10 relative">
        <a href="/shopsynch/merchant/orders" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #1042</h1>
    </div>

    <!-- Details Content -->
    <div class="flex-1 p-4 overflow-y-auto space-y-4 pb-24">

        <!-- Status Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-500 mb-1">Status</p>
                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-bold rounded-full">Pending Fulfillment</span>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 mb-1">Date</p>
                <p class="text-sm font-medium text-gray-900">Oct 24, 10:30 AM</p>
            </div>
        </div>

        <!-- Customer & Delivery Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Customer Details</h2>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Name</p>
                    <p class="font-medium text-gray-900 text-lg">Jane Doe</p>
                </div>

                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                        <p class="font-medium text-blue-600 text-lg">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="p-2 bg-gray-100 rounded-full text-green-600 hover:bg-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                    <p class="font-medium text-gray-900 leading-relaxed">
                        15 Example Street, Phase 1,<br>
                        Lekki, Lagos State.
                    </p>
                </div>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Order Summary</h2>

            <div class="flex justify-between items-center mb-3">
                <div class="flex items-center">
                    <span class="text-gray-900">1x AirForce 1 - Size 42</span>
                </div>
                <span class="font-medium">₦22,500</span>
            </div>

            <div class="border-t border-gray-100 pt-3 flex justify-between items-center mb-3 text-sm">
                <span class="text-gray-500">Delivery Fee (Lekki)</span>
                <span class="font-medium">₦2,500</span>
            </div>

            <div class="border-t border-black pt-3 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-xl text-gray-900">₦25,000</span>
            </div>
        </div>
    </div>

    <!-- Action Buttons Fixed to Bottom -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-20">
        <button class="w-full bg-black text-white font-semibold text-lg py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all mb-2" onclick="alert('Order marked as shipped!')">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
