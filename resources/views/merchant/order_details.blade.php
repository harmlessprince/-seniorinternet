@extends('layouts.shopsynch')

@section('title', '| Order Details')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center sticky top-0 z-10">
        <a href="/merchant/orders" class="mr-4 p-2 bg-gray-100 rounded-full text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #ORD-{{ $id ?? '123' }}</h1>
    </div>

    <div class="p-6 space-y-6">
        <!-- Status -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center">
            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
            <p class="font-semibold text-yellow-800">Pending Fulfillment</p>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Items</h2>
            <div class="flex justify-between items-center mb-3">
                <div class="flex items-center">
                    <span class="font-medium">1x</span>
                    <span class="ml-3 text-gray-800">AirForce 1 - Size 42</span>
                </div>
                <span class="font-bold">₦45,000</span>
            </div>
            <div class="flex justify-between items-center mb-3 text-gray-500 text-sm">
                <span>Delivery (Lagos Island)</span>
                <span>₦3,000</span>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-100 mt-2">
                <span class="font-bold">Total Paid</span>
                <span class="font-bold text-lg text-green-600">₦48,000</span>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-1">Name</p>
                <p class="font-semibold text-gray-900">Sarah Olatunji</p>
            </div>

            <div class="mb-4">
                <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                <div class="flex justify-between items-center">
                    <p class="font-semibold text-gray-900">08012345678</p>
                    <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-lg">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                <p class="font-semibold text-gray-900 leading-relaxed">
                    14 Admiralty Way, Lekki Phase 1,<br>
                    Lagos State.
                </p>
            </div>
        </div>

        <!-- Action -->
        <button class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection