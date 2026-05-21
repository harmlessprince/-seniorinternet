@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col h-full bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hello, Merchant 👋</h1>
            <p class="text-gray-500 text-sm mt-1">Let's make some sales today.</p>
        </div>
        <a href="/shopsynch/settings/delivery" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </header>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-y-auto pb-24">

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 mb-1">Today's Sales</p>
                <p class="text-2xl font-bold text-gray-900">₦45,000</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 mb-1">Pending Orders</p>
                <p class="text-2xl font-bold text-gray-900">3</p>
            </div>
        </div>

        <!-- Recent Orders Section -->
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-xl font-bold text-gray-800">Recent Orders</h2>
            <a href="/shopsynch/orders" class="text-blue-600 text-sm font-semibold hover:underline">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <a href="/shopsynch/orders/1" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-lg text-gray-900">AirForce 1 - Size 42</span>
                    <span class="font-bold text-green-600">₦35,000</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Chinedu Okeke</span>
                    <span>10 mins ago</span>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="/shopsynch/orders/2" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-center mb-2">
                    <span class="font-bold text-lg text-gray-900">Gucci Bag</span>
                    <span class="font-bold text-green-600">₦120,000</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Aisha Bello</span>
                    <span>2 hrs ago</span>
                </div>
            </a>
        </div>
    </main>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-6 left-0 right-0 px-6">
        <a href="/shopsynch/link/create" class="flex items-center justify-center w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg text-xl transition duration-150 transform hover:scale-[1.02]">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Payment Link
        </a>
    </div>
</div>
@endsection
