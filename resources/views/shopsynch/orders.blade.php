@extends('shopsynch.layouts.app')

@section('title', '| Orders')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50" x-data="{ activeTab: 'new' }">
    <!-- Header -->
    <div class="bg-white px-6 pt-8 pb-4 shadow-sm z-10">
        <div class="flex items-center mb-6">
            <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 mr-2 rounded-full hover:bg-gray-100 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-2 overflow-x-auto hide-scrollbar pb-1">
            <button @click="activeTab = 'new'" :class="activeTab === 'new' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                New (2)
            </button>
            <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                Shipped (5)
            </button>
            <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-5 py-2 rounded-full text-sm font-medium whitespace-nowrap transition">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="flex-1 overflow-y-auto px-6 py-4">

        <!-- New Orders Tab -->
        <div x-show="activeTab === 'new'" class="space-y-4">
            <a href="{{ route('shopsynch.order.details', ['id' => '1']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 active:scale-[0.98] transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-2">Pending Fulfillment</span>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦45,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Ngozi Adeleke
                    <span class="mx-2">•</span>
                    2h ago
                </div>
            </a>

            <a href="{{ route('shopsynch.order.details', ['id' => '3']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 active:scale-[0.98] transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-2">Pending Fulfillment</span>
                        <h4 class="font-bold text-gray-900">Samsung Galaxy S22</h4>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦350,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Tunde Bakare
                    <span class="mx-2">•</span>
                    4h ago
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
            <a href="{{ route('shopsynch.order.details', ['id' => '2']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 active:scale-[0.98] transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 mb-2">In Transit</span>
                        <h4 class="font-bold text-gray-900">Apple Watch S8</h4>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦120,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Chinedu Okafor
                    <span class="mx-2">•</span>
                    Yesterday
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection
