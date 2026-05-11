@extends('layouts.app')

@section('title', 'Orders - ShopSynch')

@section('content')
<!-- Header -->
<div class="bg-white px-4 py-4 border-b border-gray-200 sticky top-0 z-10 flex flex-col">
    <div class="flex items-center mb-4">
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex space-x-1 border-b border-gray-200">
        <button class="flex-1 py-2 text-center border-b-2 border-blue-600 text-blue-600 font-medium text-sm">
            Pending (2)
        </button>
        <button class="flex-1 py-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm">
            Shipped
        </button>
        <button class="flex-1 py-2 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 font-medium text-sm">
            Completed
        </button>
    </div>
</div>

<div class="px-4 py-4 pb-24">
    <div class="space-y-4">

        <!-- Order Card 1 -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-md mb-2">New Order</span>
                    <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Chima Okoro • 08012345678</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                    <p class="text-xs text-gray-500">Today, 2:30 PM</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 mb-3 border border-gray-100">
                <p class="font-medium mb-1">Delivery Address:</p>
                <p>15 Admiralty Way, Lekki Phase 1</p>
                <p>Lagos, Nigeria</p>
            </div>

            <div class="flex space-x-2">
                <button class="flex-1 bg-blue-50 text-blue-700 border border-blue-200 py-2 rounded-lg font-medium text-sm hover:bg-blue-100">Contact</button>
                <button class="flex-1 bg-green-600 text-white py-2 rounded-lg font-medium text-sm shadow-sm hover:bg-green-700">Mark as Shipped</button>
            </div>
        </div>

        <!-- Order Card 2 -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-md mb-2">New Order</span>
                    <h3 class="font-bold text-gray-900 text-lg">Samsung S20 Case</h3>
                    <p class="text-sm text-gray-500">Bisi Adeyemi • 09098765432</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦4,500</p>
                    <p class="text-xs text-gray-500">Yesterday, 4:15 PM</p>
                </div>
            </div>

            <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-700 mb-3 border border-gray-100">
                <p class="font-medium mb-1">Delivery Address:</p>
                <p>Block B, Flat 4, 1004 Estate, Victoria Island</p>
                <p>Lagos, Nigeria</p>
            </div>

            <div class="flex space-x-2">
                <button class="flex-1 bg-blue-50 text-blue-700 border border-blue-200 py-2 rounded-lg font-medium text-sm hover:bg-blue-100">Contact</button>
                <button class="flex-1 bg-green-600 text-white py-2 rounded-lg font-medium text-sm shadow-sm hover:bg-green-700">Mark as Shipped</button>
            </div>
        </div>

    </div>
</div>

<!-- Bottom Navigation (Fixed) -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <a href="{{ route('merchant.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="#" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
</div>
@endsection
