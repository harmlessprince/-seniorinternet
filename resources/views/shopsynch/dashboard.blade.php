@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="flex-1 flex flex-col pb-24 relative">
    <!-- Header -->
    <div class="bg-black text-white p-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-xl font-bold">Hi, Vendor</h1>
                <p class="text-sm text-gray-300">Here is your business today</p>
            </div>
            <a href="{{ route('shopsynch.settings.delivery') }}" class="p-2 bg-gray-800 rounded-full hover:bg-gray-700">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
        <div class="bg-gray-800 rounded-2xl p-4">
            <p class="text-sm text-gray-400 mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold">₦45,000</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6 flex-1">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card -->
            <a href="{{ route('shopsynch.orders.details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center active:bg-gray-50">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">
                        👟
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">AirForce 1 - Size 42</h4>
                        <p class="text-sm text-gray-500">John Doe • 2m ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full mt-1">Pending</span>
                </div>
            </a>

            <!-- Order Card -->
            <a href="{{ route('shopsynch.orders.details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center active:bg-gray-50">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-xl">
                        📱
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">iPhone Case</h4>
                        <p class="text-sm text-gray-500">Jane Smith • 1h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦5,000</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full mt-1">Shipped</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-6 inset-x-0 flex justify-center z-10 pointer-events-none">
        <a href="{{ route('shopsynch.link.create') }}" class="pointer-events-auto bg-black text-white rounded-full px-6 py-4 shadow-xl flex items-center space-x-2 hover:bg-gray-800 active:scale-95 transition-transform">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span class="font-bold text-lg">Create Payment Link</span>
        </a>
    </div>
</div>
@endsection
