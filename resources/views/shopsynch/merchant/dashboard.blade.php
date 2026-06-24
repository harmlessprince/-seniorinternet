@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Top Header -->
    <div class="bg-white p-6 pb-8 shadow-sm rounded-b-3xl">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-sm text-gray-500">Hello, Emeka!</p>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            </div>
            <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-600">
                <i class="fas fa-user"></i>
            </div>
        </div>

        <!-- Balance Card -->
        <div class="bg-black text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10"></div>
            <p class="text-sm text-gray-300 mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold">₦125,500.00</h2>
            <div class="mt-4 flex items-center text-sm font-medium text-green-400">
                <i class="fas fa-arrow-up mr-1"></i>
                <span>+₦15,000 today</span>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Recent Transactions</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">See All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Ibrahim Musa • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">Gucci Bag Replica</p>
                        <p class="text-xs text-gray-500">Chidinma O. • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦18,500</p>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between opacity-70">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 mr-3">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">Withdrawal</p>
                        <p class="text-xs text-gray-500">GTBank • Yesterday</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-600">-₦40,000</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.create-link') }}" class="absolute bottom-24 right-6 bg-blue-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-2xl hover:bg-blue-700 transition-colors z-10">
        <i class="fas fa-plus text-xl"></i>
    </a>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-cog text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>
</div>
@endsection
