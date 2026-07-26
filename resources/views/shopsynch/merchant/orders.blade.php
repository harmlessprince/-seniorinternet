@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'pending' }" class="flex-grow flex flex-col bg-gray-50 pb-24">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center space-x-4 z-10 sticky top-0 shrink-0">
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-4 border-b border-gray-200 sticky top-[60px] z-10">
        <div class="flex space-x-6">
            <button @click="tab = 'pending'" :class="tab === 'pending' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-4 border-b-2 font-medium text-sm transition-colors whitespace-nowrap">
                New/Pending <span class="bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs ml-1">2</span>
            </button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-4 border-b-2 font-medium text-sm transition-colors whitespace-nowrap">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-4 border-b-2 font-medium text-sm transition-colors whitespace-nowrap">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="p-4 flex-grow overflow-y-auto space-y-3">

        <!-- Pending Orders -->
        <div x-show="tab === 'pending'" class="space-y-3">
            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-primary transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <span class="bg-yellow-100 text-yellow-700 py-1 px-2 rounded text-[10px] font-bold uppercase tracking-wider">Pending Fulfillment</span>
                    <span class="text-xs text-gray-400">10 mins ago</span>
                </div>
                <div class="flex justify-between items-center mb-1">
                    <h3 class="font-bold text-gray-900">Nike AirForce 1</h3>
                    <p class="font-bold text-primary">₦45,000</p>
                </div>
                <p class="text-sm text-gray-600"><i class="far fa-user mr-1"></i> Chidi Okeke</p>
            </a>

            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-122']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-primary transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <span class="bg-green-100 text-green-700 py-1 px-2 rounded text-[10px] font-bold uppercase tracking-wider">Paid - New</span>
                    <span class="text-xs text-gray-400">2 hrs ago</span>
                </div>
                <div class="flex justify-between items-center mb-1">
                    <h3 class="font-bold text-gray-900">Versace Shirt (M)</h3>
                    <p class="font-bold text-primary">₦15,500</p>
                </div>
                <p class="text-sm text-gray-600"><i class="far fa-user mr-1"></i> Sarah Martins</p>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-121']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-primary transition-colors opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <span class="bg-blue-100 text-blue-700 py-1 px-2 rounded text-[10px] font-bold uppercase tracking-wider">Shipped</span>
                    <span class="text-xs text-gray-400">Yesterday</span>
                </div>
                <div class="flex justify-between items-center mb-1">
                    <h3 class="font-bold text-gray-900">Rolex Submariner</h3>
                    <p class="font-bold text-primary">₦85,000</p>
                </div>
                <p class="text-sm text-gray-600"><i class="far fa-user mr-1"></i> John Doe</p>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
             <div class="text-center py-10">
                 <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                     <i class="fas fa-box-open text-gray-400 text-2xl"></i>
                 </div>
                 <p class="text-gray-500 font-medium">No completed orders yet.</p>
             </div>
        </div>

    </div>

    <!-- Bottom Nav -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-around items-center z-10 pb-6">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders') }}" class="flex flex-col items-center text-primary">
            <i class="fas fa-list-alt text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
    </div>
</div>
@endsection
