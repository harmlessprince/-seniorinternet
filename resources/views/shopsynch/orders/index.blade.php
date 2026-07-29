@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Orders')

@section('header')
<header class="p-4 bg-white border-b border-gray-100 flex items-center justify-between sticky top-0 z-10">
    <h1 class="text-xl font-bold text-gray-900 ml-2">Orders</h1>
    <button class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 rounded-full transition-colors">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
</header>
@endsection

@section('content')
<div class="flex-1 flex flex-col" x-data="{ activeTab: 'new' }">

    <!-- Custom Tabs -->
    <div class="bg-white border-b border-gray-200 px-2 sticky top-0 z-10 pt-2 shadow-sm">
        <nav class="flex space-x-1" aria-label="Tabs">
            <button @click="activeTab = 'new'"
                :class="activeTab === 'new' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="w-1/3 py-3 px-1 text-center border-b-2 text-sm transition-colors flex items-center justify-center gap-1.5">
                New
                <span class="bg-blue-100 text-blue-600 py-0.5 px-2 rounded-full text-[10px] font-bold">3</span>
            </button>
            <button @click="activeTab = 'shipped'"
                :class="activeTab === 'shipped' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="w-1/3 py-3 px-1 text-center border-b-2 text-sm transition-colors font-medium">
                Shipped
            </button>
            <button @click="activeTab = 'completed'"
                :class="activeTab === 'completed' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="w-1/3 py-3 px-1 text-center border-b-2 text-sm transition-colors font-medium">
                Completed
            </button>
        </nav>
    </div>

    <!-- Tab Content -->
    <div class="p-4 flex-1 pb-24">

        <!-- New Orders List -->
        <div x-show="activeTab === 'new'" class="space-y-4">

            <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-1234']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending Fulfillment
                    </span>
                    <span class="text-xs text-gray-500">2 mins ago</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-600 mt-1"><i class="fa-regular fa-user mr-1 text-gray-400"></i> Sarah Jenkins</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-1235']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending Fulfillment
                    </span>
                    <span class="text-xs text-gray-500">1 hr ago</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">iPhone 13 Case</p>
                        <p class="text-sm text-gray-600 mt-1"><i class="fa-regular fa-user mr-1 text-gray-400"></i> Tobi O.</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦5,000</p>
                </div>
            </a>

             <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-1236']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending Fulfillment
                    </span>
                    <span class="text-xs text-gray-500">3 hrs ago</span>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">JBL Speaker</p>
                        <p class="text-sm text-gray-600 mt-1"><i class="fa-regular fa-user mr-1 text-gray-400"></i> Michael A.</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦40,000</p>
                </div>
            </a>

        </div>

        <!-- Shipped Orders List -->
        <div x-show="activeTab === 'shipped'" style="display: none;">
            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-truck-fast text-2xl text-gray-300"></i>
                </div>
                <p class="text-sm">No shipped orders yet.</p>
            </div>
        </div>

        <!-- Completed Orders List -->
        <div x-show="activeTab === 'completed'" style="display: none;">
            <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="fa-solid fa-check-double text-2xl text-gray-300"></i>
                </div>
                <p class="text-sm">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection

@section('footer')
<!-- Bottom Navigation -->
<nav class="bg-white border-t border-gray-200 flex justify-around p-3 pb-6 sm:pb-3 shrink-0 relative z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-house mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-list-check mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-truck-fast mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</nav>
@endsection
