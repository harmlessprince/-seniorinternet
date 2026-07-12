@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="flex flex-col h-full bg-gray-50 pb-20">
    <!-- Header -->
    <header class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/merchant/dashboard" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900 flex-grow">Orders</h1>
    </header>

    <!-- Tabs -->
    <div class="bg-white px-4 pt-2 border-b border-gray-200 sticky top-[61px] z-10">
        <div class="flex space-x-6 overflow-x-auto no-scrollbar">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'border-green-600 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                New/Pending (2)
            </button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-green-600 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                Shipped (1)
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-green-600 text-green-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="pb-3 border-b-2 font-medium text-sm whitespace-nowrap transition-colors">
                Completed (12)
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-grow p-4 overflow-y-auto">
        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="/shopsynch/merchant/order-details" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</h4>
                        <p class="text-xs text-gray-500">Ord #1042 • 10 mins ago</p>
                    </div>
                    <p class="font-bold text-green-600">₦25,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 bg-gray-50 p-2 rounded-lg">
                    <i class="far fa-user mr-2 text-gray-400"></i>
                    <span>Samuel O.</span>
                    <span class="mx-2 text-gray-300">|</span>
                    <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                    <span class="truncate">Ikeja, Lagos</span>
                </div>
            </a>

            <a href="/shopsynch/merchant/order-details" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">Wireless Earbuds</h4>
                        <p class="text-xs text-gray-500">Ord #1043 • 1 hour ago</p>
                    </div>
                    <p class="font-bold text-green-600">₦12,500</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 bg-gray-50 p-2 rounded-lg">
                    <i class="far fa-user mr-2 text-gray-400"></i>
                    <span>Chika N.</span>
                    <span class="mx-2 text-gray-300">|</span>
                    <i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>
                    <span class="truncate">Lekki Phase 1, Lagos</span>
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" style="display: none;" class="space-y-3">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">G-Shock Watch Black</h4>
                        <p class="text-xs text-gray-500">Ord #1041 • 2 hrs ago</p>
                    </div>
                    <p class="font-bold text-gray-800">₦20,000</p>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="far fa-user mr-2 text-gray-400"></i>
                        <span>Mary A.</span>
                    </div>
                    <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium"><i class="fas fa-truck mr-1"></i> Shipped</span>
                </div>
            </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" style="display: none;" class="flex flex-col items-center justify-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-box-open text-2xl text-gray-400"></i>
            </div>
            <p class="text-gray-500 text-sm">Older completed orders appear here.</p>
        </div>
    </main>
</div>
@endsection
