@extends('shopsynch.layouts.app')

@section('title', 'Orders - ShopSynch')

@section('header_actions')
<a href="/shopsynch/dashboard" class="text-gray-500 hover:text-gray-900 transition-colors text-sm font-medium">Back</a>
@endsection

@section('content')
<div x-data="{ activeTab: 'pending' }" class="h-full flex flex-col pb-20">
    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-900">Orders</h2>
    </div>

    <!-- Tabs -->
    <div class="flex bg-white rounded-xl shadow-sm p-1 border border-gray-100 mb-4 sticky top-[72px] z-10">
        <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'bg-shopsynch-light text-shopsynch-dark font-semibold shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm rounded-lg transition-all relative">
            New
            <span class="absolute top-1.5 right-2 sm:right-4 bg-shopsynch text-white text-[10px] font-bold px-1.5 rounded-full">3</span>
        </button>
        <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'bg-gray-100 text-gray-900 font-semibold shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm rounded-lg transition-all">Shipped</button>
        <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-gray-100 text-gray-900 font-semibold shadow-sm' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm rounded-lg transition-all">Completed</button>
    </div>

    <!-- Orders List (Pending) -->
    <div x-show="activeTab === 'pending'" class="space-y-3 flex-grow">
        <a href="/shopsynch/orders/1" class="block bg-white p-4 rounded-xl shadow-soft border-l-4 border-l-yellow-400 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">Nike Air Force 1</h4>
                    <p class="text-xs text-gray-500">Ord #1042 • 10m ago</p>
                </div>
                <p class="font-bold text-shopsynch-dark">₦45,000</p>
            </div>
            <div class="bg-gray-50 p-2 rounded-lg text-sm text-gray-700 mt-2 flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Ibrahim Musa</span>
            </div>
        </a>

        <a href="/shopsynch/orders/2" class="block bg-white p-4 rounded-xl shadow-soft border-l-4 border-l-yellow-400 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">Gucci Belt</h4>
                    <p class="text-xs text-gray-500">Ord #1041 • 2h ago</p>
                </div>
                <p class="font-bold text-shopsynch-dark">₦12,500</p>
            </div>
            <div class="bg-gray-50 p-2 rounded-lg text-sm text-gray-700 mt-2 flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span>Chika Okafor</span>
            </div>
        </a>
    </div>

    <!-- Orders List (Shipped) -->
    <div x-show="activeTab === 'shipped'" style="display: none;" class="space-y-3 flex-grow">
        <a href="/shopsynch/orders/3" class="block bg-white p-4 rounded-xl shadow-soft border-l-4 border-l-blue-400 hover:shadow-md transition-shadow opacity-75">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">iPhone 13 Case</h4>
                    <p class="text-xs text-gray-500">Ord #1038 • Yesterday</p>
                </div>
                <p class="font-bold text-gray-700">₦5,000</p>
            </div>
            <div class="bg-gray-50 p-2 rounded-lg text-sm text-gray-700 mt-2 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Sarah Johnson</span>
                </div>
                <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded">Shipped</span>
            </div>
        </a>
    </div>

    <!-- Orders List (Completed) -->
    <div x-show="activeTab === 'completed'" style="display: none;" class="space-y-3 flex-grow">
        <a href="/shopsynch/orders/4" class="block bg-white p-4 rounded-xl shadow-soft border-l-4 border-l-green-400 hover:shadow-md transition-shadow opacity-60 grayscale-[30%]">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">Samsung S21</h4>
                    <p class="text-xs text-gray-500">Ord #1002 • Oct 12</p>
                </div>
                <p class="font-bold text-gray-700">₦350,000</p>
            </div>
            <div class="bg-gray-50 p-2 rounded-lg text-sm text-gray-700 mt-2 flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span>Femi Balogun</span>
                </div>
                <span class="text-xs font-semibold text-green-700 bg-green-50 px-2 py-1 rounded">Delivered</span>
            </div>
        </a>
    </div>
</div>
@endsection

@section('bottom_nav')
<a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    <span class="text-[10px] font-medium mt-1">Home</span>
</a>
<a href="/shopsynch/orders" class="flex flex-col items-center text-shopsynch">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Orders</span>
</a>
<a href="/shopsynch/settings/delivery" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Settings</span>
</a>
@endsection