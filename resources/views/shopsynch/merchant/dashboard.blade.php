@extends('shopsynch.layout')

@section('content')
<div class="flex flex-col h-full bg-gray-50 pb-20 relative min-h-screen">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm flex justify-between items-center z-10 relative">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 text-sm">Welcome back, Vendor</p>
        </div>
        <div class="h-10 w-10 bg-gray-200 rounded-full flex items-center justify-center">
            <i class="fa-solid fa-user text-gray-500"></i>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="p-6 grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider mb-1">Today's Sales</p>
            <p class="text-xl font-bold text-gray-900">₦45,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider mb-1">Pending Orders</p>
            <p class="text-xl font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 flex-1">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-blue-600 text-sm font-medium">View all</a>
        </div>

        <div class="space-y-3">
            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 mr-4">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-gray-500 text-xs">Emmanuel O. • 10 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded mt-1 uppercase tracking-wider">New</span>
                </div>
            </div>

            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 mr-4">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-sm">Gucci Bag</p>
                        <p class="text-gray-500 text-xs">Sarah M. • 2 hours ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦50,000</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded mt-1 uppercase tracking-wider">Paid</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.merchant.link-create') }}" class="absolute bottom-8 right-6 w-16 h-16 bg-black text-white rounded-full flex items-center justify-center shadow-xl hover:bg-gray-800 transition-transform transform hover:scale-105 z-20">
        <i class="fa-solid fa-plus text-2xl"></i>
    </a>
</div>
@endsection
