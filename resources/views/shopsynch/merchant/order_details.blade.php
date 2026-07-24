@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-32">
    <!-- Top Nav -->
    <div class="px-6 py-4 flex items-center border-b border-gray-100 bg-white sticky top-0 z-10 shadow-sm">
        <button onclick="window.history.back()" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="ml-4 text-lg font-bold text-gray-900">Order #1024</h1>
        <span class="ml-auto text-xs font-semibold text-orange-500 bg-orange-50 px-2 py-1 rounded-md">Pending</span>
    </div>

    <div class="px-6 py-6 space-y-6 overflow-y-auto flex-grow">

        <!-- Transaction Summary -->
        <div class="bg-gray-50 p-5 rounded-2xl border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Transaction Summary</h3>
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-700">AirForce 1 - Size 42 (x1)</span>
                <span class="font-medium">₦40,000</span>
            </div>
            <div class="flex justify-between items-center mb-3">
                <span class="text-gray-700">Delivery Fee (Ikeja)</span>
                <span class="font-medium">₦5,000</span>
            </div>
            <div class="border-t border-gray-200 pt-3 mt-3 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-gray-900 text-lg">₦45,000</span>
            </div>
            <div class="mt-4 text-xs text-green-600 flex items-center">
                <i class="fas fa-check-circle mr-1"></i> Paid via Paystack • Oct 24, 2:30 PM
            </div>
        </div>

        <!-- Customer Details -->
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Customer Details</h3>
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <div class="flex items-start mb-4">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 mt-0.5">
                        <i class="far fa-user text-sm"></i>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Oluwaseun O.</div>
                        <div class="text-sm text-gray-600">oluwaseun@example.com</div>
                        <div class="text-sm text-blue-600 font-medium mt-1"><a href="tel:08012345678">08012345678</a></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery Address -->
        <div>
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3">Delivery Address</h3>
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex items-start">
                <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center mr-3 mt-0.5 shrink-0">
                    <i class="fas fa-map-marker-alt text-sm"></i>
                </div>
                <div>
                    <div class="font-bold text-gray-900">No 15, Allen Avenue</div>
                    <div class="text-sm text-gray-600 mt-1">Ikeja, Lagos State</div>
                    <div class="mt-3">
                        <a href="https://maps.google.com/?q=Allen+Avenue+Ikeja+Lagos" target="_blank" class="text-sm text-blue-600 font-medium inline-flex items-center">
                            Open in Maps <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Fixed Action Button -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10">
        <button class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all flex justify-center items-center">
            Mark as Shipped <i class="fas fa-truck ml-2"></i>
        </button>
    </div>
</div>
@endsection