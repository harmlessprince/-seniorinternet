@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex items-center">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-indigo-600 mr-4">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Orders</h1>
</div>
@endsection

@section('content')
<div class="bg-gray-100 min-h-full" x-data="{ tab: 'new' }">
    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 flex">
        <button @click="tab = 'new'" :class="{'border-indigo-600 text-indigo-600': tab === 'new', 'border-transparent text-gray-500': tab !== 'new'}" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
            New (2)
        </button>
        <button @click="tab = 'shipped'" :class="{'border-indigo-600 text-indigo-600': tab === 'shipped', 'border-transparent text-gray-500': tab !== 'shipped'}" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
            Shipped (1)
        </button>
        <button @click="tab = 'completed'" :class="{'border-indigo-600 text-indigo-600': tab === 'completed', 'border-transparent text-gray-500': tab !== 'completed'}" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
            Completed
        </button>
    </div>

    <!-- Tab Content: New -->
    <div x-show="tab === 'new'" class="p-4 space-y-3">
        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">ORD-9921</span>
                    <span class="text-xs text-gray-500 ml-2">2 hours ago</span>
                </div>
                <p class="font-bold text-gray-800">₦450,000</p>
            </div>
            <p class="font-bold text-gray-800 mb-1">Samsung Galaxy S22 (x1)</p>
            <div class="flex items-center text-sm text-gray-500">
                <i class="fa-regular fa-user mr-2"></i> Sarah Johnson
            </div>
            <div class="flex items-center text-sm text-gray-500 mt-1">
                <i class="fa-solid fa-location-dot mr-2"></i> Lekki, Lagos
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">ORD-9920</span>
                    <span class="text-xs text-gray-500 ml-2">Yesterday</span>
                </div>
                <p class="font-bold text-gray-800">₦35,000</p>
            </div>
            <p class="font-bold text-gray-800 mb-1">AirForce 1 - Size 42 (x1)</p>
            <div class="flex items-center text-sm text-gray-500">
                <i class="fa-regular fa-user mr-2"></i> Chukwuemeka Adebayo
            </div>
            <div class="flex items-center text-sm text-gray-500 mt-1">
                <i class="fa-solid fa-location-dot mr-2"></i> Ikeja, Lagos
            </div>
        </a>
    </div>

    <!-- Tab Content: Shipped -->
    <div x-show="tab === 'shipped'" x-cloak class="p-4 space-y-3">
         <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 opacity-80">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">ORD-9915</span>
                    <span class="text-xs text-gray-500 ml-2">3 days ago</span>
                </div>
                <p class="font-bold text-gray-800">₦12,500</p>
            </div>
            <p class="font-bold text-gray-800 mb-1">Wireless Earbuds (x2)</p>
            <div class="flex items-center text-sm text-gray-500">
                <i class="fa-regular fa-user mr-2"></i> Fatima Musa
            </div>
        </a>
    </div>

    <!-- Tab Content: Completed -->
    <div x-show="tab === 'completed'" x-cloak class="p-4 flex flex-col items-center justify-center text-center mt-12">
        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center text-gray-400 mb-4">
            <i class="fa-solid fa-box-open text-2xl"></i>
        </div>
        <p class="text-gray-500">No completed orders yet.</p>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 sticky bottom-0 mt-auto">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
        <i class="fa-solid fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-indigo-600">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
</div>
@endsection
