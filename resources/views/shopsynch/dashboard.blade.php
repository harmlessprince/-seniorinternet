@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex justify-between items-center">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-sm text-gray-500">Welcome back!</p>
    </div>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="text-gray-400 hover:text-indigo-600 transition-colors">
        <i class="fa-solid fa-gear text-xl"></i>
    </a>
</div>
@endsection

@section('content')
<div class="p-6 pb-24 relative min-h-full">
    <!-- Stat Card -->
    <div class="bg-gradient-to-r from-indigo-600 to-blue-500 rounded-2xl p-6 text-white shadow-lg mb-8">
        <p class="text-indigo-100 text-sm font-medium mb-1">Today's Revenue</p>
        <h2 class="text-3xl font-bold mb-4">₦45,500</h2>
        <div class="flex items-center text-sm">
            <span class="bg-white/20 px-2 py-1 rounded-md mr-2"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +12%</span>
            <span class="text-indigo-100">vs yesterday</span>
        </div>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders.index') }}" class="text-sm text-indigo-600 font-medium">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center mr-3 font-bold">
                        A
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Adebayo &bull; 10 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800 text-sm">₦35,000</p>
                    <span class="text-[10px] font-bold bg-green-100 text-green-700 px-2 py-0.5 rounded">PAID</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mr-3 font-bold">
                        S
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Samsung Galaxy S22</p>
                        <p class="text-xs text-gray-500">Sarah &bull; 2 hours ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800 text-sm">₦450,000</p>
                    <span class="text-[10px] font-bold bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded">PENDING</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<!-- Absolute positioned FAB constrained within the container -->
<div class="absolute bottom-20 right-6 z-20">
    <a href="{{ route('shopsynch.links.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white w-16 h-16 rounded-full shadow-xl flex items-center justify-center transform transition hover:scale-105 active:scale-95">
        <i class="fa-solid fa-plus text-2xl"></i>
    </a>
</div>

<!-- Simple Bottom Nav Placeholder -->
<div class="bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 sticky bottom-0">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-indigo-600">
        <i class="fa-solid fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
</div>
@endsection
