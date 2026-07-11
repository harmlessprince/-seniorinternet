@extends('shopsynch.layouts.app')

@section('title', 'Order Details - ShopSynch')

@section('content')
<div class="flex flex-col h-full bg-gray-50">

    <!-- Top Navigation -->
    <div class="bg-white px-6 pt-6 pb-4 flex items-center justify-between border-b border-gray-100 sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders') }}" class="text-gray-500 hover:text-gray-800 text-lg mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-bold text-gray-800">Order #{{ $id }}</h1>
        </div>
        <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-3 py-1 rounded-full">Pending</span>
    </div>

    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto p-6 space-y-6 no-scrollbar pb-32">

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-3 mb-3">Items Ordered</h3>
            <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg mr-3 flex items-center justify-center">
                        <i class="fas fa-box text-gray-400"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Gucci Bag - Black</p>
                        <p class="text-xs text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-800 text-sm">₦50,000</p>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 space-y-2">
                <div class="flex justify-between text-xs text-gray-500">
                    <span>Subtotal</span>
                    <span>₦50,000</span>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <span>Delivery (Lagos Island)</span>
                    <span>₦2,000</span>
                </div>
                <div class="flex justify-between font-bold text-gray-800 text-sm pt-2">
                    <span>Total Paid</span>
                    <span class="text-blue-600">₦52,000</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-3 mb-3">Customer Details</h3>

            <div class="space-y-4">
                <div class="flex items-start">
                    <i class="fas fa-user text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Name</p>
                        <p class="font-bold text-sm text-gray-800">Chioma Okeke</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <i class="fas fa-phone-alt text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Phone Number</p>
                        <a href="tel:08012345678" class="font-bold text-sm text-blue-600">0801 234 5678</a>
                    </div>
                    <a href="https://wa.me/2348012345678" target="_blank" class="ml-auto bg-green-100 text-green-600 p-2 rounded-lg hover:bg-green-200 transition">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Delivery Address</p>
                        <p class="font-bold text-sm text-gray-800 leading-tight">14 Admiralty Way, Lekki Phase 1<br>Lagos Island, Lagos State</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white p-6 border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-4 px-4 rounded-xl shadow-md transition flex justify-center items-center">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection