@extends('shopsynch.layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div class="h-full flex flex-col pb-24">
    <!-- Header -->
    <div class="bg-black text-white p-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-gray-300 text-sm">Hello,</p>
                <h1 class="text-xl font-bold">John Doe Chukwu</h1>
            </div>
            <a href="/shopsynch/settings/delivery" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-gray-700 transition">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>

        <div>
            <p class="text-sm text-gray-300">Total Balance</p>
            <h2 class="text-3xl font-extrabold mt-1">₦145,000.00</h2>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="flex px-6 mt-6 space-x-4">
        <div class="flex-1 bg-white border border-gray-100 p-4 rounded-xl shadow-sm">
            <p class="text-xs text-gray-500 font-medium">New Orders</p>
            <p class="text-xl font-bold mt-1 text-green-600">3</p>
        </div>
        <div class="flex-1 bg-white border border-gray-100 p-4 rounded-xl shadow-sm">
            <p class="text-xs text-gray-500 font-medium">Links Created</p>
            <p class="text-xl font-bold mt-1 text-blue-600">12</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 mt-8 flex-1">
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
            <a href="/shopsynch/orders" class="text-sm text-green-600 font-medium hover:underline">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <a href="/shopsynch/orders/1" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500 mt-1">Ngozi Adeleke</p>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded-full">New</span>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-50">
                    <p class="font-bold">₦45,000</p>
                    <p class="text-xs text-gray-400">2 mins ago</p>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="/shopsynch/orders/2" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800">Samsung Galaxy S21 Case</p>
                        <p class="text-sm text-gray-500 mt-1">Ibrahim Musa</p>
                    </div>
                    <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2 py-1 rounded-full">Shipped</span>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-50">
                    <p class="font-bold">₦8,500</p>
                    <p class="text-xs text-gray-400">Yesterday</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Floating Action Button for Create Link -->
    <a href="/shopsynch/links/create" class="absolute bottom-6 right-6 bg-green-600 text-white p-4 rounded-full shadow-lg hover:bg-green-700 hover:scale-105 transition transform duration-200 flex items-center justify-center z-50">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>
@endsection
