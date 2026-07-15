@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-24 relative" x-data="{ isShipping: false, isShipped: false }">

    <!-- Top Bar -->
    <div class="bg-white p-4 shadow-sm z-10 sticky top-0 flex items-center">
        <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-900 flex-grow">Order #ORD-8923</h1>
        <span class="text-[10px] px-2 py-1 rounded font-medium" :class="isShipped ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800'" x-text="isShipped ? 'Shipped' : 'Pending'"></span>
    </div>

    <!-- Order Content -->
    <div class="p-4 space-y-4 flex-grow overflow-y-auto">

        <!-- Summary Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-800 mb-3 border-b border-gray-50 pb-2">Item Details</h2>
            <div class="flex items-center space-x-3 mb-2">
                <div class="bg-gray-100 w-12 h-12 rounded-lg flex items-center justify-center text-gray-400">
                    <i class="fa-solid fa-image"></i>
                </div>
                <div class="flex-grow">
                    <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Qty: 1</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">₦45,000</p>
                </div>
            </div>
            <div class="flex justify-between items-center text-sm pt-2">
                <span class="text-gray-500">Delivery Fee</span>
                <span class="font-medium text-gray-900">₦2,500</span>
            </div>
            <div class="flex justify-between items-center text-base font-bold pt-2 mt-2 border-t border-gray-100">
                <span>Total Paid</span>
                <span class="text-green-600">₦47,500</span>
            </div>
            <div class="text-[10px] text-gray-400 text-right mt-1">Paid on Oct 24, 2023 at 2:15 PM</div>
        </div>

        <!-- Customer Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-800 mb-3 border-b border-gray-50 pb-2">Customer Information</h2>

            <div class="space-y-3">
                <div class="flex items-start">
                    <i class="fa-regular fa-user text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="text-sm font-medium text-gray-900">Oluwaseun Babatunde</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-solid fa-phone text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="text-sm font-medium text-gray-900 flex items-center justify-between w-full">
                            08123456789
                            <a href="tel:08123456789" class="text-green-600 ml-2"><i class="fa-solid fa-phone-volume"></i></a>
                            <a href="https://wa.me/2348123456789" target="_blank" class="text-[#25D366] ml-3"><i class="fa-brands fa-whatsapp text-lg"></i></a>
                        </p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fa-regular fa-envelope text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="text-sm font-medium text-gray-900">oluwaseun.b@example.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivery Address Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
            <h2 class="text-sm font-bold text-gray-800 mb-3 border-b border-gray-50 pb-2">Delivery Address</h2>
            <div class="flex items-start">
                <i class="fa-solid fa-location-dot text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                <div>
                    <p class="text-sm font-medium text-gray-900">12 Admiralty Way, Phase 1</p>
                    <p class="text-sm text-gray-600">Lekki Phase 1</p>
                    <p class="text-sm text-gray-600">Lagos State, Nigeria</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Area -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 pb-safe z-20 shadow-[0_-4px_15px_-3px_rgba(0,0,0,0.1)]" x-show="!isShipped">
        <button
            @click="isShipping = true; setTimeout(() => { isShipping = false; isShipped = true; }, 1500)"
            :disabled="isShipping"
            class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-all duration-200 focus:outline-none flex justify-center items-center bg-gray-900 hover:bg-black"
        >
            <span x-show="!isShipping">Mark as Shipped</span>
            <span x-show="isShipping" style="display: none;">
                <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Updating...
            </span>
        </button>
    </div>

</div>
@endsection