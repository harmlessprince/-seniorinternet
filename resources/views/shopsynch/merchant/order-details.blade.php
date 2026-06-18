@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center border-b border-gray-100 z-10">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-500 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #ORD-1029</h1>
    </div>

    <!-- Content -->
    <div class="p-6 flex-1 overflow-y-auto space-y-6">
        <!-- Status Banner -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center">
            <div class="w-10 h-10 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mr-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-yellow-800">Pending Fulfillment</h3>
                <p class="text-sm text-yellow-700">Awaiting shipment</p>
            </div>
        </div>

        <!-- Item Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="font-bold text-gray-900">Item Summary</h2>
            </div>
            <div class="p-5">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-medium text-gray-900 text-lg">AirForce 1 - Size 42</p>
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                </div>
                <p class="text-sm text-gray-500 mb-4">Quantity: 1</p>

                <div class="border-t border-gray-100 pt-4 flex justify-between items-center text-sm">
                    <span class="text-gray-500">Delivery Fee</span>
                    <span class="font-medium text-gray-900">₦2,500</span>
                </div>
                <div class="mt-2 flex justify-between items-center text-lg font-bold">
                    <span class="text-gray-900">Total Paid</span>
                    <span class="text-green-600">₦27,500</span>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="font-bold text-gray-900">Customer & Logistics</h2>
            </div>
            <div class="p-5 space-y-4">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Customer Name</p>
                    <p class="font-medium text-gray-900">Chinedu Okeke</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                    <div class="flex items-center justify-between">
                        <p class="font-medium text-gray-900">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-green-600 bg-green-50 p-2 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                    <p class="font-medium text-gray-900">14 Awolowo Road, Ikeja, Lagos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="p-6 bg-white border-t border-gray-100">
        <button class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 transition-colors text-lg" onclick="alert('Order marked as shipped. Customer notified via WhatsApp.')">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
