@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg">
            <button @click="tab = 'new'" :class="{'bg-white shadow-sm text-gray-900 font-bold': tab === 'new', 'text-gray-500': tab !== 'new'}" class="flex-1 py-2 text-sm rounded-md transition-all">New (2)</button>
            <button @click="tab = 'shipped'" :class="{'bg-white shadow-sm text-gray-900 font-bold': tab === 'shipped', 'text-gray-500': tab !== 'shipped'}" class="flex-1 py-2 text-sm rounded-md transition-all">Shipped</button>
            <button @click="tab = 'completed'" :class="{'bg-white shadow-sm text-gray-900 font-bold': tab === 'completed', 'text-gray-500': tab !== 'completed'}" class="flex-1 py-2 text-sm rounded-md transition-all">Completed</button>
        </div>
    </div>

    <!-- Orders List -->
    <div class="p-4 space-y-4 overflow-y-auto flex-grow">

        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-4">

            <!-- Order Card 1 -->
            <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div @click="expanded = !expanded" class="p-4 flex items-center justify-between cursor-pointer hover:bg-gray-50">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full uppercase">Pending Fulfillment</span>
                            <span class="text-xs text-gray-500">2 mins ago</span>
                        </div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42 (x1)</p>
                        <p class="text-sm text-gray-600">₦25,000</p>
                    </div>
                    <i :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas text-gray-400 transition-transform"></i>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" x-collapse class="px-4 pb-4 pt-2 border-t border-gray-100 bg-gray-50">
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Customer Details</p>
                            <p class="font-bold text-gray-900">Ibrahim Musa</p>
                            <a href="tel:08012345678" class="text-blue-600 font-medium"><i class="fas fa-phone-alt mr-1"></i> 08012345678</a>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Delivery Address</p>
                            <p class="text-gray-800">14 Allen Avenue</p>
                            <p class="text-gray-800">Ikeja, Lagos State</p>
                        </div>
                        <div class="pt-3">
                            <button class="w-full bg-black text-white font-bold py-3 rounded-lg shadow-md">
                                Mark as Shipped
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div @click="expanded = !expanded" class="p-4 flex items-center justify-between cursor-pointer hover:bg-gray-50">
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-[10px] font-bold rounded-full uppercase">Pending Fulfillment</span>
                            <span class="text-xs text-gray-500">1 hr ago</span>
                        </div>
                        <p class="font-bold text-gray-900">Gucci Bag Replica (x1)</p>
                        <p class="text-sm text-gray-600">₦18,500</p>
                    </div>
                    <i :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'" class="fas text-gray-400 transition-transform"></i>
                </div>

                <div x-show="expanded" x-collapse class="px-4 pb-4 pt-2 border-t border-gray-100 bg-gray-50">
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Customer Details</p>
                            <p class="font-bold text-gray-900">Chidinma O.</p>
                            <a href="tel:08087654321" class="text-blue-600 font-medium"><i class="fas fa-phone-alt mr-1"></i> 08087654321</a>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wide">Delivery Address</p>
                            <p class="text-gray-800">Block B, Flat 4, 1004 Estate</p>
                            <p class="text-gray-800">Victoria Island, Lagos State</p>
                        </div>
                        <div class="pt-3">
                            <button class="w-full bg-black text-white font-bold py-3 rounded-lg shadow-md">
                                Mark as Shipped
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Empty States for Shipped/Completed -->
        <div x-show="tab === 'shipped'" class="flex flex-col items-center justify-center h-48 text-gray-500">
            <i class="fas fa-truck text-4xl mb-3 text-gray-300"></i>
            <p>No shipped orders yet.</p>
        </div>

        <div x-show="tab === 'completed'" class="flex flex-col items-center justify-center h-48 text-gray-500">
            <i class="fas fa-check-circle text-4xl mb-3 text-gray-300"></i>
            <p>No completed orders yet.</p>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-cog text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>
</div>
@endsection
