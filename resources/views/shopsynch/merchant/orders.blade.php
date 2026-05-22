@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div class="bg-white sticky top-0 z-10 rounded-t-3xl shadow-sm border-b border-gray-100">
    <div class="p-6 pb-2">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2 overflow-x-auto pb-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-full font-semibold text-sm whitespace-nowrap shadow-md">New/Pending (2)</button>
            <button class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full font-semibold text-sm whitespace-nowrap hover:bg-gray-200">Shipped (12)</button>
            <button class="bg-gray-100 text-gray-600 px-4 py-2 rounded-full font-semibold text-sm whitespace-nowrap hover:bg-gray-200">Completed (45)</button>
        </div>
    </div>
</div>

<div class="p-4 space-y-4 pb-24 bg-gray-50 min-h-screen">
    <!-- Order Card -->
    <a href="{{ route('shopsynch.merchant.order_details', ['id' => '12345']) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 transform hover:-translate-y-1 transition-transform duration-200">
        <div class="flex justify-between items-start mb-3">
            <div>
                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-bold mb-2">Pending Fulfillment</span>
                <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                <p class="text-gray-500 text-sm">Ord #12345 • 2 mins ago</p>
            </div>
            <p class="font-bold text-gray-900 text-xl">₦45,000</p>
        </div>
        <div class="border-t border-gray-100 pt-3 flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="font-medium">Chinedu Okafor</span>
        </div>
    </a>

    <!-- Order Card -->
    <a href="{{ route('shopsynch.merchant.order_details', ['id' => '12346']) }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 transform hover:-translate-y-1 transition-transform duration-200">
        <div class="flex justify-between items-start mb-3">
            <div>
                <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-bold mb-2">Pending Fulfillment</span>
                <h3 class="font-bold text-gray-900 text-lg">Nike Dunk Low</h3>
                <p class="text-gray-500 text-sm">Ord #12346 • 15 mins ago</p>
            </div>
            <p class="font-bold text-gray-900 text-xl">₦55,000</p>
        </div>
        <div class="border-t border-gray-100 pt-3 flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="font-medium">Sarah Johnson</span>
        </div>
    </a>
</div>

<!-- Bottom Navigation Bar -->
<div class="fixed bottom-0 max-w-md w-full bg-white border-t border-gray-200 flex justify-around items-center p-3 pb-6 rounded-b-3xl">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.merchant.orders') }}" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        <span class="text-xs font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.merchant.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-semibold">Settings</span>
    </a>
</div>
@endsection
