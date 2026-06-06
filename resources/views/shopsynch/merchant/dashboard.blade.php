@extends('shopsynch.layouts.app')

@section('header')
<div class="bg-blue-600 text-white p-4 shadow-md flex justify-between items-center">
    <div>
        <h1 class="text-xl font-bold">ShopSynch</h1>
        <p class="text-xs text-blue-200">Merchant Dashboard</p>
    </div>
    <a href="{{ route('shopsynch.settings') }}" class="text-white hover:text-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    </a>
</div>
@endsection

@section('content')
<div class="p-4 relative min-h-[calc(100vh-80px)]">
    <!-- Stats Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-semibold mb-1">Today's Sales</p>
            <p class="text-xl font-bold text-gray-900">₦45,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-semibold mb-1">New Orders</p>
            <p class="text-xl font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="mb-4 flex justify-between items-end">
        <h2 class="text-lg font-bold text-gray-800">Recent Activity</h2>
        <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-semibold">View All</a>
    </div>

    <div class="space-y-3 pb-20">
        <!-- Order Item -->
        <a href="{{ route('shopsynch.order-details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500">Chuks Ebuka • 2 mins ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦25,000</p>
                <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mt-1">Pending</span>
            </div>
        </a>

        <!-- Order Item -->
        <a href="{{ route('shopsynch.order-details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">Samsung S22 Ultra Case</p>
                <p class="text-sm text-gray-500">Aisha Bello • 1 hr ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦8,500</p>
                <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full mt-1">Shipped</span>
            </div>
        </a>

         <!-- Order Item -->
         <a href="{{ route('shopsynch.order-details', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center opacity-75">
            <div>
                <p class="font-bold text-gray-900">Gucci Belt (Replica)</p>
                <p class="text-sm text-gray-500">Nnamdi K. • Yesterday</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-600">₦12,000</p>
                <span class="inline-block px-2 py-1 bg-gray-200 text-gray-600 text-xs font-bold rounded-full mt-1">Completed</span>
            </div>
        </a>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.create-link') }}" class="absolute bottom-6 right-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full p-4 shadow-xl flex items-center justify-center transition-transform transform hover:scale-105 z-10">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span class="font-bold pr-2">Create Link</span>
    </a>
</div>
@endsection