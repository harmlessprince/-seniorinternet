@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-gray-900">ShopSynch</h1>
        <a href="/settings/delivery" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>
@endsection

@section('content')
<div class="p-4">
    <!-- Quick Stats -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <p class="text-sm text-gray-500 mb-1">Today's Sales</p>
        <h2 class="text-3xl font-bold text-gray-900">₦45,000</h2>
        <p class="text-sm text-green-600 mt-2 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            +12% from yesterday
        </p>
    </div>

    <!-- Recent Orders -->
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
        <a href="/orders" class="text-sm font-medium text-blue-600 hover:text-blue-800">View All</a>
    </div>

    <div class="space-y-3 mb-24">
        <!-- Order Item 1 -->
        <a href="/orders/1" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500 mt-1">Ngozi Adeleke</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦35,000</p>
                    <span class="inline-block mt-1 px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">2 hours ago</p>
        </a>

        <!-- Order Item 2 -->
        <a href="/orders/2" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-gray-900">Nike Tech Fleece</p>
                    <p class="text-sm text-gray-500 mt-1">Chukwudi Obi</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦28,000</p>
                    <span class="inline-block mt-1 px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Paid</span>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">5 hours ago</p>
        </a>
    </div>

    <!-- Create Link FAB -->
    <a href="/links/create" class="fixed bottom-20 right-4 sm:right-auto sm:ml-80 bg-blue-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition-colors z-20">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>
@endsection

@section('nav')
    <a href="/" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="/orders" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
    <a href="/settings/delivery" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium">Settings</span>
    </a>
@endsection
