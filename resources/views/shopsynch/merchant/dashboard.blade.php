@extends('shopsynch.layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col h-full relative" x-data="{ activeTab: 'dashboard' }">

    <!-- Top Header -->
    <div class="bg-blue-600 text-white p-6 pb-12 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">ShopSynch</h1>
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-user text-white"></i>
            </div>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Available Balance</p>
            <h2 class="text-4xl font-bold">₦124,500</h2>
        </div>
    </div>

    <!-- Content Area -->
    <div class="flex-grow p-6 -mt-8 overflow-y-auto pb-32">

        <!-- Quick Stats Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6 grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-500 text-xs mb-1">Today's Sales</p>
                <p class="font-bold text-lg text-gray-800">₦45,000</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-1">Orders</p>
                <p class="font-bold text-lg text-gray-800">12</p>
            </div>
        </div>

        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
            <a href="/shopsynch/orders" class="text-blue-600 text-sm font-medium">See all</a>
        </div>

        <!-- Recent Orders List -->
        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-gray-500 text-xs">Sarah J. • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦25,000</p>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Nike Joggers</p>
                        <p class="text-gray-500 text-xs">Emeka M. • 1 hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦12,500</p>
                </div>
            </div>

             <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-green-600">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Custom T-Shirt</p>
                        <p class="text-gray-500 text-xs">Tola A. • 3 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦7,500</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-24 right-6 z-20">
        <a href="/shopsynch/create-link" class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-600/40 hover:bg-blue-700 transition transform hover:scale-105">
            <i class="fa-solid fa-plus text-2xl"></i>
        </a>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 flex justify-around items-center p-4 pb-6 z-10">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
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