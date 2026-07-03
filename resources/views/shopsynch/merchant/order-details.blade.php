@extends('shopsynch.layouts.mobile')

@section('header_title', 'Order #1024')

@section('header_actions')
<a href="{{ route('shopsynch.orders') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-arrow-left text-xl"></i>
</a>
@endsection

@section('content')
<div class="pb-6" x-data="{ status: 'paid', showActions: false }">

    <!-- Status Banner -->
    <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded-xl mb-6 flex items-center justify-between shadow-sm">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-2xl mr-3 text-blue-500"></i>
            <div>
                <div class="font-bold">Payment Verified</div>
                <div class="text-xs text-blue-600">Today at 2:30 PM</div>
            </div>
        </div>
        <div class="font-bold text-xl">₦25,000</div>
    </div>

    <!-- Customer Info -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-bl-lg font-bold">Customer</div>
        <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Delivery Details</h3>

        <div class="mb-3">
            <div class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Name</div>
            <div class="font-bold text-gray-800 text-lg">Chinedu Eze</div>
        </div>

        <div class="mb-3 flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100">
            <div>
                <div class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Phone</div>
                <div class="font-bold text-gray-800">0801 234 5678</div>
            </div>
            <a href="tel:08012345678" class="bg-green-100 text-green-600 h-10 w-10 rounded-full flex items-center justify-center hover:bg-green-200">
                <i class="fas fa-phone-alt"></i>
            </a>
        </div>

        <div>
            <div class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Full Address</div>
            <div class="font-bold text-gray-800 mt-1">14 Awolowo Road, Ikoyi</div>
            <div class="text-sm text-gray-600">Lagos, Nigeria</div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
        <h3 class="font-bold text-gray-800 text-lg mb-4 border-b pb-2">Order Summary</h3>

        <div class="flex justify-between items-center mb-3">
            <div class="flex items-center">
                <div class="bg-gray-100 rounded-lg h-12 w-12 flex items-center justify-center mr-3">
                    <i class="fas fa-shoe-prints text-gray-400"></i>
                </div>
                <div>
                    <div class="font-bold text-gray-800">AirForce 1 - Size 42</div>
                    <div class="text-xs text-gray-500">Qty: 1</div>
                </div>
            </div>
            <div class="font-bold text-gray-800">₦25,000</div>
        </div>

        <div class="border-t pt-3 mt-2 flex justify-between text-sm text-gray-600">
            <div>Subtotal</div>
            <div>₦23,000</div>
        </div>
        <div class="flex justify-between text-sm text-gray-600 mt-1">
            <div>Delivery (Ikoyi)</div>
            <div>₦2,000</div>
        </div>
        <div class="flex justify-between font-bold text-lg text-gray-800 mt-3 pt-3 border-t">
            <div>Total Paid</div>
            <div>₦25,000</div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto p-4 bg-white border-t border-gray-200 z-10">
        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition-all flex items-center justify-center">
            <i class="fas fa-truck mr-2"></i> Mark as Shipped
        </button>
    </div>
    <!-- Spacer for fixed footer -->
    <div class="h-16"></div>
</div>
@endsection
