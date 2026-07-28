@extends('shopsynch.layout')

@section('content')
<!-- Dashboard Content -->
<div class="flex-grow overflow-y-auto pb-24 p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold">Dashboard</h1>
            <p class="text-gray-600 text-sm">Welcome back, Vendor!</p>
        </div>
        <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center text-gray-500">
            <i class="fas fa-user"></i>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Sales</p>
            <p class="text-xl font-bold">₦45,000</p>
        </div>
        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Active Links</p>
            <p class="text-xl font-bold">3</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">Recent Orders</h2>
            <a href="{{ route('shopsynch.orders') }}" class="text-blue-600 text-sm font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Mock Order 1 -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Chukwudi N. • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-green-600">+₦25,000</p>
                    <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-medium">New</span>
                </div>
            </div>

            <!-- Mock Order 2 -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm">MacBook Pro Case</p>
                        <p class="text-xs text-gray-500">Sarah J. • 1 hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-green-600">+₦15,000</p>
                    <span class="text-[10px] bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full font-medium">Shipped</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 right-6">
    <a href="{{ route('shopsynch.link.create') }}" class="bg-black text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-gray-800 transition transform hover:scale-105 active:scale-95">
        <i class="fas fa-plus text-xl"></i>
    </a>
</div>
@endsection
