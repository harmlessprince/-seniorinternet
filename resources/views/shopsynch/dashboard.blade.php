@extends('shopsynch.layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<!-- Header -->
<div class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-sm z-10 relative">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-bold">ShopSynch</h1>
        <a href="{{ route('shopsynch.settings') }}" class="text-blue-100 hover:text-white transition">
            <i class="fas fa-cog text-xl"></i>
        </a>
    </div>
    <div>
        <p class="text-blue-100 text-sm font-medium mb-1">Total Earnings (This Week)</p>
        <h2 class="text-4xl font-bold tracking-tight">₦142,500</h2>
    </div>
</div>

<!-- Main Content -->
<div class="flex-grow overflow-y-auto bg-gray-50 p-6 pb-32 no-scrollbar">
    <div class="flex justify-between items-end mb-4">
        <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">See all</a>
    </div>

    <div class="space-y-4">
        <!-- Order Card 1 -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex justify-center items-center font-bold">
                    SA
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Samuel Adeleke</p>
                    <p class="text-xs text-gray-500">AirForce 1 - Size 42</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800 text-sm">₦35,000</p>
                <p class="text-xs text-green-600 font-medium">Paid • 2h ago</p>
            </div>
        </div>

        <!-- Order Card 2 -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex justify-center items-center font-bold">
                    CO
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Chioma Okeke</p>
                    <p class="text-xs text-gray-500">Gucci Bag - Black</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800 text-sm">₦52,000</p>
                <p class="text-xs text-yellow-600 font-medium">Pending Delivery</p>
            </div>
        </div>

        <!-- Order Card 3 -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gray-200 text-gray-600 rounded-full flex justify-center items-center font-bold">
                    IB
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-sm">Ibrahim Babangida</p>
                    <p class="text-xs text-gray-500">Rolex Replica</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-800 text-sm">₦20,000</p>
                <p class="text-xs text-green-600 font-medium">Paid • 1d ago</p>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 right-6 z-20">
    <a href="{{ route('shopsynch.create-link') }}" class="bg-blue-600 hover:bg-blue-700 text-white w-16 h-16 rounded-full flex justify-center items-center shadow-lg transition-transform transform hover:scale-105 active:scale-95">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>
@endsection