@extends('shopsynch.layouts.main')

@section('title', 'Orders')

@section('header')
    <div class="flex items-center space-x-3 w-full">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800 tracking-tight flex-1 text-center pr-10">Orders</h1>
    </div>
@endsection

@section('content')
<div x-data="{ tab: 'new' }" class="space-y-4">

    <!-- Tab Navigation -->
    <div class="flex space-x-2 bg-gray-100 p-1 rounded-xl sticky top-0 z-10">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-all flex items-center justify-center space-x-1">
            <span>New</span>
            <span class="w-5 h-5 bg-indigo-100 text-indigo-700 rounded-full text-[10px] flex items-center justify-center">2</span>
        </button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-all">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-xs sm:text-sm font-semibold rounded-lg transition-all">
            Completed
        </button>
    </div>

    <!-- Tab Content: New -->
    <div x-show="tab === 'new'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-3">

        <!-- Order Card -->
        <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:border-indigo-300 transition-colors relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-400"></div>
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-800 mb-1">
                        Pending Fulfillment
                    </span>
                    <h3 class="font-bold text-gray-900">Nike Air Force 1</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 35,000</p>
            </div>

            <div class="flex items-center text-sm text-gray-500 mb-3">
                <i class="fa-regular fa-user mr-2 w-4 text-center"></i>
                <span class="truncate">Ibrahim Musa</span>
            </div>
            <div class="flex items-center text-sm text-gray-500 mb-3">
                <i class="fa-solid fa-location-dot mr-2 w-4 text-center"></i>
                <span class="truncate">Ikeja, Lagos</span>
            </div>

            <div class="pt-3 border-t border-gray-50 flex justify-between items-center text-xs text-gray-400">
                <span>Order #ORD-8A9B2C</span>
                <span>2 hours ago</span>
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.merchant.orders.show', 3) }}" class="block bg-white p-4 rounded-2xl shadow-sm border border-gray-100 hover:border-indigo-300 transition-colors relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-400"></div>
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-800 mb-1">
                        Pending Fulfillment
                    </span>
                    <h3 class="font-bold text-gray-900">Gucci Belt (Replica)</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 12,500</p>
            </div>

            <div class="flex items-center text-sm text-gray-500 mb-3">
                <i class="fa-regular fa-user mr-2 w-4 text-center"></i>
                <span class="truncate">Amaka Obi</span>
            </div>
            <div class="flex items-center text-sm text-gray-500 mb-3">
                <i class="fa-solid fa-location-dot mr-2 w-4 text-center"></i>
                <span class="truncate">Lekki Phase 1, Lagos</span>
            </div>

            <div class="pt-3 border-t border-gray-50 flex justify-between items-center text-xs text-gray-400">
                <span>Order #ORD-X7Y8Z9</span>
                <span>5 hours ago</span>
            </div>
        </a>
    </div>

    <!-- Tab Content: Shipped -->
    <div x-show="tab === 'shipped'" style="display: none;" class="space-y-3">
        <div class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-truck-fast text-gray-400 text-2xl"></i>
            </div>
            <p class="text-gray-500 font-medium">No shipped orders yet.</p>
        </div>
    </div>

    <!-- Tab Content: Completed -->
    <div x-show="tab === 'completed'" style="display: none;" class="space-y-3">
        <!-- Order Card -->
        <a href="#" class="block bg-white p-4 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden opacity-75">
            <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800 mb-1">
                        Completed
                    </span>
                    <h3 class="font-bold text-gray-900">Denim Jacket M</h3>
                </div>
                <p class="font-bold text-gray-900">₦ 15,000</p>
            </div>

            <div class="flex items-center text-sm text-gray-500 mb-3">
                <i class="fa-regular fa-user mr-2 w-4 text-center"></i>
                <span class="truncate">Sarah Johnson</span>
            </div>

            <div class="pt-3 border-t border-gray-50 flex justify-between items-center text-xs text-gray-400">
                <span>Order #ORD-123456</span>
                <span>Yesterday</span>
            </div>
        </a>
    </div>

</div>
@endsection
