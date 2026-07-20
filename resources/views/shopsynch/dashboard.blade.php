@extends('shopsynch.layout')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mt-6 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500">Welcome back, Emeka</p>
        </div>
        <button onclick="window.location.href='/shopsynch/settings/delivery'" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-cog text-xl"></i>
        </button>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Sales</p>
            <p class="text-lg font-bold text-gray-900">₦145,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer" onclick="window.location.href='/shopsynch/orders'">
            <p class="text-xs text-gray-500 mb-1">New Orders</p>
            <p class="text-lg font-bold text-blue-600">3 Pending</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="flex-grow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
            <button onclick="window.location.href='/shopsynch/orders'" class="text-sm text-blue-600 font-medium">View All</button>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                        A
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Aisha Bello • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">₦45,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        New
                    </span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 font-bold">
                        C
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Casio Vintage Watch</p>
                        <p class="text-xs text-gray-500">Chidi Okeke • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">₦22,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                        Shipped
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 left-0 right-0 px-6 flex justify-center z-10">
    <button onclick="window.location.href='/shopsynch/links/create'" class="bg-blue-600 text-white rounded-full py-4 px-8 shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center font-bold text-lg w-full justify-center transition-transform transform active:scale-95">
        <i class="fas fa-plus mr-2"></i> Create Payment Link
    </button>
</div>
@endsection