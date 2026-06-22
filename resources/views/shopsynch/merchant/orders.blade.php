@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative bg-gray-50 h-full" x-data="{ tab: 'new' }">
    <!-- Header -->
    <div class="bg-white p-5 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="mr-4 text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-5 pt-3 border-b border-gray-200 sticky top-[68px] z-10 flex space-x-6 overflow-x-auto no-scrollbar">
        <button @click="tab = 'new'" :class="{'text-blue-600 border-b-2 border-blue-600 font-bold': tab === 'new', 'text-gray-500 font-medium': tab !== 'new'}" class="pb-3 whitespace-nowrap transition-colors flex items-center">
            New <span class="ml-2 bg-blue-100 text-blue-600 text-xs px-2 py-0.5 rounded-full">3</span>
        </button>
        <button @click="tab = 'shipped'" :class="{'text-blue-600 border-b-2 border-blue-600 font-bold': tab === 'shipped', 'text-gray-500 font-medium': tab !== 'shipped'}" class="pb-3 whitespace-nowrap transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="{'text-blue-600 border-b-2 border-blue-600 font-bold': tab === 'completed', 'text-gray-500 font-medium': tab !== 'completed'}" class="pb-3 whitespace-nowrap transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="p-5 flex-grow overflow-y-auto">
        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-4">
            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.merchant.order-details', 1) }}" class="block bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div class="bg-orange-100 text-orange-600 text-xs font-bold px-2 py-1 rounded-md mb-2 inline-block">Pending Fulfillment</div>
                    <span class="text-xs text-gray-400">10 mins ago</span>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1">AirForce 1 - Size 42</h3>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-sm text-gray-500 mb-1"><i class="far fa-user mr-1"></i> Adeola O.</p>
                        <p class="font-bold text-green-600">₦45,000</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('shopsynch.merchant.order-details', 2) }}" class="block bg-white rounded-xl p-4 shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div class="bg-orange-100 text-orange-600 text-xs font-bold px-2 py-1 rounded-md mb-2 inline-block">Pending Fulfillment</div>
                    <span class="text-xs text-gray-400">1 hour ago</span>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1">iPhone 13 Pro Case</h3>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-sm text-gray-500 mb-1"><i class="far fa-user mr-1"></i> Chinedu M.</p>
                        <p class="font-bold text-green-600">₦15,000</p>
                    </div>
                    <div class="text-blue-500">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
            <div class="text-center py-10">
                <i class="fas fa-truck text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">No shipped orders currently.</p>
            </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
            <!-- Order Card 3 -->
            <a href="#" class="block bg-white rounded-xl p-4 shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div class="bg-green-100 text-green-600 text-xs font-bold px-2 py-1 rounded-md mb-2 inline-block"><i class="fas fa-check mr-1"></i> Completed</div>
                    <span class="text-xs text-gray-400">Yesterday</span>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-1">MacBook Pro M1</h3>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-sm text-gray-500 mb-1"><i class="far fa-user mr-1"></i> Sarah K.</p>
                        <p class="font-bold text-gray-600">₦850,000</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
