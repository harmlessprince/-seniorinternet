@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('header')
    <div class="flex items-center">
        <div class="w-8 h-8 bg-green-600 text-white rounded-full flex items-center justify-center font-bold mr-2">S</div>
        <h1 class="text-lg font-bold text-gray-800">My Dashboard</h1>
    </div>
    <a href="/merchant/settings" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-gear text-xl"></i></a>
@endsection

@section('content')
<div class="p-4">
    <!-- Wallet Summary -->
    <div class="bg-gray-900 text-white rounded-2xl p-5 mb-6 shadow-lg">
        <p class="text-gray-300 text-sm mb-1">Total Received</p>
        <h2 class="text-3xl font-bold mb-4">₦145,000</h2>
        <div class="flex gap-2">
            <button class="bg-white/20 hover:bg-white/30 text-white text-sm py-2 px-4 rounded-lg flex-1 transition">Withdraw</button>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="flex justify-between items-end mb-4">
        <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
        <a href="/merchant/orders" class="text-green-600 text-sm font-medium">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Chukwudi N. • 2h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦25,000</p>
                <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-medium">Pending</span>
            </div>
        </div>

        <!-- Order Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">iPhone 13 Case</p>
                    <p class="text-xs text-gray-500">Sarah O. • 5h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦8,500</p>
                <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Shipped</span>
            </div>
        </div>

        <!-- Order Card -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Nike Joggers</p>
                    <p class="text-xs text-gray-500">Tunde B. • 1d ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦15,000</p>
                <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Shipped</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center pointer-events-none">
        <a href="/merchant/link-form" class="pointer-events-auto bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-full shadow-xl shadow-green-600/30 flex items-center gap-2 transform transition hover:scale-105 active:scale-95">
            <i class="fa-solid fa-link"></i> Create Payment Link
        </a>
    </div>
@endsection