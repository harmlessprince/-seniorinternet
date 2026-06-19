@extends('shopsynch.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-6 pb-24 h-full relative" x-data>

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Hello, John 👋</h1>
            <p class="text-sm text-gray-500">Here's your business summary</p>
        </div>
        <button onclick="window.location.href='/shopsynch/settings'" class="text-gray-400 hover:text-gray-600">
            <i class="fas fa-cog text-xl"></i>
        </button>
    </div>

    <!-- Balance Card -->
    <div class="bg-gray-900 rounded-2xl p-6 text-white mb-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10"></div>
        <p class="text-sm text-gray-400 font-medium mb-1">Available Balance</p>
        <h2 class="text-3xl font-bold mb-4">₦ 124,500<span class="text-xl">.00</span></h2>

        <div class="flex space-x-3">
            <button class="bg-white text-gray-900 px-4 py-2 rounded-lg text-sm font-bold flex-1">Withdraw</button>
            <button onclick="window.location.href='/shopsynch/orders'" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold flex-1 border border-gray-700">View Orders</button>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="mb-4 flex justify-between items-end">
        <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
        <a href="/shopsynch/orders" class="text-blue-600 text-sm font-medium">See all</a>
    </div>

    <div class="space-y-4">
        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Jane Doe • 2 mins ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">+₦ 25,000</p>
            </div>
        </div>

        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800">Gucci Bag Black</p>
                    <p class="text-xs text-gray-500">Michael S. • 1 hour ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">+₦ 45,000</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <!-- Note: absolute positioning is relative to the max-w-md container in layout -->
    <div class="absolute bottom-6 left-0 right-0 px-6 flex justify-center z-10">
        <button onclick="window.location.href='/shopsynch/create-link'" class="w-full bg-blue-600 text-white font-bold rounded-full py-4 shadow-xl hover:bg-blue-700 transition duration-200 text-lg flex items-center justify-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Create Payment Link</span>
        </button>
    </div>

</div>
@endsection
