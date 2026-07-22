@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<!-- Header -->
<div class="bg-white p-4 shadow-sm flex items-center z-10 sticky top-0">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 mr-4 text-xl"><i class="fas fa-arrow-left"></i></a>
    <h1 class="font-bold text-xl text-gray-900">Orders</h1>
</div>

<div class="flex-grow flex flex-col h-full bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Tabs -->
    <div class="bg-white px-4 border-b border-gray-200 sticky top-[60px] z-10">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                New
                <span class="ml-1 bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs">2</span>
            </button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Completed
            </button>
        </nav>
    </div>

    <!-- Order List -->
    <div class="p-4 flex-grow overflow-y-auto">
        <!-- New Orders -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-lg bg-gray-100 object-cover overflow-hidden mr-3">
                        <!-- Mock Image -->
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-500"><i class="fas fa-shoe-prints"></i></div>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Oluwaseun • ₦ 25,000</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">New</span>
                    <p class="text-[10px] text-gray-400 mt-1">2 mins ago</p>
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-lg bg-gray-100 object-cover overflow-hidden mr-3">
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-500"><i class="fas fa-tshirt"></i></div>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Vintage Tee</p>
                        <p class="text-xs text-gray-500">Chidi • ₦ 8,500</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">New</span>
                    <p class="text-[10px] text-gray-400 mt-1">1 hr ago</p>
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-lg bg-gray-100 object-cover overflow-hidden mr-3">
                        <div class="w-full h-full bg-gray-300 flex items-center justify-center text-gray-500"><i class="fas fa-gift"></i></div>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Human Hair Wig</p>
                        <p class="text-xs text-gray-500">Amaka • ₦ 120,000</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Shipped</span>
                    <p class="text-[10px] text-gray-400 mt-1">Yesterday</p>
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
            <div class="text-center py-10 text-gray-500">
                <i class="fas fa-box-open text-4xl mb-3 text-gray-300"></i>
                <p>No completed orders yet.</p>
            </div>
        </div>
    </div>
</div>
@endsection
