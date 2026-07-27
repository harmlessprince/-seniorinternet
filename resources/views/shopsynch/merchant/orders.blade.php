@extends('shopsynch.layouts.app')

@section('title', 'Orders - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col h-full bg-gray-50 relative" x-data="{ activeTab: 'pending' }">

    <!-- Header -->
    <div class="bg-white border-b border-gray-100 p-4 sticky top-0 z-10">
        <h1 class="text-xl font-bold text-gray-900 mb-4 text-center">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2">
            <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-full text-sm font-medium transition">
                Pending
            </button>
            <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-full text-sm font-medium transition">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'" class="flex-1 py-2 rounded-full text-sm font-medium transition">
                Completed
            </button>
        </div>
    </div>

    <!-- Content Area -->
    <div class="flex-grow p-4 overflow-y-auto pb-32">

        <!-- Pending Orders -->
        <div x-show="activeTab === 'pending'" class="space-y-4">

            <!-- Order Card 1 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ expanded: false }">
                <!-- Summary Header -->
                <div class="p-4 flex justify-between items-start" @click="expanded = !expanded">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">New</span>
                            <span class="text-gray-400 text-xs">#ORD-0921</span>
                        </div>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                        <p class="text-sm text-gray-500">Sarah Jenkins</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦25,000</p>
                        <p class="text-xs text-gray-400 mt-1">2 mins ago</p>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" class="border-t border-gray-100 bg-gray-50 p-4" style="display: none;">
                    <div class="mb-4">
                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Customer Details</p>
                        <p class="text-sm font-medium text-gray-900">Sarah Jenkins</p>
                        <p class="text-sm text-gray-700"><i class="fa-solid fa-phone text-gray-400 mr-2 text-xs"></i>08012345678</p>
                    </div>
                    <div class="mb-5">
                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Delivery Address</p>
                        <div class="bg-white p-3 rounded-xl border border-gray-200">
                            <p class="text-sm text-gray-800">14 Admiralty Way, Lekki Phase 1</p>
                            <p class="text-sm text-gray-800 font-medium mt-1">Lagos • Eti-Osa</p>
                        </div>
                    </div>

                    <button @click="activeTab = 'shipped'; expanded = false" class="w-full bg-blue-600 text-white font-bold rounded-xl py-3 shadow-md hover:bg-blue-700 transition">
                        Mark as Shipped
                    </button>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ expanded: false }">
                <!-- Summary Header -->
                <div class="p-4 flex justify-between items-start" @click="expanded = !expanded">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">New</span>
                            <span class="text-gray-400 text-xs">#ORD-0920</span>
                        </div>
                        <h3 class="font-bold text-gray-900">Nike Joggers</h3>
                        <p class="text-sm text-gray-500">Emeka Mba</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦12,500</p>
                        <p class="text-xs text-gray-400 mt-1">1 hr ago</p>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" class="border-t border-gray-100 bg-gray-50 p-4" style="display: none;">
                    <div class="mb-4">
                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Customer Details</p>
                        <p class="text-sm font-medium text-gray-900">Emeka Mba</p>
                        <p class="text-sm text-gray-700"><i class="fa-solid fa-phone text-gray-400 mr-2 text-xs"></i>07087654321</p>
                    </div>
                    <div class="mb-5">
                        <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold mb-1">Delivery Address</p>
                        <div class="bg-white p-3 rounded-xl border border-gray-200">
                            <p class="text-sm text-gray-800">Plot 12, Allen Avenue, Ikeja</p>
                            <p class="text-sm text-gray-800 font-medium mt-1">Lagos • Ikeja</p>
                        </div>
                    </div>

                    <button class="w-full bg-blue-600 text-white font-bold rounded-xl py-3 shadow-md hover:bg-blue-700 transition">
                        Mark as Shipped
                    </button>
                </div>
            </div>

        </div>

        <!-- Shipped Orders -->
        <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
            <!-- Order Card 3 -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ expanded: false }">
                <div class="p-4 flex justify-between items-start" @click="expanded = !expanded">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">Shipped</span>
                            <span class="text-gray-400 text-xs">#ORD-0915</span>
                        </div>
                        <h3 class="font-bold text-gray-900">Custom T-Shirt</h3>
                        <p class="text-sm text-gray-500">Tola Ade</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">₦7,500</p>
                        <p class="text-xs text-gray-400 mt-1">Yesterday</p>
                    </div>
                </div>
                 <!-- Expanded Details -->
                <div x-show="expanded" class="border-t border-gray-100 bg-gray-50 p-4" style="display: none;">
                    <button class="w-full bg-white text-green-600 border border-green-200 font-bold rounded-xl py-3 shadow-sm hover:bg-green-50 transition">
                        Mark as Completed
                    </button>
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
             <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4">
                    <i class="fa-solid fa-box-open text-2xl"></i>
                </div>
                <h3 class="text-gray-500 font-medium">No completed orders yet</h3>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 flex justify-around items-center p-4 pb-6 z-10">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-box mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="/shopsynch/delivery" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-truck-fast mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-gear mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

</div>
@endsection