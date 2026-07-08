@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-20 overflow-y-auto" x-data="{ activeTab: 'new' }">

    <!-- Header -->
    <div class="bg-white px-6 pt-8 pb-4 shadow-sm border-b border-gray-100 sticky top-0 z-20">
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>

        <!-- Tabs -->
        <div class="flex mt-4 space-x-1 bg-gray-100 p-1 rounded-xl">
            <button @click="activeTab = 'new'" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-colors" :class="activeTab === 'new' ? 'bg-white shadow text-gray-900' : 'text-gray-500'">New (2)</button>
            <button @click="activeTab = 'shipped'" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-colors" :class="activeTab === 'shipped' ? 'bg-white shadow text-gray-900' : 'text-gray-500'">Shipped</button>
            <button @click="activeTab = 'completed'" class="flex-1 py-2 text-xs font-semibold rounded-lg transition-colors" :class="activeTab === 'completed' ? 'bg-white shadow text-gray-900' : 'text-gray-500'">Completed</button>
        </div>
    </div>

    <!-- Order List -->
    <div class="px-4 py-4 space-y-4">

        <!-- Tab: New -->
        <div x-show="activeTab === 'new'" class="space-y-4">
            <!-- Order Card -->
            <a href="{{ route('shopsynch.order.details', ['id' => 'ORD-9821']) }}" class="block bg-white rounded-2xl p-4 shadow-sm border border-gray-100 active:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    </div>
                    <p class="font-bold text-indigo-600">₦25,000</p>
                </div>
                <div class="flex items-center space-x-3 text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-user text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Oluwaseun Adebayo</p>
                        <p class="text-xs text-gray-500">Paid today, 2:45 PM</p>
                    </div>
                </div>
            </a>

            <!-- Order Card -->
            <a href="{{ route('shopsynch.order.details', ['id' => 'ORD-9820']) }}" class="block bg-white rounded-2xl p-4 shadow-sm border border-gray-100 active:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900">Nike Socks (3-Pack)</h3>
                    </div>
                    <p class="font-bold text-indigo-600">₦4,500</p>
                </div>
                <div class="flex items-center space-x-3 text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-user text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Chioma Nwosu</p>
                        <p class="text-xs text-gray-500">Paid today, 11:30 AM</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Tab: Shipped -->
        <div x-show="activeTab === 'shipped'" style="display: none;" class="space-y-4">
            <a href="{{ route('shopsynch.order.details', ['id' => 'ORD-9815']) }}" class="block bg-white rounded-2xl p-4 shadow-sm border border-gray-100 active:bg-gray-50 transition-colors opacity-80">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-800 mb-1">Shipped</span>
                        <h3 class="font-bold text-gray-900">Gucci Bag</h3>
                    </div>
                    <p class="font-bold text-gray-900">₦15,000</p>
                </div>
                <div class="flex items-center space-x-3 text-sm text-gray-600 border-t border-gray-50 pt-3">
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-user text-xs"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">Fatima Ibrahim</p>
                        <p class="text-xs text-gray-500">Shipped yesterday</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Tab: Completed -->
        <div x-show="activeTab === 'completed'" style="display: none;" class="space-y-4">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i class="fa-solid fa-box-open text-2xl"></i>
                </div>
                <p class="text-gray-500 text-sm">No completed orders yet.</p>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 pb-8">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-indigo-600">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.delivery-settings') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-gear text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>
</div>
@endsection