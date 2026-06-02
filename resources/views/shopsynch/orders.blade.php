@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('header')
<header class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-200 sticky top-0 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="mr-3 p-2 bg-gray-100 rounded-full hover:bg-gray-200">
        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="font-bold text-xl">Orders</h1>
</header>
@endsection

@section('content')
<div x-data="{ tab: 'new' }" class="h-full">

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 bg-white px-2">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="flex-1 py-4 text-sm font-bold border-b-2 transition">
            New
            <span class="ml-1 bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs">1</span>
        </button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="flex-1 py-4 text-sm font-bold border-b-2 transition">Shipped</button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="flex-1 py-4 text-sm font-bold border-b-2 transition">Completed</button>
    </div>

    <!-- Order List -->
    <div class="p-4 space-y-4">

        <!-- New Orders -->
        <div x-show="tab === 'new'">
            <a href="{{ route('shopsynch.order-details', ['id' => 'ord_123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-primary transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Nike AirForce 1</p>
                        <p class="text-sm text-gray-500">Emeka Obi • 2 mins ago</p>
                    </div>
                    <span class="font-bold text-lg text-primary">₦45,000</span>
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-3 border-t border-gray-100 pt-3">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Ikeja, Lagos
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" style="display: none;">
            <a href="{{ route('shopsynch.order-details', ['id' => 'ord_456']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-200 hover:border-primary transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Rolex Submariner</p>
                        <p class="text-sm text-gray-500">Tobi Bakre • 1 hr ago</p>
                    </div>
                    <span class="font-bold text-lg text-primary">₦120,000</span>
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-3 border-t border-gray-100 pt-3">
                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Lekki, Lagos
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" style="display: none;" class="text-center py-10">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-gray-500 font-medium">No completed orders yet.</p>
        </div>

    </div>
</div>
@endsection
