@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<!-- Header -->
<div class="bg-white p-4 flex items-center border-b border-gray-200 shadow-sm z-10">
    <a href="/shopsynch/merchant/dashboard" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Orders</h1>
</div>

<!-- Tabs -->
<div class="bg-white flex justify-around border-b border-gray-200">
    <button class="py-3 px-4 border-b-2 border-indigo-600 text-indigo-600 font-bold text-sm">New</button>
    <button class="py-3 px-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm">Shipped</button>
    <button class="py-3 px-4 border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm">Completed</button>
</div>

<div class="flex-grow p-4 overflow-y-auto space-y-4">
    <!-- Order Card 1 (Detailed) -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex justify-between items-start mb-3 pb-3 border-b border-gray-100">
            <div>
                <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Ord #1029 • 2h ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-lg text-gray-900">₦ 45,000</p>
                <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending</span>
            </div>
        </div>

        <div class="mb-4">
            <p class="text-sm font-medium text-gray-700 mb-1">Customer Details</p>
            <div class="bg-gray-50 p-3 rounded-lg text-sm text-gray-600">
                <p class="font-bold text-gray-800">Sarah O.</p>
                <p>08012345678</p>
                <p class="mt-1">15 Admiralty Way, Lekki Phase 1, Lagos</p>
            </div>
        </div>

        <button class="w-full bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold py-3 px-4 rounded-lg transition-colors text-sm border border-indigo-100">
            Mark as Shipped
        </button>
    </div>

    <!-- Order Card 2 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex justify-between items-start mb-3 pb-3 border-b border-gray-100">
            <div>
                <p class="font-bold text-gray-800">IPhone 13 Pro Case</p>
                <p class="text-xs text-gray-500">Ord #1028 • 1 day ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-lg text-gray-900">₦ 12,000</p>
                <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending</span>
            </div>
        </div>

        <div class="mb-4">
            <p class="text-sm font-medium text-gray-700 mb-1">Customer Details</p>
            <div class="bg-gray-50 p-3 rounded-lg text-sm text-gray-600">
                <p class="font-bold text-gray-800">Chinedu E.</p>
                <p>09087654321</p>
                <p class="mt-1">Plot 4, Allen Avenue, Ikeja, Lagos</p>
            </div>
        </div>

        <button class="w-full bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-bold py-3 px-4 rounded-lg transition-colors text-sm border border-indigo-100">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection