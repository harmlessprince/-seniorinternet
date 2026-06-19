@extends('shopsynch.layouts.app')

@section('title', 'Order Details')

@section('content')
<div x-data="{ markedShipped: false }" class="p-6 h-full bg-gray-50 relative pb-24">

    <!-- Header -->
    <div class="flex items-center space-x-3 mb-6">
        <button onclick="window.location.href='/shopsynch/orders'" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-600 shadow-sm border border-gray-200">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800">Order #ORD-8492</h1>
    </div>

    <!-- Status Banner -->
    <div class="bg-yellow-100 border border-yellow-200 rounded-xl p-4 mb-6 flex items-center justify-between" x-show="!markedShipped">
        <div class="flex items-center space-x-3">
            <i class="fas fa-clock text-yellow-600 text-xl"></i>
            <div>
                <p class="font-bold text-yellow-800">Pending Fulfillment</p>
                <p class="text-xs text-yellow-700">Paid 2 mins ago</p>
            </div>
        </div>
    </div>

    <div class="bg-blue-100 border border-blue-200 rounded-xl p-4 mb-6 flex items-center justify-between" x-show="markedShipped" style="display: none;">
        <div class="flex items-center space-x-3">
            <i class="fas fa-truck text-blue-600 text-xl"></i>
            <div>
                <p class="font-bold text-blue-800">Shipped</p>
                <p class="text-xs text-blue-700">Customer will be notified</p>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Transaction Summary</h2>

        <div class="flex justify-between items-center mb-3">
            <p class="text-gray-800 font-medium">AirForce 1 - Size 42 <span class="text-gray-500 text-sm">x1</span></p>
            <p class="font-bold">₦ 22,500</p>
        </div>
        <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
            <p class="text-gray-500">Delivery Fee (Lagos Mainland)</p>
            <p class="font-medium text-gray-700">₦ 2,500</p>
        </div>
        <div class="flex justify-between items-center">
            <p class="font-bold text-gray-800">Total Paid</p>
            <p class="font-bold text-xl text-green-600">₦ 25,000</p>
        </div>
    </div>

    <!-- Customer Logistics Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Delivery Details</h2>

        <div class="space-y-4">
            <div class="flex items-start space-x-3">
                <i class="fas fa-user text-gray-400 mt-1"></i>
                <div>
                    <p class="text-xs text-gray-500">Customer Name</p>
                    <p class="font-bold text-gray-800 text-lg">Jane Doe</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fas fa-phone text-gray-400 mt-1"></i>
                <div>
                    <p class="text-xs text-gray-500">Phone Number <span class="bg-green-100 text-green-700 text-[10px] px-1.5 rounded ml-1 font-bold">VERIFIED</span></p>
                    <p class="font-bold text-gray-800 text-lg">0801 234 5678</p>
                    <div class="mt-2 flex space-x-2">
                        <a href="tel:08012345678" class="text-sm bg-gray-100 px-3 py-1.5 rounded-lg font-medium text-gray-700 hover:bg-gray-200"><i class="fas fa-phone-alt mr-1"></i> Call</a>
                        <a href="https://wa.me/2348012345678" target="_blank" class="text-sm bg-green-50 px-3 py-1.5 rounded-lg font-medium text-green-700 hover:bg-green-100"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</a>
                    </div>
                </div>
            </div>

            <div class="flex items-start space-x-3 pt-2">
                <i class="fas fa-map-marker-alt text-gray-400 mt-1 text-lg"></i>
                <div>
                    <p class="text-xs text-gray-500">Delivery Address</p>
                    <p class="font-bold text-gray-800 text-lg leading-tight">12b Admiralty Way</p>
                    <p class="text-gray-600">Lekki Phase 1, Eti-Osa LGA</p>
                    <p class="text-gray-600 font-medium">Lagos State</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-10" x-show="!markedShipped">
        <button @click="markedShipped = true" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-blue-700 transition duration-200 text-lg flex items-center justify-center space-x-2">
            <i class="fas fa-box"></i>
            <span>Mark as Shipped</span>
        </button>
    </div>

</div>
@endsection
