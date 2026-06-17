@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50">

    <!-- Header -->
    <div class="bg-white p-6 shadow-sm border-b border-gray-100 flex justify-between items-center z-10">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500">Welcome back, John</p>
        </div>
        <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg">
            JD
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="p-6 pb-2 grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-medium mb-1">Today's Sales</p>
            <p class="text-xl font-bold text-gray-900">₦45,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-medium mb-1">Orders</p>
            <p class="text-xl font-bold text-gray-900">12</p>
        </div>
    </div>

    <!-- Recent Orders List -->
    <div class="flex-1 p-6 overflow-y-auto pb-24">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Recent Orders</h2>
            <a href="/shopsynch/merchant/orders" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-gray-100 mr-3 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Jane Doe • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-gray-100 mr-3 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">Gucci Bag Replica</p>
                        <p class="text-xs text-gray-500">Chuka Obi • 1 hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦15,500</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded-full mt-1">Paid</span>
                </div>
            </div>

             <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-lg bg-gray-100 mr-3 flex-shrink-0"></div>
                    <div>
                        <p class="font-medium text-gray-900">Vintage Sunglasses</p>
                        <p class="text-xs text-gray-500">Aisha Bello • 3 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦4,500</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded-full mt-1">Paid</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation Bar (Optional but good for context) -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 flex justify-around p-3 z-20">
        <a href="/shopsynch/merchant/dashboard" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] mt-1 font-medium">Home</span>
        </a>
        <a href="/shopsynch/merchant/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] mt-1 font-medium">Orders</span>
        </a>
        <a href="/shopsynch/merchant/settings" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] mt-1 font-medium">Settings</span>
        </a>
    </div>

    <!-- Floating Action Button (FAB) -->
    <a href="/shopsynch/merchant/link/create" class="absolute bottom-20 right-6 w-16 h-16 bg-black text-white rounded-full flex items-center justify-center shadow-2xl hover:bg-gray-800 transition-transform transform hover:scale-105 z-30">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>
@endsection
