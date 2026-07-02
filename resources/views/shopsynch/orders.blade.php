@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ currentTab: 'new' }" class="h-full flex flex-col bg-gray-50 pb-20">
    <!-- Header -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 sticky top-0 z-20">
        <h1 class="text-xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2">
            <button @click="currentTab = 'new'" :class="{'bg-gray-900 text-white': currentTab === 'new', 'bg-gray-100 text-gray-600': currentTab !== 'new'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                New <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">2</span>
            </button>
            <button @click="currentTab = 'shipped'" :class="{'bg-gray-900 text-white': currentTab === 'shipped', 'bg-gray-100 text-gray-600': currentTab !== 'shipped'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                Shipped
            </button>
            <button @click="currentTab = 'completed'" :class="{'bg-gray-900 text-white': currentTab === 'completed', 'bg-gray-100 text-gray-600': currentTab !== 'completed'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="p-6 overflow-y-auto flex-grow space-y-4">

        <!-- New Orders Tab -->
        <div x-show="currentTab === 'new'" class="space-y-4">
            <a href="{{ route('shopsynch.orders.show', ['id' => 1]) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-yellow-400"></div>
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-xs text-gray-500 block mb-1">Order #ORD-1092 • 10 mins ago</span>
                        <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                    </div>
                    <span class="font-bold text-gray-900 bg-gray-100 px-2 py-1 rounded">₦25,000</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 text-gray-400"></i> Oluwaseun Adeyemi
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.show', ['id' => 3]) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-yellow-400"></div>
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-xs text-gray-500 block mb-1">Order #ORD-1091 • 1 hour ago</span>
                        <h3 class="font-bold text-gray-900 text-lg">Zara Summer Dress</h3>
                    </div>
                    <span class="font-bold text-gray-900 bg-gray-100 px-2 py-1 rounded">₦15,000</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 text-gray-400"></i> Chioma Okeke
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="currentTab === 'shipped'" class="space-y-4" style="display: none;">
            <a href="{{ route('shopsynch.orders.show', ['id' => 2]) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-blue-400"></div>
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-xs text-gray-500 block mb-1">Order #ORD-1090 • Yesterday</span>
                        <h3 class="font-bold text-gray-900 text-lg">Gucci Bag Mini</h3>
                    </div>
                    <span class="font-bold text-gray-900 bg-gray-100 px-2 py-1 rounded">₦20,000</span>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 text-gray-400"></i> Ngozi Eze
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="currentTab === 'completed'" class="space-y-4" style="display: none;">
            <div class="text-center py-10 text-gray-500">
                <i class="fa-solid fa-box-open text-4xl mb-3 text-gray-300"></i>
                <p>No completed orders yet.</p>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-50">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-xs font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center p-2 text-blue-600">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-xs font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-truck text-xl mb-1"></i>
            <span class="text-xs font-medium">Delivery</span>
        </a>
    </div>
</div>
@endsection
