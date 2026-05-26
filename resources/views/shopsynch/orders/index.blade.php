@extends('shopsynch.layouts.app')

@section('title', 'Orders - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50" x-data="{ currentTab: 'new' }">
    <!-- Header -->
    <div class="bg-white p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <a href="/shopsynch/dashboard" class="mr-4 text-gray-500 hover:text-black transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Orders</h1>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex px-4 pt-4 pb-2 bg-white space-x-2 overflow-x-auto shadow-sm">
        <button @click="currentTab = 'new'" :class="{'bg-black text-white': currentTab === 'new', 'bg-gray-100 text-gray-600': currentTab !== 'new'}" class="px-5 py-2 rounded-full text-sm font-bold whitespace-nowrap transition">
            New (2)
        </button>
        <button @click="currentTab = 'shipped'" :class="{'bg-black text-white': currentTab === 'shipped', 'bg-gray-100 text-gray-600': currentTab !== 'shipped'}" class="px-5 py-2 rounded-full text-sm font-bold whitespace-nowrap transition">
            Shipped (1)
        </button>
        <button @click="currentTab = 'completed'" :class="{'bg-black text-white': currentTab === 'completed', 'bg-gray-100 text-gray-600': currentTab !== 'completed'}" class="px-5 py-2 rounded-full text-sm font-bold whitespace-nowrap transition">
            Completed (12)
        </button>
    </div>

    <!-- Order Lists -->
    <div class="p-4 flex-1 overflow-y-auto">

        <!-- New Orders Tab -->
        <div x-show="currentTab === 'new'" class="space-y-4">
            <!-- Order Card 1 -->
            <a href="/shopsynch/orders/1" class="block bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500 mt-1">Ngozi Adeleke</p>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">New</span>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-50">
                    <p class="font-bold text-lg">₦45,000</p>
                    <p class="text-xs text-gray-400 font-medium">Paid 2 mins ago</p>
                </div>
            </a>

            <!-- Order Card 3 -->
            <a href="/shopsynch/orders/3" class="block bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Vintage Denim Jacket</p>
                        <p class="text-sm text-gray-500 mt-1">Tunde Bakare</p>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">New</span>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-50">
                    <p class="font-bold text-lg">₦15,500</p>
                    <p class="text-xs text-gray-400 font-medium">Paid 1 hr ago</p>
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="currentTab === 'shipped'" class="space-y-4" style="display: none;">
            <!-- Order Card 2 -->
            <a href="/shopsynch/orders/2" class="block bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Samsung Galaxy S21 Case</p>
                        <p class="text-sm text-gray-500 mt-1">Ibrahim Musa</p>
                    </div>
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">Shipped</span>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-50">
                    <p class="font-bold text-lg">₦8,500</p>
                    <p class="text-xs text-gray-400 font-medium">Yesterday</p>
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="currentTab === 'completed'" class="space-y-4" style="display: none;">
            <!-- Order Card 4 -->
            <a href="/shopsynch/orders/4" class="block bg-white p-5 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition opacity-75">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Nike Socks (3-Pack)</p>
                        <p class="text-sm text-gray-500 mt-1">Sarah Johnson</p>
                    </div>
                    <span class="bg-gray-100 text-gray-800 text-xs font-bold px-3 py-1 rounded-full">Completed</span>
                </div>
                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-50">
                    <p class="font-bold text-lg">₦4,000</p>
                    <p class="text-xs text-gray-400 font-medium">Oct 12, 2023</p>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
