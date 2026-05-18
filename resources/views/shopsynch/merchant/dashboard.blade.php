@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<!-- Header -->
<div class="bg-indigo-600 text-white p-6 pb-12 rounded-b-3xl shadow-md">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold">John's Sneakers</h1>
            <p class="text-indigo-200 text-sm">Dashboard</p>
        </div>
        <div class="h-10 w-10 rounded-full bg-indigo-800 flex items-center justify-center font-bold">
            JS
        </div>
    </div>
    <div class="mb-2">
        <p class="text-sm text-indigo-200">Total Revenue</p>
        <h2 class="text-3xl font-bold">₦ 145,500</h2>
    </div>
</div>

<!-- Main Content -->
<div class="flex-grow p-4 -mt-6">

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6 border border-gray-100 relative">
        <div class="text-center">
            <div class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">Create Payment Link</h3>
            <p class="text-sm text-gray-500 mb-4">Generate a quick link for your customers to pay.</p>
            <a href="/shopsynch/merchant/create-link" class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-colors">
                New Link
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4 px-2">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="/shopsynch/merchant/orders" class="text-sm text-indigo-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Card 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-green-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Sarah O. • 2h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-gray-900">₦ 45,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center text-green-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-gray-800">Nike Socks (Pack)</p>
                        <p class="text-xs text-gray-500">Michael T. • 5h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-gray-900">₦ 8,500</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded-full mt-1">Shipped</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Navigation (Optional but good for mobile) -->
<div class="bg-white border-t border-gray-200 mt-auto flex justify-around p-3">
    <a href="/shopsynch/merchant/dashboard" class="flex flex-col items-center text-indigo-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="/shopsynch/merchant/orders" class="flex flex-col items-center text-gray-400 hover:text-indigo-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
    <a href="/shopsynch/merchant/delivery" class="flex flex-col items-center text-gray-400 hover:text-indigo-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium">Settings</span>
    </a>
</div>
@endsection