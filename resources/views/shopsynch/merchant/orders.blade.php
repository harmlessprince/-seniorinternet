@extends('shopsynch.layouts.app')

@section('title', 'Orders - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Header -->
    <div class="bg-white p-4 shadow-sm z-10 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.merchant.dashboard') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600 mr-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Orders</h1>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-4 border-b border-gray-100 flex space-x-4">
        <button @click="tab = 'new'" class="py-3 px-2 text-sm font-medium border-b-2 transition" :class="tab === 'new' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'">
            New (2)
        </button>
        <button @click="tab = 'shipped'" class="py-3 px-2 text-sm font-medium border-b-2 transition" :class="tab === 'shipped' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'">
            Shipped (1)
        </button>
        <button @click="tab = 'completed'" class="py-3 px-2 text-sm font-medium border-b-2 transition" :class="tab === 'completed' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="flex-1 overflow-y-auto p-4 space-y-3">

        <!-- New Orders -->
        <div x-show="tab === 'new'" x-transition>
            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-base">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Oluwaseun Adeyemi</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦25,000</p>
                        <span class="inline-block px-2 py-0.5 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">NEW</span>
                    </div>
                </div>
                <div class="text-xs text-gray-400 flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Paid Today, 10:45 AM
                </div>
            </a>

            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-base">Nike Dunk Low</p>
                        <p class="text-sm text-gray-500">Babajide Sanwo</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦30,000</p>
                        <span class="inline-block px-2 py-0.5 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">NEW</span>
                    </div>
                </div>
                <div class="text-xs text-gray-400 flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Paid Yesterday
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" x-transition style="display: none;">
            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 active:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-base">Gucci Bag Replica</p>
                        <p class="text-sm text-gray-500">Chioma Okafor</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">₦15,000</p>
                        <span class="inline-block px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full mt-1">SHIPPED</span>
                    </div>
                </div>
                <div class="text-xs text-gray-400 flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    Shipped via GIG Logistics
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" x-transition style="display: none;">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <p class="text-gray-500 text-sm">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection
