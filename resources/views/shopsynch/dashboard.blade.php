@extends('shopsynch.layouts.main')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-gear text-lg"></i>
    </a>
@endsection

@section('main_classes', 'bg-gray-50 pb-24') <!-- Padding bottom for FAB -->

@section('content')
<div class="p-4">
    <!-- Stats / Header Card -->
    <div class="bg-black text-white rounded-2xl p-6 shadow-md mb-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 opacity-10">
            <i class="fa-solid fa-wallet text-9xl -mr-4 -mt-4"></i>
        </div>
        <p class="text-gray-300 text-sm font-medium mb-1 relative z-10">Total Balance</p>
        <h2 class="text-3xl font-bold mb-4 relative z-10">₦ 124,500.00</h2>
        <div class="flex space-x-2 relative z-10">
            <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-sm">+₦45k today</span>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="mb-4 flex justify-between items-end">
        <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders.index') }}" class="text-blue-600 text-sm font-medium">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Card 1 -->
        <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Chinedu Okafor • 2 mins ago</p>
                </div>
                <span class="font-bold text-green-600">₦ 35,000</span>
            </div>
            <div class="flex items-center text-xs text-gray-500 mt-2">
                <span class="inline-block w-2 h-2 bg-yellow-400 rounded-full mr-2"></span> Pending Fulfillment
            </div>
        </a>

        <!-- Order Card 2 -->
        <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">Ankara Two-Piece</h4>
                    <p class="text-sm text-gray-500">Sarah Johnson • 1 hr ago</p>
                </div>
                <span class="font-bold text-green-600">₦ 15,000</span>
            </div>
            <div class="flex items-center text-xs text-gray-500 mt-2">
                <span class="inline-block w-2 h-2 bg-blue-500 rounded-full mr-2"></span> Shipped
            </div>
        </a>
    </div>
</div>

<!-- Floating Action Button for Create Link -->
<div class="absolute bottom-6 left-0 right-0 flex justify-center z-40 px-4 pointer-events-none">
    <a href="{{ route('shopsynch.link.create') }}" class="w-full max-w-sm pointer-events-auto bg-blue-600 text-white font-bold py-4 px-6 rounded-full shadow-xl hover:bg-blue-700 transition flex items-center justify-center text-lg active:scale-95 transform duration-100">
        <i class="fa-solid fa-link mr-2"></i> Create Payment Link
    </a>
</div>
@endsection
