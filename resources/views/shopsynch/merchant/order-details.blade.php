@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('header')
    <a href="/merchant/orders" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-arrow-left"></i></a>
    <h1 class="text-lg font-bold text-gray-800">Order #8924</h1>
    <div class="w-6"></div>
@endsection

@section('content')
<div class="p-4 space-y-6">
    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center justify-between">
        <div class="flex items-center">
            <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                <i class="fa-solid fa-box text-yellow-600"></i>
            </div>
            <div>
                <p class="font-bold text-yellow-800">Pending Fulfillment</p>
                <p class="text-xs text-yellow-600">Paid 2 hours ago</p>
            </div>
        </div>
    </div>

    <!-- Product Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-xs font-bold text-gray-400 mb-3 uppercase tracking-wider">Item Details</h3>
        <div class="flex items-center mb-4">
            <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                <i class="fa-solid fa-shoe-prints text-2xl text-gray-400"></i>
            </div>
            <div class="flex-1">
                <h2 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h2>
                <p class="text-gray-500 text-sm">Qty: 1</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800">₦25,000</p>
            </div>
        </div>
        <hr class="my-3 border-gray-100">
        <div class="flex justify-between text-sm mb-1">
            <span class="text-gray-500">Subtotal</span>
            <span class="font-medium">₦25,000</span>
        </div>
        <div class="flex justify-between text-sm mb-3">
            <span class="text-gray-500">Delivery (Ikeja)</span>
            <span class="font-medium">₦2,500</span>
        </div>
        <div class="flex justify-between text-base font-bold">
            <span class="text-gray-800">Total Paid</span>
            <span class="text-green-600">₦27,500</span>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-xs font-bold text-gray-400 mb-4 uppercase tracking-wider">Delivery Details</h3>

        <div class="space-y-4">
            <div class="flex items-start">
                <i class="fa-regular fa-user text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500">Customer Name</p>
                    <p class="font-bold text-gray-800">Chukwudi Nwachukwu</p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fa-solid fa-phone text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500">Phone Number</p>
                    <p class="font-bold text-gray-800 flex items-center">
                        08012345678
                        <a href="tel:08012345678" class="ml-2 text-green-600 bg-green-50 p-1.5 rounded-md"><i class="fa-solid fa-phone-flip"></i></a>
                        <a href="https://wa.me/2348012345678" class="ml-2 text-green-600 bg-green-50 p-1.5 rounded-md"><i class="fa-brands fa-whatsapp text-lg"></i></a>
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fa-solid fa-location-dot text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500">Delivery Address</p>
                    <p class="font-bold text-gray-800 leading-snug">15 Allen Avenue,<br>Ikeja, Lagos State</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 pb-8 flex gap-3">
    <button class="w-1/3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-4 px-2 rounded-xl transition-colors text-sm">
        Cancel Order
    </button>
    <a href="/merchant/orders" class="w-2/3 bg-black hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-transform active:scale-95 text-lg flex items-center justify-center gap-2 text-center">
        <i class="fa-solid fa-check"></i> Mark as Shipped
    </a>
</div>
@endsection