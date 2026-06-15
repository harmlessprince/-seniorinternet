@extends('shopsynch.layout')

@section('content')
<div x-data="{ activeTab: 'new' }" class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white p-4 border-b border-gray-200 flex items-center shadow-sm sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-lg font-bold">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 bg-white sticky top-[60px] z-10 shadow-sm">
        <button @click="activeTab = 'new'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'new', 'border-transparent text-gray-500': activeTab !== 'new'}" class="flex-1 py-4 text-sm text-center border-b-2 transition">
            New
        </button>
        <button @click="activeTab = 'shipped'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'shipped', 'border-transparent text-gray-500': activeTab !== 'shipped'}" class="flex-1 py-4 text-sm text-center border-b-2 transition">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="{'border-blue-600 text-blue-600 font-bold': activeTab === 'completed', 'border-transparent text-gray-500': activeTab !== 'completed'}" class="flex-1 py-4 text-sm text-center border-b-2 transition">
            Completed
        </button>
    </div>

    <div class="p-4">
        <!-- New Orders List -->
        <div x-show="activeTab === 'new'" class="space-y-4" x-transition>
            <a href="{{ route('shopsynch.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">AirForce 1 - Size 42</h4>
                        <p class="text-xs text-gray-500">Ngozi A. • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 35,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mt-1">Pending</span>
                </div>
            </a>

            <a href="{{ route('shopsynch.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Ankara Fabric (6 Yards)</h4>
                        <p class="text-xs text-gray-500">Tunde B. • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 15,500</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mt-1">Pending</span>
                </div>
            </a>
        </div>

        <!-- Empty State for Shipped/Completed -->
        <div x-show="activeTab !== 'new'" class="text-center py-12" x-cloak>
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            </div>
            <p class="text-gray-500">No orders here yet.</p>
        </div>
    </div>
</div>
@endsection