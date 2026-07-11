@extends('shopsynch.layouts.app')

@section('title', 'Orders - ShopSynch')

@section('content')
<div x-data="{ tab: 'new' }" class="flex flex-col h-full bg-gray-50">

    <!-- Top Navigation -->
    <div class="bg-white px-6 pt-6 pb-2 border-b border-gray-100 sticky top-0 z-10 shadow-sm">
        <div class="flex items-center mb-4">
            <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-800 text-lg mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-bold text-gray-800">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-4">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-700'" class="pb-2 text-sm transition">
                New/Pending
            </button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-700'" class="pb-2 text-sm transition">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 hover:text-gray-700'" class="pb-2 text-sm transition">
                Completed
            </button>
        </div>
    </div>

    <!-- Orders List -->
    <div class="flex-grow overflow-y-auto p-6 space-y-4 no-scrollbar">

        <!-- New/Pending Orders -->
        <div x-show="tab === 'new'" class="space-y-4">
            <a href="{{ route('shopsynch.order-details', ['id' => 101]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-200 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-800">Chioma Okeke</p>
                        <p class="text-xs text-gray-500">Gucci Bag - Black</p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">Pending</span>
                </div>
                <div class="flex justify-between items-end mt-4">
                    <p class="text-xs text-gray-500">Today, 10:45 AM</p>
                    <p class="font-bold text-blue-600">₦52,000</p>
                </div>
            </a>

            <a href="{{ route('shopsynch.order-details', ['id' => 102]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-200 transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-800">Samuel Adeleke</p>
                        <p class="text-xs text-gray-500">AirForce 1 - Size 42 (x2)</p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded">Pending</span>
                </div>
                <div class="flex justify-between items-end mt-4">
                    <p class="text-xs text-gray-500">Today, 09:15 AM</p>
                    <p class="font-bold text-blue-600">₦70,000</p>
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display:none;">
            <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-800">Aisha Bello</p>
                        <p class="text-xs text-gray-500">Zara Summer Dress</p>
                    </div>
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Shipped</span>
                </div>
                <div class="flex justify-between items-end mt-4">
                    <p class="text-xs text-gray-500">Yesterday</p>
                    <p class="font-bold text-gray-800">₦15,000</p>
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" class="space-y-4" style="display:none;">
            <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-60">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-800">Ibrahim Babangida</p>
                        <p class="text-xs text-gray-500">Rolex Replica</p>
                    </div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">Completed</span>
                </div>
                <div class="flex justify-between items-end mt-4">
                    <p class="text-xs text-gray-500">Oct 12, 2023</p>
                    <p class="font-bold text-gray-800">₦20,000</p>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection