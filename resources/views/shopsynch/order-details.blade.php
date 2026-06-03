@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-24" x-data="{ status: 'pending' }">
    <!-- Header -->
    <div class="bg-white p-4 border-b flex items-center shadow-sm sticky top-0 z-10">
        <a href="{{ route('shopsynch.orders') }}" class="mr-4 text-gray-600 hover:text-black">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Order #ORD-5928</h1>
    </div>

    <!-- Status Banner -->
    <div class="bg-yellow-50 border-b border-yellow-100 p-4 flex items-center justify-between" x-show="status === 'pending'">
        <div class="flex items-center space-x-2 text-yellow-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-semibold text-sm">Awaiting Fulfillment</span>
        </div>
        <span class="text-xs text-yellow-600 font-medium">Paid Today, 10:45 AM</span>
    </div>

    <div class="bg-green-50 border-b border-green-100 p-4 flex items-center justify-between" x-show="status === 'shipped'" x-cloak>
        <div class="flex items-center space-x-2 text-green-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-semibold text-sm">Order Shipped</span>
        </div>
    </div>

    <div class="p-4 space-y-6">
        <!-- Items -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">Item Details</h3>
            <div class="flex justify-between items-center mb-2">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-md flex items-center justify-center text-xl">👟</div>
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦22,500</p>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-50 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦22,500</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee (Ikeja)</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t border-gray-50">
                    <span>Total Paid</span>
                    <span class="text-green-600">₦25,000</span>
                </div>
            </div>
        </div>

        <!-- Customer & Logistics -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b pb-2">Delivery Information</h3>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Customer Name</p>
                    <p class="font-semibold text-gray-900 text-lg">John Doe</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Phone Number <span class="text-red-500">*</span></p>
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-gray-900 text-xl tracking-wide">0801 234 5678</p>
                        <a href="tel:08012345678" class="bg-green-100 text-green-700 p-2 rounded-full hover:bg-green-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-500 mb-1">Full Address <span class="text-red-500">*</span></p>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <p class="text-gray-900 font-medium leading-relaxed">
                            No 15, Awolowo Way,<br>
                            Off Allen Avenue,<br>
                            Ikeja, Lagos State.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white border-t p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full bg-black text-white font-semibold py-4 px-4 rounded-xl shadow hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors text-lg">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
