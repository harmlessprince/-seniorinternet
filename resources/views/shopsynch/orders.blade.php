@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div x-data="{ tab: 'pending' }" class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="bg-white px-6 py-4 shadow-sm z-10 sticky top-0">
        <h1 class="text-xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex gap-2 bg-gray-100 p-1 rounded-lg">
            <button @click="tab = 'pending'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'pending', 'text-gray-500 font-medium': tab !== 'pending'}" class="flex-1 py-2 text-sm rounded-md transition-all">Pending</button>
            <button @click="tab = 'shipped'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'shipped', 'text-gray-500 font-medium': tab !== 'shipped'}" class="flex-1 py-2 text-sm rounded-md transition-all">Shipped</button>
            <button @click="tab = 'completed'" :class="{'bg-white shadow-sm font-bold text-gray-900': tab === 'completed', 'text-gray-500 font-medium': tab !== 'completed'}" class="flex-1 py-2 text-sm rounded-md transition-all">Completed</button>
        </div>
    </header>

    <!-- Content List -->
    <div class="p-4 space-y-3 flex-1 overflow-y-auto pb-24">

        <!-- Pending List -->
        <template x-if="tab === 'pending'">
            <div class="space-y-3">
                <a href="{{ route('shopsynch.order-details', ['id' => '123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold text-gray-400">#ORD-123</span>
                        <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-bold">PENDING</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-shoe-prints text-gray-500"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800">AirForce 1 - Size 42</h4>
                            <p class="text-sm text-gray-600">Ngozi A.</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦25,000</p>
                            <p class="text-xs text-gray-400">2m ago</p>
                        </div>
                    </div>
                </a>
            </div>
        </template>

        <!-- Shipped List -->
        <template x-if="tab === 'shipped'">
            <div class="space-y-3">
                <a href="{{ route('shopsynch.order-details', ['id' => '122']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold text-gray-400">#ORD-122</span>
                        <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-1 rounded font-bold">SHIPPED</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tshirt text-gray-500"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-800">Vintage Tee</h4>
                            <p class="text-sm text-gray-600">Bayo O.</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦20,000</p>
                            <p class="text-xs text-gray-400">1h ago</p>
                        </div>
                    </div>
                </a>
            </div>
        </template>

        <!-- Completed List -->
        <template x-if="tab === 'completed'">
            <div class="space-y-3">
                <div class="text-center py-10">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-box-open text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-gray-900 font-bold">No completed orders yet</h3>
                    <p class="text-gray-500 text-sm">Completed orders will appear here.</p>
                </div>
            </div>
        </template>

    </div>
</div>
@endsection
