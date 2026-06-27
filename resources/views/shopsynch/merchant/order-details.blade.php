@extends('shopsynch.layouts.app')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-20">
    <!-- Header -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Order {{ $id }}</h1>
    </div>

    <!-- Content -->
    <div class="p-4 space-y-4 flex-1 overflow-y-auto">

        <!-- Status & Amount -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 text-center">
            <div class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold mb-3">Pending Fulfillment</div>
            <div class="text-3xl font-bold text-gray-900 mb-1">₦25,000</div>
            <div class="text-sm text-gray-500">Paid on Oct 24, 2023 at 2:30 PM</div>
        </div>

        <!-- Customer & Delivery Info -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Customer & Delivery</h3>

            <div class="space-y-3">
                <div>
                    <div class="text-xs text-gray-500">Name</div>
                    <div class="font-bold text-gray-800">Jane Doe</div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Phone Number</div>
                    <div class="font-bold text-blue-600">
                        <a href="tel:08012345678"><i class="fas fa-phone-alt mr-1"></i> 080 1234 5678</a>
                    </div>
                </div>
                <div>
                    <div class="text-xs text-gray-500">Delivery Address</div>
                    <div class="font-bold text-gray-800 text-sm leading-snug mt-1">
                        15 Admiralty Way, Lekki Phase 1,<br>
                        Eti-Osa LGA, Lagos State.
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Order Summary</h3>

            <div class="flex justify-between items-center mb-3">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-md bg-gray-100 flex items-center justify-center mr-3 text-gray-500">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-gray-800">AirForce 1 - Size 42</div>
                        <div class="text-xs text-gray-500">Qty: 1</div>
                    </div>
                </div>
                <div class="font-bold text-gray-800">₦21,000</div>
            </div>

            <div class="border-t pt-3 mt-2 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦21,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee (Lagos Island)</span>
                    <span>₦4,000</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 text-base pt-2">
                    <span>Total Paid</span>
                    <span>₦25,000</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Action Bar -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 z-20">
        <button class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
