@extends('shopsynch.layouts.app')

@section('title', 'Orders')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
    <i class="fas fa-home text-xl"></i>
</a>
@endsection

@section('content')
<div x-data="{ currentTab: 'pending' }" class="space-y-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Orders</h1>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200">
        <button @click="currentTab = 'pending'" :class="{'border-blue-600 text-blue-600 font-medium': currentTab === 'pending', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'pending'}" class="flex-1 py-3 text-sm text-center border-b-2 transition-colors">
            New/Pending
        </button>
        <button @click="currentTab = 'shipped'" :class="{'border-blue-600 text-blue-600 font-medium': currentTab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'shipped'}" class="flex-1 py-3 text-sm text-center border-b-2 transition-colors">
            Shipped
        </button>
        <button @click="currentTab = 'completed'" :class="{'border-blue-600 text-blue-600 font-medium': currentTab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': currentTab !== 'completed'}" class="flex-1 py-3 text-sm text-center border-b-2 transition-colors">
            Completed
        </button>
    </div>

    <!-- Tab Content -->
    <div class="mt-4">

        <!-- Pending Orders -->
        <div x-show="currentTab === 'pending'" class="space-y-3">
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <div class="font-medium text-gray-800">AirForce 1 - Size 42</div>
                        <div class="text-sm text-gray-500"><i class="fas fa-user text-xs mr-1"></i> Emeka Okafor</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-green-600">₦25,000</div>
                        <div class="text-xs text-orange-500 bg-orange-50 px-2 py-1 rounded-md inline-block mt-1">Pending</div>
                    </div>
                </div>
                <div class="text-xs text-gray-400 mt-2 border-t pt-2 border-gray-50 flex justify-between">
                    <span>Order #ORD-8932</span>
                    <span>10 mins ago</span>
                </div>
            </a>
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <div class="font-medium text-gray-800">Vintage Denim Jacket</div>
                        <div class="text-sm text-gray-500"><i class="fas fa-user text-xs mr-1"></i> Sarah Johnson</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-green-600">₦15,000</div>
                        <div class="text-xs text-orange-500 bg-orange-50 px-2 py-1 rounded-md inline-block mt-1">Pending</div>
                    </div>
                </div>
                <div class="text-xs text-gray-400 mt-2 border-t pt-2 border-gray-50 flex justify-between">
                    <span>Order #ORD-8931</span>
                    <span>1 hour ago</span>
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="currentTab === 'shipped'" x-cloak class="space-y-3">
             <a href="{{ route('shopsynch.merchant.order_details', ['id' => 4]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <div class="font-medium text-gray-800">MacBook Pro Case</div>
                        <div class="text-sm text-gray-500"><i class="fas fa-user text-xs mr-1"></i> Chidi Nwosu</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-green-600">₦12,500</div>
                        <div class="text-xs text-blue-500 bg-blue-50 px-2 py-1 rounded-md inline-block mt-1">Shipped</div>
                    </div>
                </div>
                <div class="text-xs text-gray-400 mt-2 border-t pt-2 border-gray-50 flex justify-between">
                    <span>Order #ORD-8920</span>
                    <span>Yesterday</span>
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="currentTab === 'completed'" x-cloak class="space-y-3">
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 5]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <div class="font-medium text-gray-800 line-through">Wireless Earbuds</div>
                        <div class="text-sm text-gray-500"><i class="fas fa-user text-xs mr-1"></i> Amina Bello</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-600">₦20,000</div>
                        <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-md inline-block mt-1">Delivered</div>
                    </div>
                </div>
                <div class="text-xs text-gray-400 mt-2 border-t pt-2 border-gray-50 flex justify-between">
                    <span>Order #ORD-8901</span>
                    <span>Oct 12, 2023</span>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection