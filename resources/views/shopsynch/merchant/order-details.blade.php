@extends('shopsynch.layouts.app')

@section('title', 'Order Details')

@section('content')
    <!-- Header -->
    <header class="bg-white p-4 border-b border-gray-200 flex items-center gap-3 shadow-sm z-10">
        <a href="/shopsynch/orders" class="text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold">Order #1024</h1>
        <span class="ml-auto text-[10px] font-bold text-white bg-blue-500 px-2 py-1 rounded-full">New Order</span>
    </header>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto bg-gray-50 p-4 pb-32" x-data="{ isUpdating: false, markedShipped: false }">

        <!-- Transaction Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Item Details</h2>
            <div class="flex items-center gap-4 mb-4">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900">Nike Air Force 1</h3>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-3 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-900">₦45,000</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Delivery Fee</span>
                    <span class="font-medium text-gray-900">₦2,500</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-gray-100 font-bold text-lg">
                    <span>Total Paid</span>
                    <span class="text-green-600">₦47,500</span>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-end gap-1 text-xs text-green-600 font-medium bg-green-50 p-2 rounded-lg">
                <i class="fas fa-shield-check"></i> Paid via Paystack • 2 hours ago
            </div>
        </div>

        <!-- Customer & Logistics Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Delivery Information</h2>

            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Customer Name</p>
                        <p class="font-bold text-gray-900">John Doe</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-phone text-sm"></i>
                    </div>
                    <div class="w-full flex justify-between items-center">
                        <div>
                            <p class="text-xs text-gray-500 mb-0.5">Phone Number</p>
                            <p class="font-bold text-gray-900">0801 234 5678</p>
                        </div>
                        <a href="tel:08012345678" class="text-blue-600 bg-blue-50 w-8 h-8 rounded-full flex items-center justify-center hover:bg-blue-100">
                            <i class="fas fa-phone-alt text-xs"></i>
                        </a>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Delivery Address</p>
                        <p class="font-bold text-gray-900 leading-tight">15 Example Street, Off Admiralty Way<br>Lekki Phase 1<br>Lagos State</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Action Bar -->
        <div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-10" x-show="!markedShipped">
            <button @click="isUpdating = true; setTimeout(() => { isUpdating = false; markedShipped = true; }, 1000)"
                    :disabled="isUpdating"
                    class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition flex justify-center items-center gap-2 text-lg">
                <span x-show="!isUpdating">Mark as Shipped</span>
                <span x-show="isUpdating"><i class="fas fa-circle-notch fa-spin"></i> Updating...</span>
            </button>
        </div>

        <div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-10 text-center" x-show="markedShipped" style="display: none;">
            <div class="text-green-600 font-bold flex items-center justify-center gap-2 py-4">
                <i class="fas fa-check-circle text-xl"></i> Order marked as shipped
            </div>
        </div>

    </main>
@endsection