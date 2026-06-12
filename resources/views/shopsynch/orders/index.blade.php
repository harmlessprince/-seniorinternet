@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<div class="bg-white p-5 shadow-sm border-b border-gray-100 z-10 sticky top-0">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
        <div class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-full">
            12 Total
        </div>
    </div>

    <!-- Alpine-powered Tabs -->
    <div class="flex space-x-1" x-data="{ activeTab: 'new' }" @tab-change.window="activeTab = $event.detail">
        <button @click="$dispatch('tab-change', 'new')" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="activeTab === 'new' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
            New <span class="bg-yellow-100 text-yellow-800 text-[10px] ml-1 px-1.5 py-0.5 rounded-full">3</span>
        </button>
        <button @click="$dispatch('tab-change', 'shipped')" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="activeTab === 'shipped' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
            Shipped
        </button>
        <button @click="$dispatch('tab-change', 'completed')" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors" :class="activeTab === 'completed' ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700'">
            Completed
        </button>
    </div>
</div>

<div x-data="{ activeTab: 'new' }" @tab-change.window="activeTab = $event.detail" class="p-5 flex-1 pb-24 overflow-y-auto">

    <!-- New Orders Tab -->
    <div x-show="activeTab === 'new'" class="space-y-4">
        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-xs text-gray-500 mb-1">ORD-123 • 10:45 AM</p>
                    <p class="text-sm font-bold text-gray-900">Emeka Johnson</p>
                </div>
                <p class="text-sm font-bold text-gray-900">₦25,000</p>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="text-sm text-gray-600">1x AirForce 1 - Size 42</p>
                <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-medium">Pending</span>
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-124']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-xs text-gray-500 mb-1">ORD-124 • Yesterday</p>
                    <p class="text-sm font-bold text-gray-900">Chidi Okeke</p>
                </div>
                <p class="text-sm font-bold text-gray-900">₦12,500</p>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="text-sm text-gray-600">2x Plain White Tee</p>
                <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-medium">Pending</span>
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-125']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-xs text-gray-500 mb-1">ORD-125 • Yesterday</p>
                    <p class="text-sm font-bold text-gray-900">Ngozi Eze</p>
                </div>
                <p class="text-sm font-bold text-gray-900">₦8,000</p>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="text-sm text-gray-600">1x Sunglasses</p>
                <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-medium">Pending</span>
            </div>
        </a>
    </div>

    <!-- Shipped Orders Tab -->
    <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', ['id' => 'ORD-120']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="text-xs text-gray-500 mb-1">ORD-120 • Oct 24</p>
                    <p class="text-sm font-bold text-gray-900">Sarah Williams</p>
                </div>
                <p class="text-sm font-bold text-gray-900">₦15,000</p>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="text-sm text-gray-600">1x Cargo Pants (Black)</p>
                <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-medium">Shipped</span>
            </div>
        </a>
    </div>

    <!-- Completed Orders Tab -->
    <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
        <div class="text-center py-10 text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            <p>No completed orders yet.</p>
        </div>
    </div>
</div>

<!-- Navigation Bar (Bottom) -->
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-500 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-500 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection
