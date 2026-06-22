@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative pb-20">
    <!-- Header -->
    <div class="bg-white p-5 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                C
            </div>
            <div>
                <h1 class="text-xl font-bold text-gray-900 leading-tight">Chinonso Stores</h1>
                <p class="text-xs text-gray-500">Verified Merchant <i class="fas fa-check-circle text-blue-500 ml-1"></i></p>
            </div>
        </div>
        <a href="{{ route('shopsynch.merchant.settings') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fas fa-cog text-xl"></i>
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="p-5">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-5 text-white shadow-lg mb-6">
            <p class="text-blue-100 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold mb-4">₦145,000</h2>
            <div class="flex justify-between items-center text-sm border-t border-blue-500/30 pt-3">
                <span><i class="fas fa-chart-line mr-1"></i> 8 Orders</span>
                <a href="{{ route('shopsynch.merchant.orders') }}" class="font-medium hover:text-blue-200 flex items-center">
                    View All <i class="fas fa-chevron-right ml-1 text-xs"></i>
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <h3 class="text-lg font-bold text-gray-800 mb-3">Quick Actions</h3>
        <div class="grid grid-cols-2 gap-4 mb-8">
            <a href="{{ route('shopsynch.merchant.orders') }}" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-2 hover:border-blue-300 transition-colors">
                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-box"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Orders (3 New)</span>
            </a>
            <a href="{{ route('shopsynch.merchant.settings') }}" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center gap-2 hover:border-blue-300 transition-colors">
                <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-truck"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Delivery Fees</span>
            </a>
        </div>

        <!-- Recent Activity -->
        <h3 class="text-lg font-bold text-gray-800 mb-3">Recent Activity</h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 divide-y divide-gray-50">
            <!-- Item 1 -->
            <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Payment Received</p>
                        <p class="text-xs text-gray-500">AirForce 1 - Size 42 • 10 mins ago</p>
                    </div>
                </div>
                <span class="font-bold text-green-600">+₦45,000</span>
            </div>
            <!-- Item 2 -->
            <div class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-green-50 text-green-500 flex items-center justify-center">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">Payment Received</p>
                        <p class="text-xs text-gray-500">iPhone 13 Pro Case • 1 hour ago</p>
                    </div>
                </div>
                <span class="font-bold text-green-600">+₦15,000</span>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 right-6 z-20">
        <a href="{{ route('shopsynch.merchant.quick-link') }}" class="w-16 h-16 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white text-2xl hover:bg-blue-700 hover:scale-105 transition-all focus:outline-none focus:ring-4 focus:ring-blue-300">
            <i class="fas fa-plus"></i>
        </a>
    </div>
</div>
@endsection
