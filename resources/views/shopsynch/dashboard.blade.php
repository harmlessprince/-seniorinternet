@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-20">
    <!-- Header -->
    <div class="bg-black text-white p-6 pt-10 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-gray-300 text-sm">Hello,</p>
                <h1 class="text-xl font-bold">Jane Doe Business</h1>
            </div>
            <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-user text-white"></i>
            </div>
        </div>
        <div>
            <p class="text-sm text-gray-300 mb-1">Total Received (This Week)</p>
            <h2 class="text-3xl font-bold">₦145,500</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6 flex-grow overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders.index') }}" class="text-blue-600 text-sm font-semibold">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Chukwuemeka O. • 2h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">+₦45,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded mt-1">NEW</span>
                </div>
            </div>

            <!-- Order 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Gucci Bag - Black</p>
                        <p class="text-xs text-gray-500">Sarah M. • 1d ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">+₦85,000</p>
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-[10px] font-bold rounded mt-1">SHIPPED</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB: Create Link -->
    <div class="absolute bottom-24 right-6">
        <a href="{{ route('shopsynch.links.create') }}" class="w-16 h-16 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 active:scale-95 transition-transform">
            <i class="fa-solid fa-plus text-2xl"></i>
        </a>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-4 pb-6 px-2 shadow-[0_-5px_15px_-10px_rgba(0,0,0,0.1)]">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-house mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-clipboard-list mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-truck mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
    </div>
</div>
@endsection
