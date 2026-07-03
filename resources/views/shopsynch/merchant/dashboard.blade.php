@extends('shopsynch.layouts.mobile')

@section('header_title', 'Dashboard')

@section('header_actions')
<a href="{{ route('shopsynch.settings') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-cog"></i>
</a>
@endsection

@section('content')
<div class="pb-20"> <!-- Padding for FAB -->
    <!-- Summary Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="text-xs text-gray-500 mb-1">Today's Sales</div>
            <div class="text-xl font-bold text-gray-800">₦45,000</div>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <div class="text-xs text-gray-500 mb-1">Active Links</div>
            <div class="text-xl font-bold text-gray-800">12</div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-semibold">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Item -->
        <a href="{{ route('shopsynch.order_details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-blue-100 text-blue-600 rounded-full h-10 w-10 flex items-center justify-center mr-3 font-bold">
                    CE
                </div>
                <div>
                    <div class="font-bold text-gray-800">Chinedu Eze</div>
                    <div class="text-xs text-gray-500">AirForce 1 - Size 42</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-gray-800">₦25,000</div>
                <div class="text-xs text-green-500 font-semibold">Paid</div>
            </div>
        </a>

        <!-- Order Item -->
        <a href="{{ route('shopsynch.order_details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-purple-100 text-purple-600 rounded-full h-10 w-10 flex items-center justify-center mr-3 font-bold">
                    AO
                </div>
                <div>
                    <div class="font-bold text-gray-800">Aisha O.</div>
                    <div class="text-xs text-gray-500">Gucci Bag</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-gray-800">₦15,000</div>
                <div class="text-xs text-yellow-500 font-semibold">Pending</div>
            </div>
        </a>
    </div>
</div>

<!-- Floating Action Button -->
<a href="{{ route('shopsynch.create_link') }}" class="absolute bottom-6 right-6 bg-blue-600 text-white rounded-full h-16 w-16 flex items-center justify-center shadow-2xl hover:bg-blue-700 transition-colors z-20">
    <i class="fas fa-plus text-2xl"></i>
</a>
@endsection
