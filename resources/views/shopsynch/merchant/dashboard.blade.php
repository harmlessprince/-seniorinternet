@extends('shopsynch.layouts.app')

@section('title', 'Dashboard')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.settings') }}" class="text-gray-500 hover:text-blue-600">
    <i class="fas fa-cog text-xl"></i>
</a>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Quick Stats -->
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center">
            <span class="text-xs text-gray-500 uppercase tracking-wider mb-1">Today's Sales</span>
            <span class="text-xl font-bold text-gray-800">₦45,000</span>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center">
            <span class="text-xs text-gray-500 uppercase tracking-wider mb-1">Pending Orders</span>
            <span class="text-xl font-bold text-blue-600">3</span>
        </div>
    </div>

    <!-- Recent Orders Summary -->
    <div>
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 1]) }}" class="block p-4 border-b border-gray-50 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-1">
                    <div class="font-medium text-gray-800">AirForce 1 - Size 42</div>
                    <div class="font-bold text-green-600">₦25,000</div>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <div><i class="fas fa-user mr-1"></i> Emeka Okafor</div>
                    <div>10 mins ago</div>
                </div>
            </a>
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 2]) }}" class="block p-4 border-b border-gray-50 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-1">
                    <div class="font-medium text-gray-800">Vintage Denim Jacket</div>
                    <div class="font-bold text-green-600">₦15,000</div>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <div><i class="fas fa-user mr-1"></i> Sarah Johnson</div>
                    <div>1 hour ago</div>
                </div>
            </a>
             <!-- Order Item -->
             <a href="{{ route('shopsynch.merchant.order_details', ['id' => 3]) }}" class="block p-4 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-1">
                    <div class="font-medium text-gray-800">iPhone 13 Case</div>
                    <div class="font-bold text-green-600">₦5,000</div>
                </div>
                <div class="flex justify-between text-xs text-gray-500">
                    <div><i class="fas fa-user mr-1"></i> Tobi Bakre</div>
                    <div>2 hours ago</div>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Floating Action Button (FAB) -->
<div class="absolute bottom-6 right-6">
    <a href="{{ route('shopsynch.merchant.create_link') }}" class="flex items-center justify-center w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 hover:scale-105 transition-transform duration-200">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>
@endsection
