@extends('shopsynch.layout')

@section('content')
<div x-data="{ activeTab: 'new' }" class="flex-grow flex flex-col h-screen overflow-hidden">

    <!-- Header -->
    <div class="p-4 border-b border-gray-100 flex items-center bg-white z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-100 bg-white z-10 px-4 pt-2">
        <button @click="activeTab = 'new'" :class="{'border-black text-black font-bold': activeTab === 'new', 'border-transparent text-gray-500': activeTab !== 'new'}" class="flex-1 py-3 text-center border-b-2 text-sm transition">
            New (2)
        </button>
        <button @click="activeTab = 'shipped'" :class="{'border-black text-black font-bold': activeTab === 'shipped', 'border-transparent text-gray-500': activeTab !== 'shipped'}" class="flex-1 py-3 text-center border-b-2 text-sm transition">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="{'border-black text-black font-bold': activeTab === 'completed', 'border-transparent text-gray-500': activeTab !== 'completed'}" class="flex-1 py-3 text-center border-b-2 text-sm transition">
            Completed
        </button>
    </div>

    <!-- Orders List (Scrollable) -->
    <div class="flex-grow overflow-y-auto p-4 bg-gray-50">

        <!-- New Orders Tab -->
        <div x-show="activeTab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.order.details', 1) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Ord #1042 • 2 mins ago</p>
                    </div>
                    <p class="font-bold text-green-600">₦25,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center mr-2 text-xs"><i class="fas fa-user"></i></div>
                    Chukwudi N. • Lagos (Ikeja)
                </div>
            </a>

            <a href="{{ route('shopsynch.order.details', 2) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900">Gucci Bag - Black</p>
                        <p class="text-xs text-gray-500">Ord #1041 • 15 mins ago</p>
                    </div>
                    <p class="font-bold text-green-600">₦45,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center mr-2 text-xs"><i class="fas fa-user"></i></div>
                    Amina Bello • Abuja (Wuse)
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="activeTab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.order.details', 3) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900">MacBook Pro Case</p>
                        <p class="text-xs text-gray-500">Ord #1040 • 1 hr ago</p>
                    </div>
                    <p class="font-bold text-gray-900">₦15,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-medium mr-2">In Transit</span>
                    Sarah J.
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="activeTab === 'completed'" class="space-y-3" style="display: none;">
             <div class="text-center py-10 text-gray-400">
                <i class="fas fa-box-open text-4xl mb-3"></i>
                <p>No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection
