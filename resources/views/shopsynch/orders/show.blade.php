@extends('shopsynch.layout')

@section('header')
    <a href="{{ route('shopsynch.orders.index') }}" class="text-gray-500 hover:text-gray-800"><i class="fas fa-arrow-left"></i></a>
    <h1 class="text-xl font-bold">Order Details</h1>
    <div class="w-5"></div>
@endsection

@section('content')
<div class="p-4" x-data="{ status: 'new' }">

    <!-- Order Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-lg font-bold">Order #ORD-1234</h2>
            <p class="text-sm text-gray-500">Placed on Oct 24, 2023 at 2:30 PM</p>
        </div>
        <span x-show="status === 'new'" class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold">New</span>
        <span x-show="status === 'shipped'" class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold">Shipped</span>
    </div>

    <!-- Customer Details Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-4">
        <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Customer Information</h3>

        <div class="space-y-3">
            <div class="flex items-start">
                <i class="fas fa-user text-gray-400 mt-1 w-6 text-center"></i>
                <div>
                    <p class="text-sm font-semibold">Chiamaka Adebayo</p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fas fa-phone text-gray-400 mt-1 w-6 text-center"></i>
                <div>
                    <p class="text-sm font-semibold">08012345678</p>
                    <a href="tel:08012345678" class="text-xs text-green-600 font-semibold">Call Customer</a>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fas fa-map-marker-alt text-gray-400 mt-1 w-6 text-center"></i>
                <div>
                    <p class="text-sm font-semibold">14 Awolowo Road</p>
                    <p class="text-sm text-gray-600">Ikeja, Lagos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-8">
        <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Order Summary</h3>

        <div class="flex justify-between items-center mb-3">
            <div>
                <p class="text-sm font-semibold">AirForce 1 - Size 42 <span class="text-gray-500 font-normal">x1</span></p>
            </div>
            <p class="text-sm font-semibold">₦45,000</p>
        </div>

        <div class="flex justify-between items-center mb-4 text-sm text-gray-600">
            <p>Delivery Fee (Ikeja)</p>
            <p>₦2,500</p>
        </div>

        <div class="flex justify-between items-center pt-3 border-t border-gray-100">
            <p class="font-bold text-gray-900">Total Paid</p>
            <p class="font-bold text-green-600 text-lg">₦47,500</p>
        </div>
    </div>

    <!-- Action Button -->
    <button x-show="status === 'new'" @click="status = 'shipped'" class="w-full bg-blue-600 hover:bg-blue-700 py-4 rounded-xl text-white font-bold text-lg shadow-sm transition-colors flex justify-center items-center space-x-2">
        <i class="fas fa-truck"></i>
        <span>Mark as Shipped</span>
    </button>

    <button x-show="status === 'shipped'" class="w-full bg-gray-200 text-gray-500 py-4 rounded-xl font-bold text-lg cursor-not-allowed flex justify-center items-center space-x-2">
        <i class="fas fa-check"></i>
        <span>Order Shipped</span>
    </button>
</div>
@endsection