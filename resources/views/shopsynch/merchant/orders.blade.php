@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div class="flex-1 flex flex-col pb-20 bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Header -->
    <header class="bg-white px-6 pt-5 pb-3 shadow-sm border-b border-gray-100 z-10 sticky top-0">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-medium'" class="flex-1 py-2 text-sm rounded-lg transition">New (2)</button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-medium'" class="flex-1 py-2 text-sm rounded-lg transition">Shipped</button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-medium'" class="flex-1 py-2 text-sm rounded-lg transition">Completed</button>
        </div>
    </header>

    <main class="flex-1 px-4 py-4 overflow-y-auto">
        <!-- New Orders List -->
        <div x-show="tab === 'new'" class="space-y-4">
            <!-- Order Card -->
            <a href="/shopsynch/order-details" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Order #ORD-8392 • 2 mins ago</p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded-full">Pending</span>
                </div>
                <div class="border-t border-dashed border-gray-200 py-3 my-2 flex justify-between">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Customer</p>
                        <p class="font-medium text-gray-800 text-sm">John Doe</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mb-1">Total Amount</p>
                        <p class="font-bold text-shopsynch-600">₦45,000</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500 truncate"><span class="font-medium text-gray-700">Deliver to:</span> 12 Bode Thomas St, Surulere, Lagos</p>
            </a>

            <!-- Order Card -->
            <a href="/shopsynch/order-details" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Gucci Slides</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Order #ORD-8391 • 45 mins ago</p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-1 rounded-full">Pending</span>
                </div>
                <div class="border-t border-dashed border-gray-200 py-3 my-2 flex justify-between">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Customer</p>
                        <p class="font-medium text-gray-800 text-sm">Aisha Bello</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mb-1">Total Amount</p>
                        <p class="font-bold text-shopsynch-600">₦25,000</p>
                    </div>
                </div>
                <p class="text-xs text-gray-500 truncate"><span class="font-medium text-gray-700">Deliver to:</span> 4A Admiralty Way, Lekki, Lagos</p>
            </a>
        </div>

        <!-- Shipped Orders List -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
            <a href="/shopsynch/order-details" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">G-Shock Watch</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Order #ORD-8380 • 1 day ago</p>
                    </div>
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded-full">Shipped</span>
                </div>
                <div class="border-t border-dashed border-gray-200 py-3 my-2 flex justify-between">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Customer</p>
                        <p class="font-medium text-gray-800 text-sm">Jane Smith</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mb-1">Total Amount</p>
                        <p class="font-bold text-gray-900">₦15,000</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Completed Orders List -->
        <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
             <div class="text-center py-10">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-gray-100 mb-4">
                    <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                </div>
                <p class="text-gray-500 font-medium">No completed orders yet.</p>
             </div>
        </div>
    </main>

    <!-- Bottom Navigation -->
    <nav class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 px-2 z-10 safe-area-bottom">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-shopsynch-600">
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