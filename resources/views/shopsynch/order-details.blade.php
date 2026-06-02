@extends('shopsynch.layout')

@section('title', 'ShopSynch - Order Details')

@section('header')
<header class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-200 sticky top-0 z-10">
    <a href="{{ route('shopsynch.orders') }}" class="mr-3 p-2 bg-gray-100 rounded-full hover:bg-gray-200">
        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="font-bold text-xl">Order #{{ $id }}</h1>
</header>
@endsection

@section('content')
<div x-data="{ status: 'new' }" class="p-4 space-y-6">

    <!-- Status Banner -->
    <div :class="status === 'new' ? 'bg-yellow-50 border-yellow-200 text-yellow-800' : 'bg-blue-50 border-blue-200 text-blue-800'" class="p-4 rounded-xl border flex items-center gap-3">
        <svg x-show="status === 'new'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <svg x-show="status === 'shipped'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <div>
            <p class="font-bold" x-text="status === 'new' ? 'Awaiting Shipment' : 'Order Shipped'"></p>
            <p class="text-sm opacity-80" x-text="status === 'new' ? 'Customer has paid successfully.' : 'Package is on the way.'"></p>
        </div>
    </div>

    <!-- Item Details -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200">
        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Item Details</h3>
        <div class="flex justify-between items-center mb-2">
            <span class="text-lg font-bold text-gray-900">Nike AirForce 1</span>
            <span class="text-lg font-bold text-gray-900">₦45,000</span>
        </div>
        <div class="flex justify-between text-sm text-gray-500 mb-4 pb-4 border-b border-gray-100">
            <span>Size 42 • Qty: 1</span>
        </div>
        <div class="flex justify-between text-sm text-gray-500 mb-2">
            <span>Subtotal</span>
            <span class="font-medium text-gray-900">₦45,000</span>
        </div>
        <div class="flex justify-between text-sm text-gray-500 mb-4 pb-4 border-b border-gray-100">
            <span>Delivery Fee</span>
            <span class="font-medium text-gray-900">₦2,500</span>
        </div>
        <div class="flex justify-between items-center">
            <span class="font-bold text-gray-900">Total Paid</span>
            <span class="text-xl font-bold text-primary">₦47,500</span>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200">
        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Customer Details</h3>

        <div class="space-y-4">
            <div class="flex items-start gap-3">
                <div class="bg-gray-100 p-2 rounded-full mt-1">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-bold text-gray-900 text-lg">Emeka Obi</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="bg-gray-100 p-2 rounded-full mt-1">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Phone (WhatsApp)</p>
                    <p class="font-bold text-gray-900 text-lg">08012345678</p>
                    <a href="https://wa.me/2348012345678" target="_blank" class="text-primary text-sm font-semibold mt-1 inline-block">Message on WhatsApp</a>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="bg-gray-100 p-2 rounded-full mt-1">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Delivery Address</p>
                    <p class="font-bold text-gray-900">12 Allen Avenue</p>
                    <p class="text-gray-700">Ikeja, Lagos State</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="pt-4" x-show="status === 'new'">
        <button @click="status = 'shipped'" class="w-full bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg flex justify-center items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
