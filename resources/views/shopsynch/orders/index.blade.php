@extends('shopsynch.layout')

@section('title', 'Orders - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto" x-data="{ tab: 'new' }">
    <!-- Header -->
    <div class="flex items-center mt-6 mb-6">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="text-gray-500 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </button>
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 mb-6">
        <button @click="tab = 'new'" :class="{'border-blue-600 text-blue-600': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}" class="w-1/3 py-3 text-center border-b-2 font-medium text-sm transition-colors">
            New (2)
        </button>
        <button @click="tab = 'shipped'" :class="{'border-blue-600 text-blue-600': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="w-1/3 py-3 text-center border-b-2 font-medium text-sm transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="{'border-blue-600 text-blue-600': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="w-1/3 py-3 text-center border-b-2 font-medium text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="space-y-4">
        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-4">
            <!-- Order Card -->
            <div onclick="window.location.href='/shopsynch/orders/1'" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mb-2">
                            Pending Fulfillment
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">₦45,000</p>
                    </div>
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <p><i class="far fa-user mr-1"></i> Aisha Bello</p>
                    <p>2 mins ago</p>
                </div>
            </div>

            <div onclick="window.location.href='/shopsynch/orders/2'" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mb-2">
                            Pending Fulfillment
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">Iphone 13 Pro Max Case</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">₦12,500</p>
                    </div>
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <p><i class="far fa-user mr-1"></i> Kunle Adebayo</p>
                    <p>3 hours ago</p>
                </div>
            </div>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mb-2">
                            In Transit
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">Casio Vintage Watch</h3>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">₦22,000</p>
                    </div>
                </div>
                <div class="flex justify-between items-center text-xs text-gray-500">
                    <p><i class="far fa-user mr-1"></i> Chidi Okeke</p>
                    <p>Yesterday</p>
                </div>
            </div>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" class="text-center py-10" style="display: none;">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                <i class="fas fa-box-open text-2xl text-gray-400"></i>
            </div>
            <h3 class="text-sm font-medium text-gray-900">No completed orders yet</h3>
            <p class="text-sm text-gray-500 mt-1">Orders you mark as delivered will appear here.</p>
        </div>
    </div>
</div>
@endsection