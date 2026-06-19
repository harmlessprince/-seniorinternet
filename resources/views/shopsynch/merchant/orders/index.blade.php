@extends('shopsynch.layouts.app')

@section('title', 'Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="h-full bg-gray-50 flex flex-col relative">

    <!-- Header -->
    <div class="bg-white p-6 shadow-sm z-10 sticky top-0">
        <div class="flex items-center space-x-3 mb-4">
            <button onclick="window.location.href='/shopsynch/dashboard'" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h1 class="text-2xl font-bold text-gray-800">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex bg-gray-100 p-1 rounded-xl">
            <button @click="tab = 'new'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'new', 'text-gray-500': tab !== 'new'}" class="flex-1 py-2 rounded-lg text-sm transition-all relative">
                New <span class="absolute top-1 right-2 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">2</span>
            </button>
            <button @click="tab = 'shipped'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'shipped', 'text-gray-500': tab !== 'shipped'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Shipped</button>
            <button @click="tab = 'completed'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'completed', 'text-gray-500': tab !== 'completed'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Completed</button>
        </div>
    </div>

    <!-- Tab Content: New Orders -->
    <div x-show="tab === 'new'" class="p-6 space-y-4 overflow-y-auto pb-24">

        <!-- Order Card -->
        <a href="/shopsynch/orders/1" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-blue-500 transition cursor-pointer">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md">Pending Fulfillment</span>
                    <h3 class="font-bold text-gray-800 mt-2">AirForce 1 - Size 42</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 25,000</p>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-circle text-gray-400 text-lg"></i>
                    <span>Jane Doe</span>
                </div>
                <span>2 mins ago</span>
            </div>
        </a>

        <!-- Order Card -->
        <a href="/shopsynch/orders/2" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-blue-500 transition cursor-pointer">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md">Pending Fulfillment</span>
                    <h3 class="font-bold text-gray-800 mt-2">Gucci Bag Black</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 45,000</p>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-circle text-gray-400 text-lg"></i>
                    <span>Michael S.</span>
                </div>
                <span>1 hour ago</span>
            </div>
        </a>
    </div>

    <!-- Tab Content: Shipped Orders -->
    <div x-show="tab === 'shipped'" style="display: none;" class="p-6 space-y-4 overflow-y-auto pb-24">
        <div class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <i class="fas fa-truck text-2xl"></i>
            </div>
            <p class="text-gray-500 font-medium">No shipped orders yet.</p>
        </div>
    </div>

    <!-- Tab Content: Completed Orders -->
    <div x-show="tab === 'completed'" style="display: none;" class="p-6 space-y-4 overflow-y-auto pb-24">
         <!-- Completed Order Card -->
         <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 opacity-75">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-md">Completed</span>
                    <h3 class="font-bold text-gray-800 mt-2">Yeezy Slides</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 15,000</p>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-user-circle text-gray-400 text-lg"></i>
                    <span>Tunde Bakare</span>
                </div>
                <span>Yesterday</span>
            </div>
        </div>
    </div>

</div>
@endsection
