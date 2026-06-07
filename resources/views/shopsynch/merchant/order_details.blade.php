@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-20" x-data="{ status: 'pending' }">
    <!-- Header -->
    <header class="bg-white px-4 py-4 border-b border-gray-100 flex items-center z-10 sticky top-0 shadow-sm">
        <a href="/shopsynch/orders" class="mr-4 p-2 -ml-2 text-gray-800 hover:bg-gray-50 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #ORD-8392</h1>
    </header>

    <main class="flex-1 px-4 py-6 overflow-y-auto">
        <!-- Status Banner -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex items-center" x-show="status === 'pending'">
            <div class="bg-yellow-100 p-2 rounded-full mr-3 text-yellow-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="font-bold text-yellow-900">Awaiting Fulfillment</p>
                <p class="text-xs text-yellow-700">Customer has paid. Please ship this item.</p>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center" x-show="status === 'shipped'" style="display: none;">
            <div class="bg-blue-100 p-2 rounded-full mr-3 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <p class="font-bold text-blue-900">Marked as Shipped</p>
                <p class="text-xs text-blue-700">This order is on its way to the customer.</p>
            </div>
        </div>

        <!-- Customer & Logistics details -->
        <h2 class="text-lg font-bold text-gray-900 mb-3">Delivery Information</h2>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
            <div class="mb-4">
                <p class="text-xs text-gray-500 font-medium mb-1 uppercase tracking-wider">Customer Name</p>
                <p class="font-bold text-gray-900 text-lg">John Doe</p>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 font-medium mb-1 uppercase tracking-wider">Phone Number</p>
                <div class="flex items-center justify-between">
                    <p class="font-bold text-gray-900 text-lg">08012345678</p>
                    <a href="tel:08012345678" class="text-shopsynch-600 bg-shopsynch-50 p-2 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs text-gray-500 font-medium mb-1 uppercase tracking-wider">Full Address</p>
                <p class="font-medium text-gray-800 bg-gray-50 p-3 rounded-lg border border-gray-100">
                    12 Bode Thomas St<br>
                    Surulere<br>
                    Lagos State
                </p>
            </div>
        </div>

        <!-- Order Summary -->
        <h2 class="text-lg font-bold text-gray-900 mb-3">Order Summary</h2>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <p class="font-bold text-gray-900">₦42,000</p>
            </div>

            <div class="border-t border-dashed border-gray-200 pt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <p class="text-gray-500">Subtotal</p>
                    <p class="font-medium">₦42,000</p>
                </div>
                <div class="flex justify-between text-sm">
                    <p class="text-gray-500">Delivery Fee (Surulere)</p>
                    <p class="font-medium">₦3,000</p>
                </div>
            </div>

            <div class="border-t border-gray-200 mt-4 pt-4 flex justify-between">
                <p class="font-bold text-gray-900 text-lg">Total Paid</p>
                <p class="font-bold text-shopsynch-600 text-xl">₦45,000</p>
            </div>
        </div>
    </main>

    <!-- Action Bar -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 z-20 pb-safe" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full bg-gray-900 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95 text-lg">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection