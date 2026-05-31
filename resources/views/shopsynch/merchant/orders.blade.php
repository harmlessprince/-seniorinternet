@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen relative pb-24" x-data="{ activeTab: 'new' }">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 sticky top-0 z-10">
        <div class="flex items-center gap-4 mb-4">
            <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-2 overflow-x-auto no-scrollbar">
            <button @click="activeTab = 'new'"
                    :class="activeTab === 'new' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'"
                    class="px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                New (3)
            </button>
            <button @click="activeTab = 'shipped'"
                    :class="activeTab === 'shipped' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'"
                    class="px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                Shipped
            </button>
            <button @click="activeTab = 'completed'"
                    :class="activeTab === 'completed' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'"
                    class="px-5 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                Completed
            </button>
        </div>
    </header>

    <!-- Orders List -->
    <div class="p-6 space-y-4">

        <!-- New Orders Tab -->
        <div x-show="activeTab === 'new'" class="space-y-4">
            <!-- Order Card -->
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 1045]) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-md font-semibold mb-2">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                        <p class="text-sm text-gray-500">Ord #1045 • Jane Doe</p>
                    </div>
                    <p class="font-bold text-lg text-gray-900">₦45,000</p>
                </div>
                <div class="border-t border-gray-50 pt-3 flex justify-between items-center text-sm text-gray-500">
                    <span>Paid 10 mins ago</span>
                    <span class="text-blue-600 font-medium">View Details &rarr;</span>
                </div>
            </a>

            <!-- Order Card -->
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 1044]) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-md font-semibold mb-2">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900">Iphone 13 Pro Case</h3>
                        <p class="text-sm text-gray-500">Ord #1044 • Michael Okon</p>
                    </div>
                    <p class="font-bold text-lg text-gray-900">₦15,000</p>
                </div>
                <div class="border-t border-gray-50 pt-3 flex justify-between items-center text-sm text-gray-500">
                    <span>Paid 2 hrs ago</span>
                    <span class="text-blue-600 font-medium">View Details &rarr;</span>
                </div>
            </a>
        </div>

        <!-- Shipped Tab (Empty State Mock) -->
        <div x-show="activeTab === 'shipped'" class="py-10 text-center" style="display: none;">
            <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No shipped orders yet.</p>
        </div>

        <!-- Completed Tab (Empty State Mock) -->
        <div x-show="activeTab === 'completed'" class="py-10 text-center" style="display: none;">
             <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-gray-500 font-medium">No completed orders yet.</p>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 flex justify-around items-center z-40">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-400 hover:text-gray-800 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs font-semibold">Home</span>
        </a>
        <a href="#" class="text-blue-600 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span class="text-xs font-semibold">Orders</span>
        </a>
        <a href="{{ route('shopsynch.merchant.delivery_settings') }}" class="text-gray-400 hover:text-gray-800 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="text-xs font-semibold">Settings</span>
        </a>
    </div>
</div>
@endsection