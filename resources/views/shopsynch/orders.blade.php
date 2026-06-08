@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="flex flex-col h-full bg-gray-50 flex-grow relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 pt-6 pb-2 border-b border-gray-100 shadow-sm sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-4 border-b border-gray-200">
            <button @click="tab = 'new'" :class="{'border-brand-600 text-brand-600': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}" class="pb-3 text-sm font-medium border-b-2 transition-colors">
                New (3)
            </button>
            <button @click="tab = 'shipped'" :class="{'border-brand-600 text-brand-600': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="pb-3 text-sm font-medium border-b-2 transition-colors">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="{'border-brand-600 text-brand-600': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="pb-3 text-sm font-medium border-b-2 transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow px-6 py-6 overflow-y-auto">

        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-4">

            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.order.details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-brand-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                        <h3 class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    </div>
                    <p class="text-sm font-bold text-gray-900">₦25,000</p>
                </div>
                <div class="text-xs text-gray-500 flex items-center justify-between mt-3">
                    <span>Jane Doe • 08012345678</span>
                    <span>2 mins ago</span>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-brand-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                        <h3 class="text-sm font-bold text-gray-900">Vintage T-Shirt</h3>
                    </div>
                    <p class="text-sm font-bold text-gray-900">₦8,500</p>
                </div>
                <div class="text-xs text-gray-500 flex items-center justify-between mt-3">
                    <span>John Smith • 08123456789</span>
                    <span>1 hour ago</span>
                </div>
            </a>

        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" style="display: none;" class="space-y-4">
            <div class="text-center py-10">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <p class="mt-2 text-sm text-gray-500">No shipped orders yet.</p>
            </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" style="display: none;" class="space-y-4">
            <!-- Completed Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mb-1">Delivered</span>
                        <h3 class="text-sm font-bold text-gray-900">MacBook Case</h3>
                    </div>
                    <p class="text-sm font-bold text-gray-900">₦12,000</p>
                </div>
                <div class="text-xs text-gray-500 flex items-center justify-between mt-3">
                    <span>Sarah Lee</span>
                    <span>Yesterday</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-brand-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>
</div>
@endsection