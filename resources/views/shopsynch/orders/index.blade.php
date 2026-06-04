@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div class="h-full flex flex-col bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Header (Sticky) -->
    <div class="bg-white px-6 pt-6 pb-2 sticky top-0 z-20 shadow-sm">
        <div class="flex items-center justify-between mb-4 mt-2">
            <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
            <a href="{{ route('shopsynch.dashboard') }}" class="text-sm font-medium text-blue-600 bg-blue-50 px-3 py-1.5 rounded-full">Dashboard</a>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-1 border-b border-gray-200">
            <button
                @click="tab = 'new'"
                :class="{'border-blue-600 text-blue-600': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}"
                class="flex-1 py-3 text-sm font-medium border-b-2 text-center transition-colors"
            >
                New <span class="ml-1 bg-blue-100 text-blue-600 py-0.5 px-2 rounded-full text-xs">2</span>
            </button>
            <button
                @click="tab = 'shipped'"
                :class="{'border-blue-600 text-blue-600': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}"
                class="flex-1 py-3 text-sm font-medium border-b-2 text-center transition-colors"
            >
                Shipped
            </button>
            <button
                @click="tab = 'completed'"
                :class="{'border-blue-600 text-blue-600': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}"
                class="flex-1 py-3 text-sm font-medium border-b-2 text-center transition-colors"
            >
                Completed
            </button>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="p-4 overflow-y-auto pb-24">

        <!-- NEW ORDERS -->
        <div x-show="tab === 'new'" class="space-y-4">

            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 relative">
                <div class="absolute right-4 top-4 w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                <div class="flex justify-between items-start mb-3 pr-6">
                    <div>
                        <span class="text-xs font-medium text-gray-500 block mb-1">Order #8832</span>
                        <h4 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h4>
                    </div>
                </div>
                <div class="flex justify-between items-end border-t border-gray-100 pt-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Chinedu Okafor</p>
                        <p class="text-xs text-gray-500">Ikeja, Lagos</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-gray-900 block text-lg">₦45,000</span>
                        <span class="text-xs text-green-600 font-medium">Paid 10m ago</span>
                    </div>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 relative">
                <div class="absolute right-4 top-4 w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                <div class="flex justify-between items-start mb-3 pr-6">
                    <div>
                        <span class="text-xs font-medium text-gray-500 block mb-1">Order #8831</span>
                        <h4 class="font-bold text-gray-900 text-lg">Samsung S21 Ultra</h4>
                    </div>
                </div>
                <div class="flex justify-between items-end border-t border-gray-100 pt-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Amina Bello</p>
                        <p class="text-xs text-gray-500">Lekki, Lagos</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-gray-900 block text-lg">₦280,000</span>
                        <span class="text-xs text-green-600 font-medium">Paid 2h ago</span>
                    </div>
                </div>
            </a>

        </div>

        <!-- SHIPPED ORDERS -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
            <a href="{{ route('shopsynch.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-xs font-medium text-gray-500 block mb-1">Order #8820</span>
                        <h4 class="font-bold text-gray-900 text-lg">Men's Casual Shirt</h4>
                    </div>
                </div>
                <div class="flex justify-between items-end border-t border-gray-100 pt-3">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Tunde Bakare</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-md">In Transit</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- COMPLETED ORDERS -->
        <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
            <!-- Empty state for demo -->
            <div class="text-center py-10">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No completed orders</h3>
                <p class="mt-1 text-sm text-gray-500">Orders marked as delivered will appear here.</p>
            </div>
        </div>

    </div>

    <!-- Bottom Nav / CTA space -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-10 pointer-events-none">
        <a href="{{ route('shopsynch.links.create') }}" class="ml-auto pointer-events-auto bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg hover:bg-blue-700 transition flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </a>
    </div>
</div>
@endsection
