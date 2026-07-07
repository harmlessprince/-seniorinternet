@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Orders</h1>
    </div>
@endsection

@section('content')
<div x-data="{ activeTab: 'pending' }" class="space-y-4">

    <!-- Tabs -->
    <div class="flex space-x-2 bg-gray-200 p-1 rounded-xl sticky top-0 z-10">
        <button @click="activeTab = 'pending'" :class="{'bg-white shadow-sm font-bold text-gray-900': activeTab === 'pending', 'text-gray-500 font-medium': activeTab !== 'pending'}" class="flex-1 py-2 px-1 rounded-lg text-sm transition">
            New <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">2</span>
        </button>
        <button @click="activeTab = 'shipped'" :class="{'bg-white shadow-sm font-bold text-gray-900': activeTab === 'shipped', 'text-gray-500 font-medium': activeTab !== 'shipped'}" class="flex-1 py-2 px-1 rounded-lg text-sm transition">Shipped</button>
        <button @click="activeTab = 'completed'" :class="{'bg-white shadow-sm font-bold text-gray-900': activeTab === 'completed', 'text-gray-500 font-medium': activeTab !== 'completed'}" class="flex-1 py-2 px-1 rounded-lg text-sm transition">Done</button>
    </div>

    <!-- Pending Tab Content -->
    <div x-show="activeTab === 'pending'" class="space-y-3">

        <!-- Order Card -->
        <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Ord #8923 • 2h ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full uppercase tracking-wider">Awaiting Shipping</span>
                </div>
            </div>
            <div class="border-t border-gray-50 pt-2 mt-2">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-solid fa-user mr-2 text-gray-400"></i> Chuka Obi
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-1">
                    <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Lekki Phase 1, Lagos
                </div>
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">Custom Wig (18")</h3>
                    <p class="text-sm text-gray-500">Ord #8922 • Yesterday</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦85,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full uppercase tracking-wider">Awaiting Shipping</span>
                </div>
            </div>
            <div class="border-t border-gray-50 pt-2 mt-2">
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-solid fa-user mr-2 text-gray-400"></i> Sarah Babatunde
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-1">
                    <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Ikeja, Lagos
                </div>
            </div>
        </a>
    </div>

    <!-- Shipped Tab Content -->
    <div x-show="activeTab === 'shipped'" style="display: none;" class="space-y-3">
        <!-- Order Card -->
        <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">Nike Shorts (Black)</h3>
                    <p class="text-sm text-gray-500">Ord #8921 • 3 days ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦12,500</p>
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full uppercase tracking-wider">In Transit</span>
                </div>
            </div>
        </a>
    </div>

    <!-- Completed Tab Content -->
    <div x-show="activeTab === 'completed'" style="display: none;" class="space-y-3">
        <div class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400 text-2xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <p class="text-gray-500 font-medium">No completed orders yet.</p>
        </div>
    </div>

</div>
@endsection
