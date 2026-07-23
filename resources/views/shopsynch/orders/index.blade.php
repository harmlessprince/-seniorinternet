@extends('shopsynch.layouts.main')

@section('title', 'Orders')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Orders</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('main_classes', 'bg-gray-50')

@section('content')
<div x-data="{ tab: 'new' }">
    <!-- Sticky Tabs -->
    <div class="sticky top-0 bg-white border-b border-gray-200 z-20 flex px-4">
        <button @click="tab = 'new'" class="flex-1 py-3 text-sm font-bold border-b-2 transition" :class="tab === 'new' ? 'border-black text-black' : 'border-transparent text-gray-400'">
            New <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">2</span>
        </button>
        <button @click="tab = 'shipped'" class="flex-1 py-3 text-sm font-bold border-b-2 transition" :class="tab === 'shipped' ? 'border-black text-black' : 'border-transparent text-gray-400'">
            Shipped
        </button>
        <button @click="tab = 'completed'" class="flex-1 py-3 text-sm font-bold border-b-2 transition" :class="tab === 'completed' ? 'border-black text-black' : 'border-transparent text-gray-400'">
            Completed
        </button>
    </div>

    <div class="p-4 space-y-3">
        <!-- New Orders List -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                        <p class="text-sm text-gray-500">Chinedu Okafor</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-green-600 block">₦ 35,000</span>
                        <span class="text-xs text-gray-400">2 mins ago</span>
                    </div>
                </div>
                <div class="bg-gray-50 p-2 rounded-lg text-xs text-gray-600 flex items-center mt-2">
                    <i class="fa-solid fa-location-dot mr-2 text-red-500"></i> Ikeja, Lagos
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">Iphone 13 Pro Case</h4>
                        <p class="text-sm text-gray-500">Toluwani O.</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-green-600 block">₦ 5,000</span>
                        <span class="text-xs text-gray-400">10 mins ago</span>
                    </div>
                </div>
                <div class="bg-gray-50 p-2 rounded-lg text-xs text-gray-600 flex items-center mt-2">
                    <i class="fa-solid fa-location-dot mr-2 text-red-500"></i> Lekki, Lagos
                </div>
            </a>
        </div>

        <!-- Shipped Orders List -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">Ankara Two-Piece</h4>
                        <p class="text-sm text-gray-500">Sarah Johnson</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-gray-600 block">₦ 15,000</span>
                        <span class="text-xs text-gray-400">Yesterday</span>
                    </div>
                </div>
                <div class="mt-2 text-xs font-bold text-blue-600">
                    <i class="fa-solid fa-truck-fast mr-1"></i> In Transit
                </div>
            </a>
        </div>

        <!-- Completed Orders List -->
        <div x-show="tab === 'completed'" class="text-center py-10" style="display: none;">
             <div class="text-gray-300 mb-2">
                <i class="fa-solid fa-box-open text-4xl"></i>
             </div>
             <p class="text-gray-500 font-medium">No completed orders yet.</p>
        </div>
    </div>
</div>
@endsection
