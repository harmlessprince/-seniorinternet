@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('content')
<div class="flex flex-col h-full bg-gray-50 flex-grow relative">

    <!-- Header -->
    <div class="px-6 py-6 border-b border-gray-100 flex items-center justify-between bg-white sticky top-0 z-10">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders') }}" class="mr-4 text-gray-400 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Order #8492</h1>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
            Pending
        </span>
    </div>

    <!-- Main Content -->
    <div class="flex-grow px-6 py-6 overflow-y-auto pb-24 space-y-6">

        <!-- Order Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Items</h2>
            <div class="flex justify-between items-center mb-2">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg mr-3 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="border-t border-gray-100 mt-4 pt-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-900 font-medium">₦25,000</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Delivery Fee (Lagos Mainland)</span>
                    <span class="text-gray-900 font-medium">₦2,500</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-100 mt-2">
                    <span class="text-gray-900">Total Paid</span>
                    <span class="text-brand-600">₦27,500</span>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-400 mb-1">Name</p>
                    <p class="text-sm font-semibold text-gray-900">Jane Doe</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Phone Number</p>
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-gray-900">08012345678</p>
                        <a href="tel:08012345678" class="text-brand-600 p-2 bg-brand-50 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Delivery Address</p>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <p class="text-sm font-medium text-gray-900">14 Awolowo Way, Ikeja</p>
                        <p class="text-sm text-gray-500 mt-1">Lagos State, Nigeria</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 px-6 py-4 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all flex justify-center items-center">
            Mark as Shipped
        </button>
    </div>

</div>
@endsection