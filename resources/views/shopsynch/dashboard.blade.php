@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="h-full flex flex-col pb-20 bg-gray-50">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-blue-100 text-sm font-medium">Hello,</p>
                <h1 class="text-xl font-bold">Chukwudi Stores</h1>
            </div>
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-blue-600 font-bold text-lg shadow-sm">
                CS
            </div>
        </div>

        <div class="bg-blue-500/30 rounded-xl p-4 border border-blue-400/30">
            <p class="text-blue-100 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold tracking-tight">₦45,000</h2>
        </div>
    </div>

    <!-- Quick Actions / Create Link FAB -->
    <div class="px-6 -mt-6 relative z-10">
        <a href="{{ route('shopsynch.link.create') }}" class="w-full bg-white rounded-2xl shadow-lg p-5 flex items-center justify-between border border-gray-100 active:scale-95 transition-transform">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-link text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Create Payment Link</h3>
                    <p class="text-sm text-gray-500">Sell instantly on WhatsApp</p>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right text-gray-400"></i>
        </a>
    </div>

    <!-- Recent Orders -->
    <div class="p-6 flex-grow">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-900">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.orders.show', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded mb-1">NEW</span>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    </div>
                    <span class="font-bold text-green-600">₦25,000</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Oluwaseun Adeyemi</span>
                    <span>10 mins ago</span>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('shopsynch.orders.show', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded mb-1">SHIPPED</span>
                        <h4 class="font-bold text-gray-900">Gucci Bag Mini</h4>
                    </div>
                    <span class="font-bold text-green-600">₦20,000</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500">
                    <span>Ngozi Eze</span>
                    <span>2 hours ago</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-50">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center p-2 text-blue-600">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-xs font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-xs font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-truck text-xl mb-1"></i>
            <span class="text-xs font-medium">Delivery</span>
        </a>
    </div>
</div>
@endsection
