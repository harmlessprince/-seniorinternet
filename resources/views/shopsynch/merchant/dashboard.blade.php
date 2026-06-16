@extends('shopsynch.layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-20">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm flex justify-between items-center z-10 relative">
        <div>
            <h1 class="text-xl font-bold text-gray-900">My Store</h1>
            <p class="text-sm text-gray-500">Welcome back, John!</p>
        </div>
        <a href="{{ route('shopsynch.merchant.settings') }}" class="p-2 rounded-full hover:bg-gray-100 text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="p-6">
        <div class="grid grid-cols-2 gap-4 mb-8">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 font-medium mb-1">Today's Sales</p>
                <p class="text-xl font-bold text-gray-900">₦45,000</p>
            </div>
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 font-medium mb-1">Pending Orders</p>
                <p class="text-xl font-bold text-gray-900">3</p>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-green-600 text-sm font-medium hover:underline">View All</a>
        </div>

        <div class="space-y-3">
            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center active:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold mr-3">
                        O
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Oluwaseun Adeyemi • 2m ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">NEW</span>
                </div>
            </a>

            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center active:bg-gray-50 transition">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold mr-3">
                        C
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Gucci Bag Replica</p>
                        <p class="text-xs text-gray-500">Chioma Okafor • 1hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦15,000</p>
                    <span class="inline-block px-2 py-1 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-full mt-1">SHIPPED</span>
                </div>
            </a>
        </div>
    </div>

    <!-- FAB: Create Link -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-20">
        <a href="{{ route('shopsynch.merchant.create-link') }}" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-2xl shadow-xl flex items-center justify-center transition transform active:scale-95">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Payment Link
        </a>
    </div>
</div>
@endsection
