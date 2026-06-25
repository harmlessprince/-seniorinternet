@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-20 relative">
    <!-- Header -->
    <div class="bg-blue-600 px-6 pt-8 pb-12 rounded-b-3xl shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-white font-bold text-xl">ShopSynch</h1>
            <button onclick="window.location.href='/shopsynch/settings'" class="text-blue-100 hover:text-white transition">
                <i class="fa-solid fa-gear text-lg"></i>
            </button>
        </div>
        <p class="text-blue-100 text-sm mb-1">Total Received (This Month)</p>
        <h2 class="text-white text-3xl font-bold">₦125,500</h2>
    </div>

    <!-- Recent Orders Section -->
    <div class="px-5 -mt-6 flex-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 min-h-[300px]">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Recent Orders</h3>
                <button onclick="window.location.href='/shopsynch/orders'" class="text-blue-600 text-sm font-medium hover:underline">View All</button>
            </div>

            <div class="space-y-4">
                <!-- Order Item -->
                <div class="flex items-center justify-between pb-3 border-b border-gray-50 last:border-0 last:pb-0">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-3">
                            <i class="fa-solid fa-arrow-down"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Ibrahim Musa • 10 mins ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">+₦25,000</p>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 font-medium">Pending</span>
                    </div>
                </div>

                <!-- Order Item -->
                <div class="flex items-center justify-between pb-3 border-b border-gray-50 last:border-0 last:pb-0">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-3">
                            <i class="fa-solid fa-arrow-down"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Gucci Bag - Red</p>
                            <p class="text-xs text-gray-500">Sarah Johnson • 2 hours ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">+₦45,000</p>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-medium">Shipped</span>
                    </div>
                </div>

                 <!-- Order Item -->
                 <div class="flex items-center justify-between pb-3 border-b border-gray-50 last:border-0 last:pb-0">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-3">
                            <i class="fa-solid fa-arrow-down"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Rolex Watch Copy</p>
                            <p class="text-xs text-gray-500">Chinedu Eze • 1 day ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-800">+₦55,500</p>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">Completed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-8 right-0 left-0 flex justify-center z-10 pointer-events-none">
        <button onclick="window.location.href='/shopsynch/create-link'" class="pointer-events-auto bg-blue-600 hover:bg-blue-700 text-white rounded-full px-6 py-4 shadow-lg shadow-blue-500/30 flex items-center font-semibold text-lg transition-transform transform hover:scale-105">
            <i class="fa-solid fa-plus mr-2"></i> Create Payment Link
        </button>
    </div>
</div>
@endsection
