@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('content')
<!-- Header -->
<div class="bg-white p-4 shadow-sm flex justify-between items-center z-10 sticky top-0">
    <div class="flex items-center">
        <a href="{{ route('shopsynch.orders') }}" class="text-gray-500 mr-4 text-xl"><i class="fas fa-arrow-left"></i></a>
        <h1 class="font-bold text-xl text-gray-900">Order #1042</h1>
    </div>
    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
        New Order
    </span>
</div>

<div class="p-4 flex-grow overflow-y-auto space-y-6 pb-24">

    <!-- Customer Details (Crucial for logistics) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b pb-2">Customer & Delivery</h3>

        <div class="space-y-4">
            <div class="flex items-start">
                <i class="fas fa-user text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">Oluwaseun Adebayo</p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fas fa-phone text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-medium text-gray-900 flex items-center justify-between w-full">
                        0801 234 5678
                        <a href="tel:08012345678" class="text-primary bg-green-50 p-1.5 rounded-full"><i class="fas fa-phone-alt text-xs"></i></a>
                    </p>
                </div>
            </div>

            <div class="flex items-start">
                <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-5 text-center"></i>
                <div>
                    <p class="text-sm text-gray-500">Address (Lekki)</p>
                    <p class="font-medium text-gray-900">14 Admiralty Way, Lekki Phase 1, Lagos, Nigeria.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b pb-2">Order Summary</h3>

        <div class="flex items-center mb-4">
            <div class="h-16 w-16 rounded-lg bg-gray-100 object-cover overflow-hidden mr-4">
                <div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-500"><i class="fas fa-shoe-prints text-xl"></i></div>
            </div>
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500">Qty: 1</p>
            </div>
        </div>

        <div class="space-y-2 text-sm border-t pt-4">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>₦ 25,000</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Delivery (Lekki)</span>
                <span>₦ 2,500</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 text-base pt-2 border-t mt-2">
                <span>Total Paid</span>
                <span class="text-primary">₦ 27,500</span>
            </div>
            <p class="text-xs text-gray-400 text-right mt-1">Paid via Paystack • 2 mins ago</p>
        </div>
    </div>
</div>

<!-- Fixed Action Bar -->
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-4 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]" x-data="{ marking: false }">
    <button @click="marking = true; setTimeout(() => window.location.href='{{ route('shopsynch.orders') }}', 1000)" :disabled="marking" class="w-full bg-primary hover:bg-primary_dark text-white font-bold py-4 rounded-xl shadow-sm flex items-center justify-center transition-colors text-lg">
        <span x-show="!marking">Mark as Shipped</span>
        <span x-show="marking"><i class="fas fa-circle-notch fa-spin mr-2"></i> Updating...</span>
    </button>
</div>

@endsection
