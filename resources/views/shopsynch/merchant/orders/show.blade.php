@extends('shopsynch.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="flex-grow overflow-y-auto bg-gray-50 pb-32">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm sticky top-0 z-10 flex items-center">
        <button onclick="window.location.href='{{ route('shopsynch.merchant.orders.index') }}'" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </button>
        <div>
            <h1 class="text-xl font-bold">Order #8839</h1>
            <p class="text-xs text-gray-500">Placed Today, 2:45 PM</p>
        </div>
        <div class="ml-auto">
            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full">Pending</span>
        </div>
    </div>

    <div class="p-4 space-y-4">
        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Customer Information</h3>

            <div class="space-y-3 text-sm">
                <div class="flex items-start">
                    <i class="fa-solid fa-user text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-gray-500 text-xs">Full Name</p>
                        <p class="font-medium text-gray-900 text-base">Chinedu Okafor</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-phone text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-gray-500 text-xs">Phone Number</p>
                        <p class="font-medium text-gray-900 text-base">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="ml-auto bg-green-100 text-green-700 p-2 rounded-full hover:bg-green-200">
                        <i class="fa-solid fa-phone"></i>
                    </a>
                    <a href="https://wa.me/2348012345678" class="ml-2 bg-green-500 text-white p-2 rounded-full hover:bg-green-600">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-location-dot text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-gray-500 text-xs">Delivery Address</p>
                        <p class="font-medium text-gray-900 text-base">15 Admiralty Way, Lekki Phase 1, Lagos</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Order Summary</h3>

            <div class="flex justify-between items-center mb-3">
                <div class="flex items-center">
                    <div class="bg-gray-100 p-2 rounded mr-3">
                        <i class="fa-solid fa-box text-gray-500"></i>
                    </div>
                    <div>
                        <p class="font-medium">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-medium">₦25,000</p>
            </div>

            <div class="border-t pt-3 mt-3 space-y-2 text-sm text-gray-600">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between">
                    <span>Delivery Fee</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 text-lg border-t pt-2 mt-2">
                    <span>Total Paid</span>
                    <span class="text-green-600">₦27,500</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Footer -->
<div class="absolute bottom-0 w-full bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
    <button class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-lg shadow-md hover:bg-blue-700 transition">
        Mark as Shipped
    </button>
</div>
@endsection
