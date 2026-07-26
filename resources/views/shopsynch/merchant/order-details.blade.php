@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div x-data="{ status: 'pending' }" class="flex-grow flex flex-col bg-gray-50 h-screen overflow-hidden">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center justify-between z-10 sticky top-0 shrink-0">
        <div class="flex items-center space-x-4">
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-lg font-bold text-gray-900">Order {{ $id ?? 'ORD-123' }}</h1>
                <p class="text-xs text-gray-500">Oct 24, 2023 • 14:30</p>
            </div>
        </div>
        <span x-show="status === 'pending'" class="bg-yellow-100 text-yellow-700 py-1 px-2 rounded text-[10px] font-bold uppercase tracking-wider">Pending</span>
        <span x-show="status === 'shipped'" class="bg-blue-100 text-blue-700 py-1 px-2 rounded text-[10px] font-bold uppercase tracking-wider" style="display: none;">Shipped</span>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow overflow-y-auto p-4 pb-28 space-y-4">

        <!-- Customer Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3 uppercase tracking-wider">Customer Details</h2>
            <div class="space-y-3">
                <div class="flex items-start">
                    <i class="far fa-user text-gray-400 mt-1 mr-3 w-4"></i>
                    <div>
                        <p class="text-xs text-gray-500">Name</p>
                        <p class="font-medium text-gray-900">Chidi Okeke</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-phone-alt text-gray-400 mt-1 mr-3 w-4"></i>
                    <div>
                        <p class="text-xs text-gray-500">Phone</p>
                        <a href="tel:08012345678" class="font-medium text-primary hover:underline">080 1234 5678</a>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-4"></i>
                    <div>
                        <p class="text-xs text-gray-500">Delivery Address</p>
                        <p class="font-medium text-gray-900">14 Admiralty Way, Lekki Phase 1</p>
                        <p class="text-sm text-gray-600">Lagos State, Nigeria</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-800 border-b border-gray-100 pb-2 mb-3 uppercase tracking-wider">Order Summary</h2>

            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                        <i class="fas fa-shoe-prints text-gray-400"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">Nike AirForce 1</p>
                        <p class="text-xs text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-semibold text-gray-900">₦45,000</p>
            </div>

            <div class="space-y-2 text-sm pt-4 border-t border-gray-100">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery (Lekki)</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-900 pt-2">
                    <span>Total Paid</span>
                    <span class="text-primary">₦47,500</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Actions -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 z-20 flex space-x-3">
        <a href="https://wa.me/2348012345678" target="_blank" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 rounded-xl flex justify-center items-center space-x-2 transition-colors">
            <i class="fab fa-whatsapp text-[#25D366] text-xl"></i>
            <span>Message</span>
        </a>
        <button
            @click="status = 'shipped'"
            x-show="status === 'pending'"
            class="flex-[2] bg-primary hover:bg-emerald-600 text-white font-bold py-3 rounded-xl shadow-md active:scale-95 transition-all">
            Mark as Shipped
        </button>
        <button
            disabled
            x-show="status === 'shipped'"
            style="display: none;"
            class="flex-[2] bg-gray-300 text-gray-500 font-bold py-3 rounded-xl cursor-not-allowed">
            <i class="fas fa-check mr-2"></i> Shipped
        </button>
    </div>
</div>
@endsection
