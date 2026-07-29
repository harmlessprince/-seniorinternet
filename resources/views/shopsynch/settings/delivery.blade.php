@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Delivery Settings')

@section('header')
<header class="p-4 bg-white border-b border-gray-100 flex items-center sticky top-0 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 rounded-full transition-colors mr-2">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-xs text-gray-500">Manage where you deliver & fees</p>
    </div>
</header>
@endsection

@section('content')
<div class="p-6 flex-1 flex flex-col pb-24" x-data="{ autoCalc: true }">

    <!-- Master Toggle -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center justify-between mb-8">
        <div>
            <h3 class="font-bold text-gray-900">Auto-calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Add fee to customer checkout based on their location.</p>
        </div>
        <!-- Custom Toggle Switch -->
        <button type="button"
            @click="autoCalc = !autoCalc"
            :class="autoCalc ? 'bg-blue-600' : 'bg-gray-200'"
            class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
            <span aria-hidden="true"
                :class="autoCalc ? 'translate-x-5' : 'translate-x-0'"
                class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <div x-show="autoCalc" class="space-y-4 transition-opacity">
        <h3 class="text-sm font-bold text-gray-900 mb-2 uppercase tracking-wider">Active Zones</h3>

        <!-- Zone Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-3">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Lagos Mainland</p>
                    <p class="text-xs text-gray-500">Ikeja, Yaba, Surulere...</p>
                </div>
            </div>
            <div class="text-right flex items-center">
                <p class="font-bold text-gray-900 mr-3">₦2,500</p>
                <button class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-ellipsis-vertical p-2"></i></button>
            </div>
        </div>

        <!-- Zone Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 mr-3">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Lagos Island</p>
                    <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                </div>
            </div>
            <div class="text-right flex items-center">
                <p class="font-bold text-gray-900 mr-3">₦4,000</p>
                <button class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-ellipsis-vertical p-2"></i></button>
            </div>
        </div>

        <!-- Zone Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center text-gray-500 mr-3">
                    <i class="fa-solid fa-plane"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Outside Lagos</p>
                    <p class="text-xs text-gray-500">Abuja, PH, Ibadan...</p>
                </div>
            </div>
            <div class="text-right flex items-center">
                <p class="font-bold text-gray-900 mr-3">₦6,000</p>
                <button class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-ellipsis-vertical p-2"></i></button>
            </div>
        </div>
    </div>

    <div x-show="!autoCalc" class="text-center py-12 text-gray-500" style="display: none;">
        <i class="fa-solid fa-calculator text-4xl mb-3 text-gray-300"></i>
        <p class="text-sm">Delivery fees will not be added to checkout.<br>You'll need to arrange delivery manually.</p>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 left-0 right-0 flex justify-center z-20 pointer-events-none">
    <a href="{{ route('shopsynch.settings.delivery.create') }}" class="pointer-events-auto bg-gray-900 hover:bg-black text-white shadow-xl rounded-full px-6 py-4 flex items-center gap-2 transform transition hover:scale-105 active:scale-95">
        <i class="fa-solid fa-plus"></i>
        <span class="font-bold">Add New Zone</span>
    </a>
</div>
@endsection

@section('footer')
<!-- Bottom Navigation -->
<nav class="bg-white border-t border-gray-200 flex justify-around p-3 pb-6 sm:pb-3 shrink-0 relative z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-house mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
        <i class="fa-solid fa-list-check mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-truck-fast mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</nav>
@endsection
