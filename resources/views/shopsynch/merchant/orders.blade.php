@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50" x-data="{ currentTab: 'new' }">

    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center z-10 relative">
        <a href="/shopsynch/merchant/dashboard" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 px-4 flex justify-between">
        <button @click="currentTab = 'new'"
                :class="{'border-black text-black': currentTab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'new'}"
                class="py-4 border-b-2 font-medium text-sm transition-colors flex-1 text-center">
            New
        </button>
        <button @click="currentTab = 'shipped'"
                :class="{'border-black text-black': currentTab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'shipped'}"
                class="py-4 border-b-2 font-medium text-sm transition-colors flex-1 text-center">
            Shipped
        </button>
        <button @click="currentTab = 'completed'"
                :class="{'border-black text-black': currentTab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'completed'}"
                class="py-4 border-b-2 font-medium text-sm transition-colors flex-1 text-center">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="flex-1 p-4 overflow-y-auto">
        <!-- New Orders Tab -->
        <div x-show="currentTab === 'new'" class="space-y-4">
            <a href="/shopsynch/merchant/orders/details" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="font-bold text-gray-900">₦25,000</p>
                </div>
                <p class="text-sm text-gray-600 mb-1">Jane Doe</p>
                <div class="flex justify-between items-center mt-3">
                    <p class="text-xs text-gray-400">Paid: Oct 24, 10:30 AM</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full">Pending Fulfillment</span>
                </div>
            </a>
             <a href="/shopsynch/merchant/orders/details" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-bold text-gray-900">Gucci Bag Replica</p>
                    <p class="font-bold text-gray-900">₦15,500</p>
                </div>
                <p class="text-sm text-gray-600 mb-1">Chuka Obi</p>
                <div class="flex justify-between items-center mt-3">
                    <p class="text-xs text-gray-400">Paid: Oct 24, 09:15 AM</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full">Pending Fulfillment</span>
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="currentTab === 'shipped'" class="space-y-4" style="display: none;">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-bold text-gray-900">Vintage Sunglasses</p>
                    <p class="font-bold text-gray-900">₦4,500</p>
                </div>
                <p class="text-sm text-gray-600 mb-1">Aisha Bello</p>
                <div class="flex justify-between items-center mt-3">
                    <p class="text-xs text-gray-400">Shipped: Oct 23</p>
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full">Shipped</span>
                </div>
            </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="currentTab === 'completed'" class="space-y-4" style="display: none;">
             <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-60">
                <div class="flex justify-between items-start mb-2">
                    <p class="font-bold text-gray-900">Samsung S20 Case</p>
                    <p class="font-bold text-gray-900">₦3,000</p>
                </div>
                <p class="text-sm text-gray-600 mb-1">Musa Ahmed</p>
                <div class="flex justify-between items-center mt-3">
                    <p class="text-xs text-gray-400">Completed: Oct 20</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded-full">Completed</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
