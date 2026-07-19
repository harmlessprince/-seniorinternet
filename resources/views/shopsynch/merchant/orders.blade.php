@extends('shopsynch.layouts.app')

@section('title', 'Orders')

@section('content')
    <!-- Header -->
    <header class="bg-white p-4 border-b border-gray-200 flex items-center gap-3 shadow-sm z-10">
        <a href="/shopsynch" class="text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold">Orders</h1>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col bg-gray-50 overflow-hidden" x-data="{ activeTab: 'new' }">

        <!-- Tabs -->
        <div class="flex border-b border-gray-200 bg-white">
            <button @click="activeTab = 'new'"
                    :class="activeTab === 'new' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
                    class="flex-1 py-3 text-sm font-bold text-center border-b-2 transition">
                New <span class="bg-blue-100 text-blue-600 text-[10px] px-1.5 py-0.5 rounded-full ml-1">2</span>
            </button>
            <button @click="activeTab = 'shipped'"
                    :class="activeTab === 'shipped' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
                    class="flex-1 py-3 text-sm font-bold text-center border-b-2 transition">
                Shipped
            </button>
            <button @click="activeTab = 'completed'"
                    :class="activeTab === 'completed' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
                    class="flex-1 py-3 text-sm font-bold text-center border-b-2 transition">
                Completed
            </button>
        </div>

        <!-- Order Lists -->
        <div class="flex-grow overflow-y-auto p-4 space-y-3 pb-24">

            <!-- New Orders Tab -->
            <div x-show="activeTab === 'new'" class="space-y-3">
                <a href="/shopsynch/order/1" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-bold text-white bg-blue-500 px-2 py-0.5 rounded-full mb-1 inline-block">Pending Fulfillment</span>
                            <h3 class="font-bold text-gray-900">Nike Air Force 1</h3>
                        </div>
                        <p class="font-bold text-gray-900">₦45,000</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-500 gap-4 mt-3 pt-3 border-t border-gray-50">
                        <span class="flex items-center gap-1"><i class="fas fa-user text-gray-400"></i> John Doe</span>
                        <span class="flex items-center gap-1"><i class="fas fa-clock text-gray-400"></i> 2 hrs ago</span>
                    </div>
                </a>

                <a href="/shopsynch/order/2" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-bold text-white bg-blue-500 px-2 py-0.5 rounded-full mb-1 inline-block">Pending Fulfillment</span>
                            <h3 class="font-bold text-gray-900">Custom T-Shirt (Black)</h3>
                        </div>
                        <p class="font-bold text-gray-900">₦12,500</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-500 gap-4 mt-3 pt-3 border-t border-gray-50">
                        <span class="flex items-center gap-1"><i class="fas fa-user text-gray-400"></i> Sarah Williams</span>
                        <span class="flex items-center gap-1"><i class="fas fa-clock text-gray-400"></i> 5 hrs ago</span>
                    </div>
                </a>
            </div>

            <!-- Shipped Orders Tab -->
            <div x-show="activeTab === 'shipped'" class="space-y-3" style="display: none;">
                <a href="/shopsynch/order/3" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="text-[10px] font-bold text-gray-600 bg-gray-200 px-2 py-0.5 rounded-full mb-1 inline-block">Shipped</span>
                            <h3 class="font-bold text-gray-900">Gucci Bag</h3>
                        </div>
                        <p class="font-bold text-gray-900">₦85,000</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-500 gap-4 mt-3 pt-3 border-t border-gray-50">
                        <span class="flex items-center gap-1"><i class="fas fa-user text-gray-400"></i> Jane Smith</span>
                        <span class="flex items-center gap-1"><i class="fas fa-calendar text-gray-400"></i> Yesterday</span>
                    </div>
                </a>
            </div>

            <!-- Completed Orders Tab -->
            <div x-show="activeTab === 'completed'" class="space-y-3" style="display: none;">
                <div class="text-center py-10 text-gray-400">
                    <i class="fas fa-box-open text-4xl mb-3"></i>
                    <p class="text-sm">No completed orders yet.</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Create Link FAB -->
    <a href="/shopsynch/create-link" class="absolute bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition z-10">
        <i class="fas fa-plus text-xl"></i>
    </a>
@endsection