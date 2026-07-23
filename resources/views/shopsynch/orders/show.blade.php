@extends('shopsynch.layouts.main')

@section('title', 'Order Details')

@section('header')
    <a href="{{ route('shopsynch.orders.index') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Order #1042</h1>
    <a href="https://wa.me/2348012345678" target="_blank" class="text-green-500 hover:text-green-600">
        <i class="fa-brands fa-whatsapp text-xl"></i>
    </a>
@endsection

@section('main_classes', 'bg-gray-50 pb-24')

@section('content')
<div class="p-4 space-y-4">
    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-xl flex items-center shadow-sm">
        <i class="fa-solid fa-clock mr-3 text-lg"></i>
        <div>
            <p class="font-bold text-sm">Pending Fulfillment</p>
            <p class="text-xs">Customer paid 2 mins ago</p>
        </div>
    </div>

    <!-- Item Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Item Details</h3>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gray-100 rounded-lg mr-3 flex items-center justify-center">
                    <i class="fa-solid fa-shoe-prints text-gray-400"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
            </div>
            <span class="font-bold text-gray-900">₦ 32,500</span>
        </div>

        <div class="border-t border-gray-100 pt-3">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-medium">₦ 32,500</span>
            </div>
            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Delivery Fee (Ikeja)</span>
                <span class="font-medium">₦ 2,500</span>
            </div>
            <div class="flex justify-between text-lg font-bold">
                <span>Total Paid</span>
                <span class="text-green-600">₦ 35,000</span>
            </div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer & Delivery</h3>

        <div class="mb-4">
            <p class="text-sm text-gray-500 mb-1">Name</p>
            <p class="font-bold text-gray-900 text-lg">Chinedu Okafor</p>
        </div>

        <div class="mb-4">
            <p class="text-sm text-gray-500 mb-1">Phone Number</p>
            <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg border border-gray-100">
                <span class="font-bold text-gray-900">0801 234 5678</span>
                <a href="tel:08012345678" class="text-blue-600"><i class="fa-solid fa-phone"></i> Call</a>
            </div>
        </div>

        <div>
            <p class="text-sm text-gray-500 mb-1">Delivery Address</p>
            <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                <p class="font-medium text-gray-900">12, Allen Avenue</p>
                <p class="text-gray-600">Ikeja, Lagos State</p>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Action Bar -->
<div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white border-t border-gray-200 p-4 z-40">
    <button class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition text-lg flex justify-center items-center">
        <i class="fa-solid fa-truck-fast mr-2"></i> Mark as Shipped
    </button>
</div>
@endsection
