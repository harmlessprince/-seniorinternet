@extends('shopsynch.layout')

@section('header')
    <a href="{{ route('shopsynch.orders.index') }}" class="text-gray-600 hover:text-gray-800">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="flex-1 text-center font-bold text-lg text-gray-800">
        Order Details
    </div>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="p-4 space-y-4" x-data="{ isShipped: false, isProcessing: false }">

    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 flex items-center justify-between" x-show="!isShipped">
        <div class="flex items-center text-yellow-800 text-sm font-medium">
            <i class="fas fa-clock mr-2"></i> Pending Fulfillment
        </div>
        <span class="text-xs text-yellow-600">Paid</span>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 flex items-center justify-between" x-show="isShipped" style="display: none;">
        <div class="flex items-center text-blue-800 text-sm font-medium">
            <i class="fas fa-truck mr-2"></i> Shipped
        </div>
        <span class="text-xs text-blue-600">En route</span>
    </div>

    <!-- Transaction Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Order Summary</h3>
        <div class="flex justify-between items-center mb-2">
            <span class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</span>
            <span class="text-sm text-gray-500">x 1</span>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="text-gray-600">Item Price</span>
            <span class="text-gray-800 font-medium">₦ 23,000</span>
        </div>
        <div class="flex justify-between items-center mb-4">
            <span class="text-gray-600">Delivery Fee (Lagos - Ikeja)</span>
            <span class="text-gray-800 font-medium">₦ 2,000</span>
        </div>
        <div class="flex justify-between items-center border-t border-gray-100 pt-3">
            <span class="font-bold text-gray-800">Total Paid</span>
            <span class="font-bold text-green-600 text-xl">₦ 25,000</span>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Customer Info</h3>

        <div class="space-y-4">
            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center mr-3 mt-1 shrink-0">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Name</p>
                    <p class="font-medium text-gray-800">Jane Doe</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center mr-3 mt-1 shrink-0">
                    <i class="fas fa-phone"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Phone</p>
                    <div class="flex items-center space-x-2">
                        <p class="font-medium text-gray-800">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-500 bg-blue-50 px-2 py-0.5 rounded text-xs"><i class="fas fa-phone-alt"></i> Call</a>
                        <a href="https://wa.me/2348012345678" class="text-green-500 bg-green-50 px-2 py-0.5 rounded text-xs"><i class="fab fa-whatsapp"></i> Chat</a>
                    </div>
                </div>
            </div>

            <div class="flex items-start">
                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center mr-3 mt-1 shrink-0">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Delivery Address</p>
                    <p class="font-medium text-gray-800">12 Allen Avenue, Ikeja</p>
                    <p class="text-gray-600 text-sm">Lagos State, Nigeria</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="pt-4 pb-8 space-y-3">
        <button x-show="!isShipped" @click="isProcessing = true; setTimeout(() => { isShipped = true; isProcessing = false; }, 1000)" :disabled="isProcessing"
            class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition transform active:scale-95 flex justify-center items-center disabled:opacity-50">
            <span x-show="!isProcessing"><i class="fas fa-truck-loading mr-2"></i> Mark as Shipped</span>
            <span x-show="isProcessing"><i class="fas fa-spinner fa-spin mr-2"></i> Updating...</span>
        </button>

        <button class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-4 rounded-xl shadow-sm transition transform active:scale-95 flex justify-center items-center hover:bg-gray-50">
            <i class="fas fa-print mr-2"></i> Print Packing Slip
        </button>
    </div>

</div>
@endsection