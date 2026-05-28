@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="h-full min-h-screen relative flex flex-col bg-gray-50 pb-20">

    <!-- Top Header -->
    <div class="bg-white px-6 py-5 shadow-sm sticky top-0 z-10 flex items-center">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 px-4 sticky top-[68px] z-10">
        <div class="flex space-x-1">
            <button @click="tab = 'new'" :class="{'border-blue-600 text-blue-600': tab === 'new', 'border-transparent text-gray-500': tab !== 'new'}" class="flex-1 py-3 text-sm font-semibold border-b-2 transition-colors">
                New <span class="bg-blue-100 text-blue-800 py-0.5 px-2 rounded-full text-xs ml-1">2</span>
            </button>
            <button @click="tab = 'shipped'" :class="{'border-blue-600 text-blue-600': tab === 'shipped', 'border-transparent text-gray-500': tab !== 'shipped'}" class="flex-1 py-3 text-sm font-semibold border-b-2 transition-colors">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="{'border-blue-600 text-blue-600': tab === 'completed', 'border-transparent text-gray-500': tab !== 'completed'}" class="flex-1 py-3 text-sm font-semibold border-b-2 transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-4 flex-grow">

        <!-- New Orders List -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.order_details', ['id' => 'ORD-123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-400 active:scale-[0.98] transition-transform">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                        <p class="text-gray-500 text-sm">Chinedu Okafor</p>
                    </div>
                    <p class="font-bold text-gray-900">₦ 25,000</p>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400">Paid 2 mins ago</span>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-medium">Pending Fulfillment</span>
                </div>
            </a>

            <a href="{{ route('shopsynch.order_details', ['id' => 'ORD-124']) }}" class="block bg-white p-4 rounded-xl shadow-sm border-l-4 border-yellow-400 active:scale-[0.98] transition-transform">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Gucci Bag</h3>
                        <p class="text-gray-500 text-sm">Amina Bello</p>
                    </div>
                    <p class="font-bold text-gray-900">₦ 20,000</p>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400">Paid 1 hour ago</span>
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-medium">Pending Fulfillment</span>
                </div>
            </a>
        </div>

        <!-- Shipped Orders List -->
        <div x-show="tab === 'shipped'" style="display: none;" class="space-y-3">
             <div class="bg-white p-4 rounded-xl shadow-sm border-l-4 border-blue-400">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">Macbook Pro Charger</h3>
                        <p class="text-gray-500 text-sm">Tunde Bakare</p>
                    </div>
                    <p class="font-bold text-gray-900">₦ 15,000</p>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100">
                    <span class="text-xs text-gray-400">Shipped yesterday</span>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-medium">En Route</span>
                </div>
            </div>
        </div>

        <!-- Completed Orders List -->
        <div x-show="tab === 'completed'" style="display: none;" class="space-y-3">
            <div class="text-center py-10">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation (Mock) -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-safe z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="#" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>
</div>
@endsection
