@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('header')
    <a href="{{ route('shopsynch.orders') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-arrow-left text-xl"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Order #ORD-{{ 8492 + $id }}</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="p-4" x-data="{ status: 'pending', showToast: false }">

    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6 flex items-center" x-show="status === 'pending'">
        <i class="fa-solid fa-clock text-yellow-500 text-xl mr-3"></i>
        <div>
            <h3 class="font-bold text-yellow-800">Pending Fulfillment</h3>
            <p class="text-sm text-yellow-700">Awaiting your action.</p>
        </div>
    </div>

    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 flex items-center" x-show="status === 'shipped'" style="display: none;">
        <i class="fa-solid fa-truck-fast text-blue-500 text-xl mr-3"></i>
        <div>
            <h3 class="font-bold text-blue-800">Order Shipped</h3>
            <p class="text-sm text-blue-700">Customer has been notified.</p>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50">
            <h3 class="font-bold text-gray-800">Items</h3>
        </div>
        <div class="p-4 flex justify-between items-center">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gray-200 rounded-md flex items-center justify-center mr-4">
                    <i class="fa-solid fa-image text-gray-400"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">{{ $id == 1 ? 'AirForce 1 - Size 42' : 'Gucci Handbag' }}</h4>
                    <p class="text-gray-500 text-sm">Qty: 1</p>
                </div>
            </div>
            <span class="font-bold text-gray-900">{{ $id == 1 ? '₦45,000' : '₦85,000' }}</span>
        </div>
    </div>

    <!-- Customer Details (Highlighted) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">Customer Details</h3>
            <a href="tel:08012345678" class="text-blue-600"><i class="fa-solid fa-phone"></i></a>
        </div>
        <div class="p-4 space-y-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                <p class="font-bold text-gray-900 text-lg">{{ $id == 1 ? 'Chidi Okonkwo' : 'Aisha Tinubu' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                <p class="font-bold text-gray-900 text-lg">0801 234 5678</p>
            </div>
            <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                <p class="text-sm text-blue-800 font-bold mb-1"><i class="fa-solid fa-map-location-dot mr-1"></i> Delivery Address</p>
                <p class="text-gray-900">{{ $id == 1 ? '14 Montgomery Road, Yaba, Lagos State' : 'Plot 4, Admiralty Way, Lekki Phase 1, Lagos State' }}</p>
            </div>
        </div>
    </div>

    <!-- Payment Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-24 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50">
            <h3 class="font-bold text-gray-800">Payment Summary</h3>
        </div>
        <div class="p-4 space-y-2">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>{{ $id == 1 ? '₦45,000' : '₦85,000' }}</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Delivery Fee ({{ $id == 1 ? 'Yaba' : 'Lekki' }})</span>
                <span>{{ $id == 1 ? '₦2,500' : '₦4,000' }}</span>
            </div>
            <hr class="my-2 border-gray-200">
            <div class="flex justify-between font-bold text-lg text-gray-900">
                <span>Total Paid</span>
                <span>{{ $id == 1 ? '₦47,500' : '₦89,000' }}</span>
            </div>
            <p class="text-xs text-green-600 text-right mt-1"><i class="fa-solid fa-lock"></i> Secured by Paystack</p>
        </div>
    </div>

    <!-- Action Sticky Footer -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 max-w-md mx-auto z-40" x-show="status === 'pending'">
        <button @click="status = 'shipped'; showToast = true; setTimeout(() => showToast = false, 3000)" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg flex items-center justify-center">
            <i class="fa-solid fa-box-open mr-2"></i> Mark as Shipped
        </button>
    </div>

    <!-- Toast Notification -->
    <div x-show="showToast" class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white px-4 py-2 rounded-full shadow-lg z-50 text-sm flex items-center" style="display: none;">
        <i class="fa-solid fa-check-circle text-green-400 mr-2"></i> Order marked as shipped
    </div>
</div>
@endsection
