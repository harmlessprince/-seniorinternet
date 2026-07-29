@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Dashboard')

@section('header')
<header class="p-6 pb-4 bg-white border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Hello, Vendor 👋</h1>
        <p class="text-sm text-gray-500">Here's your business summary</p>
    </div>
    <div class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
        <i class="fa-regular fa-user"></i>
    </div>
</header>
@endsection

@section('content')
<div class="p-6 relative pb-24">
    <!-- Balance Card -->
    <div class="bg-gray-900 rounded-2xl p-6 mb-8 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-white opacity-10"></div>
        <p class="text-sm font-medium text-gray-300 mb-1">Today's Revenue</p>
        <h2 class="text-3xl font-bold mb-4">₦45,000</h2>
        <div class="flex items-center text-xs text-green-400">
            <i class="fa-solid fa-arrow-trend-up mr-1"></i>
            <span>+15% from yesterday</span>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders.index') }}" class="text-sm text-blue-600 font-medium">View All</a>
    </div>

    <div class="space-y-4">
        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-4">
                    <i class="fa-solid fa-box"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">2 mins ago • Sarah Jenkins</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦25,000</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mt-1">
                    Pending
                </span>
            </div>
        </div>

        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-4">
                    <i class="fa-solid fa-box"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">iPhone 13 Case</p>
                    <p class="text-xs text-gray-500">1 hr ago • Tobi O.</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦5,000</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">
                    Paid
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 left-0 right-0 flex justify-center z-20 pointer-events-none">
    <a href="{{ route('shopsynch.links.create') }}" class="pointer-events-auto bg-blue-600 hover:bg-blue-700 text-white shadow-lg rounded-full px-6 py-4 flex items-center gap-2 transform transition hover:scale-105 active:scale-95">
        <i class="fa-solid fa-link"></i>
        <span class="font-bold">Create Payment Link</span>
    </a>
</div>
@endsection

@section('footer')
<!-- Bottom Navigation (Optional placeholder for standard app feel) -->
<nav class="bg-white border-t border-gray-200 flex justify-around p-3 pb-6 sm:pb-3 shrink-0 relative z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-house mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-list-check mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-truck-fast mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</nav>
@endsection
