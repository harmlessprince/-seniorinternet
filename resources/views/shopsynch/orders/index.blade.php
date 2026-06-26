@extends('shopsynch.layout')

@section('header')
    <h1 class="text-xl font-bold">Orders</h1>
@endsection

@section('content')
<div x-data="{ tab: 'new' }" class="p-4 relative min-h-screen">

    <!-- Tabs -->
    <div class="flex space-x-2 bg-gray-200 p-1 rounded-xl mb-6">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-semibold'" class="flex-1 py-2 text-sm rounded-lg transition-colors">
            New (2)
        </button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-semibold'" class="flex-1 py-2 text-sm rounded-lg transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white shadow-sm font-bold text-gray-900' : 'text-gray-500 font-semibold'" class="flex-1 py-2 text-sm rounded-lg transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List: New -->
    <div x-show="tab === 'new'" class="space-y-4">
        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', 'ORD-1234') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-xs text-gray-500">Chiamaka Adebayo • 08012345678</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦45,000</p>
                    <p class="text-[10px] text-gray-400">2h ago</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 mt-3 pt-3 border-t border-gray-50">
                <i class="fas fa-map-marker-alt text-gray-400 text-xs"></i>
                <p class="text-xs text-gray-600 truncate">14 Awolowo Road, Ikeja, Lagos</p>
            </div>
        </a>

        <!-- Order Card -->
        <a href="{{ route('shopsynch.orders.show', 'ORD-5678') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 transition-colors">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">Vintage Tee</h3>
                    <p class="text-xs text-gray-500">David O. • 09087654321</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦12,500</p>
                    <p class="text-[10px] text-gray-400">5h ago</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 mt-3 pt-3 border-t border-gray-50">
                <i class="fas fa-map-marker-alt text-gray-400 text-xs"></i>
                <p class="text-xs text-gray-600 truncate">Lekki Phase 1, Lagos</p>
            </div>
        </a>
    </div>

    <!-- Order List: Shipped -->
    <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
        <div class="text-center py-10">
            <i class="fas fa-truck text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No shipped orders yet.</p>
        </div>
    </div>

    <!-- Order List: Completed -->
    <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
        <div class="text-center py-10">
            <i class="fas fa-check-circle text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No completed orders yet.</p>
        </div>
    </div>

</div>
@endsection

@section('bottom-nav')
<div class="flex justify-around items-center pt-2">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-green-600">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-truck text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Delivery</span>
    </a>
</div>
@endsection