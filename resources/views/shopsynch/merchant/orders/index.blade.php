@extends('shopsynch.layouts.app')

@section('title', 'Orders')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 h-full" x-data="{ activeTab: 'new' }">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm z-10">
        <div class="flex items-center mb-4">
            <button onclick="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="text-gray-600 mr-4">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </button>
            <h1 class="text-2xl font-bold">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-200">
            <button @click="activeTab = 'new'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'new'}" class="flex-1 py-3 text-center border-b-2 transition">
                New
                <span class="bg-blue-100 text-blue-800 text-xs py-0.5 px-2 rounded-full ml-1">2</span>
            </button>
            <button @click="activeTab = 'shipped'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'shipped'}" class="flex-1 py-3 text-center border-b-2 transition">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'completed'}" class="flex-1 py-3 text-center border-b-2 transition">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="flex-grow overflow-y-auto p-4 space-y-4">
        <!-- New Orders Tab -->
        <div x-show="activeTab === 'new'" class="space-y-4">
            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:bg-gray-50" onclick="window.location.href='{{ route('shopsynch.merchant.orders.show', ['id' => 1]) }}'">
                <div>
                    <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500 mt-1">Order #8839 • Chinedu Okafor</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:bg-gray-50" onclick="window.location.href='{{ route('shopsynch.merchant.orders.show', ['id' => 2]) }}'">
                <div>
                    <p class="font-bold text-gray-800">Nike Socks (Pack of 3)</p>
                    <p class="text-xs text-gray-500 mt-1">Order #8840 • Sarah A.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦5,000</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mt-1">Paid</span>
                </div>
            </div>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
             <div class="text-center py-10 text-gray-500">
                 <i class="fa-solid fa-box-open text-4xl mb-3 text-gray-300"></i>
                 <p>No shipped orders yet.</p>
             </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
             <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:bg-gray-50">
                <div>
                    <p class="font-bold text-gray-800">Gucci Bag - Black</p>
                    <p class="text-xs text-gray-500 mt-1">Order #8820 • Ibrahim B.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-600">₦150,000</p>
                    <span class="inline-block bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded mt-1">Delivered</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
