@extends('shopsynch.layout')

@section('header')
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">S</div>
        <h1 class="text-xl font-bold">ShopSynch</h1>
    </div>
    <div class="flex items-center space-x-4 text-gray-500">
        <a href="{{ route('shopsynch.settings.delivery') }}"><i class="fas fa-cog"></i></a>
        <i class="fas fa-bell"></i>
    </div>
@endsection

@section('content')
<div class="p-4 h-full relative" x-data>
    <!-- Balance Card -->
    <div class="bg-gray-900 text-white rounded-2xl p-6 mb-6 shadow-lg">
        <p class="text-gray-400 text-sm mb-1">Total Balance</p>
        <h2 class="text-3xl font-bold mb-4">₦ 450,500</h2>
        <div class="flex justify-between items-center text-sm">
            <span>Next payout: Tomorrow</span>
            <a href="#" class="text-green-400 font-semibold">Withdraw</a>
        </div>
    </div>

    <!-- Recent Orders Summary -->
    <div class="flex justify-between items-end mb-4">
        <h3 class="font-bold text-lg">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders.index') }}" class="text-green-600 text-sm font-semibold">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <p class="font-semibold text-sm">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Chiamaka A. • 2h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-sm">₦45,000</p>
                <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-semibold">Pending</span>
            </div>
        </div>

        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                    <i class="fas fa-tshirt"></i>
                </div>
                <div>
                    <p class="font-semibold text-sm">Vintage Tee</p>
                    <p class="text-xs text-gray-500">David O. • 5h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-sm">₦12,500</p>
                <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-semibold">Paid</span>
            </div>
        </div>
    </div>

    <!-- Floating Action Button for Create Link -->
    <a href="{{ route('shopsynch.links.create') }}" class="absolute bottom-6 right-6 w-14 h-14 bg-green-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-green-700 transition-transform transform hover:scale-105 z-30">
        <i class="fas fa-plus text-xl"></i>
    </a>
</div>
@endsection

@section('bottom-nav')
<div class="flex justify-around items-center pt-2">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-green-600">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-truck text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Delivery</span>
    </a>
</div>
@endsection