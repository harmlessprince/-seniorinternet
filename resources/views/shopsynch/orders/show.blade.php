@extends('shopsynch.layout')

@section('title', 'Order #1042 - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto pb-32">
    <!-- Header -->
    <div class="flex items-center mt-6 mb-6">
        <button onclick="window.location.href='/shopsynch/orders'" class="text-gray-500 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </button>
        <h1 class="text-2xl font-bold text-gray-900">Order #1042</h1>
    </div>

    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 flex items-center">
        <i class="fas fa-clock text-yellow-500 text-xl mr-3"></i>
        <div>
            <p class="text-sm font-bold text-yellow-800">Pending Fulfillment</p>
            <p class="text-xs text-yellow-700">Paid 2 mins ago via Paystack</p>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">Customer Info</h2>

        <div class="space-y-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Name</p>
                <p class="text-sm font-medium text-gray-900">Aisha Bello</p>
            </div>

            <div class="flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Phone</p>
                    <p class="text-sm font-medium text-gray-900">08012345678</p>
                </div>
                <a href="tel:08012345678" class="text-blue-600 bg-blue-50 w-8 h-8 rounded-full flex items-center justify-center">
                    <i class="fas fa-phone-alt"></i>
                </a>
            </div>

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                    <p class="text-sm font-medium text-gray-900">
                        14 Admiralty Way,<br>
                        Lekki Phase 1,<br>
                        Lagos
                    </p>
                </div>
                <button class="text-blue-600 bg-blue-50 w-8 h-8 rounded-full flex items-center justify-center mt-4">
                    <i class="far fa-copy"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">Order Summary</h2>

        <div class="flex justify-between items-center mb-3">
            <div>
                <p class="text-sm font-medium text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Qty: 1</p>
            </div>
            <p class="text-sm font-medium text-gray-900">₦45,000</p>
        </div>

        <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
            <p class="text-sm text-gray-500">Delivery (Lekki)</p>
            <p class="text-sm font-medium text-gray-900">₦2,500</p>
        </div>

        <div class="flex justify-between items-center">
            <p class="text-base font-bold text-gray-900">Total Paid</p>
            <p class="text-lg font-bold text-green-600">₦47,500</p>
        </div>
    </div>
</div>

<!-- Action Bar (Sticky Bottom) -->
<div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <button class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors">
        <i class="fas fa-truck mr-2"></i> Mark as Shipped
    </button>
</div>
@endsection