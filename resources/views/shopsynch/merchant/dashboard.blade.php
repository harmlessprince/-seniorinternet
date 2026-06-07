@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="flex-1 flex flex-col pb-20 bg-gray-50">
    <!-- Header -->
    <header class="bg-white px-6 py-5 shadow-sm border-b border-gray-100 flex justify-between items-center z-10">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500">Welcome back, Merchant!</p>
        </div>
        <div class="h-10 w-10 bg-shopsynch-100 text-shopsynch-700 rounded-full flex items-center justify-center font-bold text-lg">
            M
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 px-4 py-6 overflow-y-auto">
        <!-- Balance Card -->
        <div class="bg-shopsynch-600 rounded-2xl p-6 text-white shadow-lg mb-8 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-white opacity-10 rounded-full"></div>
            <p class="text-shopsynch-100 text-sm font-medium mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold mb-4">₦145,500.00</h2>
            <div class="flex space-x-3">
                <button class="bg-white text-shopsynch-600 px-4 py-2 rounded-lg text-sm font-bold shadow-sm active:scale-95 transition">Withdraw</button>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="mb-4 flex justify-between items-end">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="/shopsynch/orders" class="text-sm text-shopsynch-600 font-medium">See all</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">John Doe • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦45,000</p>
                    <span class="text-[10px] font-bold bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full">New</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">G-Shock Watch</p>
                        <p class="text-xs text-gray-500">Jane Smith • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦15,000</p>
                    <span class="text-[10px] font-bold bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full">Shipped</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Action Button (Create Link) -->
    <a href="/shopsynch/link" class="absolute bottom-24 right-6 bg-gray-900 text-white p-4 rounded-full shadow-xl hover:bg-gray-800 transition active:scale-90 flex items-center justify-center z-20 group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span class="ml-2 font-bold pr-2 hidden group-hover:block">Create Link</span>
    </a>

    <!-- Bottom Navigation -->
    <nav class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 px-2 z-10 safe-area-bottom">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-shopsynch-600">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="/shopsynch/delivery" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </nav>
</div>
@endsection