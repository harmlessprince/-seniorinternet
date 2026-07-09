@extends('shopsynch.layout')

@section('title', 'Orders')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Orders</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="p-4" x-data="{ activeTab: 'new' }">

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 mb-6">
        <button @click="activeTab = 'new'" :class="{'border-blue-600 text-blue-600': activeTab === 'new', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'new'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            New <span class="bg-blue-100 text-blue-800 py-0.5 px-2 rounded-full text-xs ml-1">2</span>
        </button>
        <button @click="activeTab = 'shipped'" :class="{'border-blue-600 text-blue-600': activeTab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'shipped'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="{'border-blue-600 text-blue-600': activeTab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== 'completed'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            Completed
        </button>
    </div>

    <!-- Tab Content: New -->
    <div x-show="activeTab === 'new'" class="space-y-4">
        <a href="{{ route('shopsynch.order_details', 1) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Chidi O. • 10 mins ago</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block text-lg">₦45,000</span>
                    <span class="text-xs text-gray-400">Paid via Paystack</span>
                </div>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg flex items-center justify-between">
                <span class="text-sm text-gray-700"><i class="fa-solid fa-location-dot text-gray-400 mr-2"></i> Yaba, Lagos</span>
                <i class="fa-solid fa-chevron-right text-gray-400"></i>
            </div>
        </a>

        <a href="{{ route('shopsynch.order_details', 2) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg">Gucci Handbag</h4>
                    <p class="text-sm text-gray-500">Aisha T. • 2 hours ago</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block text-lg">₦85,000</span>
                    <span class="text-xs text-gray-400">Paid via Paystack</span>
                </div>
            </div>
            <div class="bg-gray-50 p-3 rounded-lg flex items-center justify-between">
                <span class="text-sm text-gray-700"><i class="fa-solid fa-location-dot text-gray-400 mr-2"></i> Lekki Phase 1, Lagos</span>
                <i class="fa-solid fa-chevron-right text-gray-400"></i>
            </div>
        </a>
    </div>

    <!-- Tab Content: Shipped -->
    <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
         <div class="text-center py-10">
            <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No shipped orders yet.</p>
        </div>
    </div>

    <!-- Tab Content: Completed -->
    <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
        <a href="#" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm opacity-75">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg">MacBook Pro Charger</h4>
                    <p class="text-sm text-gray-500">Femi B. • 2 days ago</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block text-lg">₦25,000</span>
                </div>
            </div>
             <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium"><i class="fa-solid fa-check mr-1"></i> Delivered</span>
        </a>
    </div>

</div>
@endsection

@section('footer')
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-xs font-medium">Orders</span>
    </a>
@endsection
