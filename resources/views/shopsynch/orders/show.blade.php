@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('header')
    <div class="flex items-center">
        <a href="#" class="text-gray-500 hover:text-gray-700 mr-3">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Order #1042</h1>
    </div>
@endsection

@section('content')
<div class="space-y-6 mt-2 pb-24">
    <!-- Order Status & Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex justify-between items-center mb-4">
            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-yellow-100 text-yellow-800">
                Pending Fulfillment
            </span>
            <span class="text-sm text-gray-500">Paid: Today, 10:45 AM</span>
        </div>

        <div class="border-t border-gray-100 pt-4 flex items-start">
            <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                <i class="fa-solid fa-shoe-prints text-2xl text-gray-400"></i>
                <!-- <img src="path/to/img" class="object-cover w-full h-full"> -->
            </div>
            <div class="ml-4 flex-1">
                <h2 class="text-lg font-bold text-gray-800">AirForce 1 - Size 42</h2>
                <div class="mt-1 flex justify-between text-sm">
                    <span class="text-gray-500">Qty: 1</span>
                    <span class="font-medium">₦ 30,000</span>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span>₦ 30,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500">
                <span>Delivery (Mainland)</span>
                <span>₦ 2,500</span>
            </div>
            <div class="flex justify-between text-base font-bold text-gray-800 pt-2 border-t border-dashed border-gray-200">
                <span>Total Paid</span>
                <span class="text-green-600">₦ 32,500</span>
            </div>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-base font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Customer Details</h3>

        <div class="space-y-4">
            <div class="flex items-start">
                <i class="fa-solid fa-user text-gray-400 mt-1 w-6"></i>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Full Name</p>
                    <p class="text-base font-medium text-gray-900">Ngozi Adeleke</p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fa-solid fa-phone text-gray-400 mt-1 w-6"></i>
                <div class="flex-1">
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Phone Number</p>
                    <p class="text-base font-medium text-gray-900">0801 234 5678</p>
                </div>
                <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-lg">
                    <i class="fa-solid fa-phone-flip"></i>
                </a>
            </div>

            <div class="flex items-start">
                <i class="fa-solid fa-location-dot text-gray-400 mt-1 w-6"></i>
                <div class="flex-1">
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Delivery Address</p>
                    <p class="text-base font-medium text-gray-900">
                        14 Allen Avenue,<br>
                        Ikeja,<br>
                        Lagos State.
                    </p>
                </div>
                <button class="text-gray-500 hover:text-gray-700 bg-gray-50 p-2 rounded-lg ml-2">
                    <i class="fa-regular fa-copy"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
<div class="p-2 w-full bg-white border-t border-gray-200">
    <button type="button" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
        <i class="fa-solid fa-truck-fast mr-2"></i> Mark as Shipped
    </button>
</div>
@endsection
