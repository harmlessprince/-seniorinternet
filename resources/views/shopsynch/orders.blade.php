@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="{ tab: 'new' }" class="flex-1 flex flex-col bg-gray-50 h-full relative">

    <!-- Header -->
    <div class="bg-white px-6 pt-4 pb-0 shadow-sm z-10 relative">
        <div class="flex items-center gap-4 mb-4">
            <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="p-2 -ml-2 rounded-full hover:bg-gray-100">
                <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </button>
            <h1 class="text-xl font-bold text-gray-900">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex border-b border-gray-200">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'border-gray-900 text-gray-900 font-bold' : 'border-transparent text-gray-500 font-medium'" class="flex-1 py-3 text-center border-b-2 text-sm">New (2)</button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-gray-900 text-gray-900 font-bold' : 'border-transparent text-gray-500 font-medium'" class="flex-1 py-3 text-center border-b-2 text-sm">Shipped</button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-gray-900 text-gray-900 font-bold' : 'border-transparent text-gray-500 font-medium'" class="flex-1 py-3 text-center border-b-2 text-sm">Completed</button>
        </div>
    </div>

    <!-- Order List -->
    <div class="flex-1 overflow-y-auto px-6 py-4 pb-24 space-y-4">

        <!-- NEW TAB -->
        <div x-show="tab === 'new'">
            <!-- Order Card 1 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md mb-2">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                        <p class="text-gray-500 text-sm">1 item • Paid 2 hours ago</p>
                    </div>
                    <p class="font-bold text-green-600 text-lg">₦35,000</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-3 mb-3 border border-gray-100">
                    <p class="text-xs text-gray-500 font-semibold mb-1 uppercase">Customer Details</p>
                    <p class="font-bold text-gray-800 text-sm">Adeola Johnson</p>
                    <p class="text-gray-600 text-sm mb-1">0801 234 5678</p>
                    <p class="text-gray-600 text-sm">14 Awolowo Road, Ikoyi, Lagos</p>
                </div>

                <div class="flex gap-2">
                    <button class="flex-1 bg-gray-900 text-white font-bold py-2 rounded-xl text-sm hover:bg-gray-800">Mark Shipped</button>
                    <button class="px-4 border border-gray-300 text-gray-700 font-bold py-2 rounded-xl text-sm flex items-center justify-center hover:bg-gray-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block px-2 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-md mb-2">Pending Fulfillment</span>
                        <h3 class="font-bold text-gray-900 text-lg">Samsung S22 Ultra Case</h3>
                        <p class="text-gray-500 text-sm">2 items • Paid 5 hours ago</p>
                    </div>
                    <p class="font-bold text-green-600 text-lg">₦15,000</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-3 mb-3 border border-gray-100">
                    <p class="text-xs text-gray-500 font-semibold mb-1 uppercase">Customer Details</p>
                    <p class="font-bold text-gray-800 text-sm">Chidi Okeke</p>
                    <p class="text-gray-600 text-sm mb-1">0909 876 5432</p>
                    <p class="text-gray-600 text-sm">45 Independence Layout, Enugu</p>
                </div>

                <div class="flex gap-2">
                    <button class="flex-1 bg-gray-900 text-white font-bold py-2 rounded-xl text-sm hover:bg-gray-800">Mark Shipped</button>
                    <button class="px-4 border border-gray-300 text-gray-700 font-bold py-2 rounded-xl text-sm flex items-center justify-center hover:bg-gray-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- SHIPPED TAB -->
        <div x-show="tab === 'shipped'" style="display: none;">
            <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-4 opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs font-bold rounded-md mb-2">On the way</span>
                        <h3 class="font-bold text-gray-900 text-lg">MacBook Pro Charger</h3>
                        <p class="text-gray-500 text-sm">1 item • Shipped yesterday</p>
                    </div>
                </div>
                <button class="w-full border border-gray-300 text-gray-700 font-bold py-2 rounded-xl text-sm hover:bg-gray-50 mt-2">Mark Completed</button>
            </div>
        </div>

        <!-- COMPLETED TAB -->
        <div x-show="tab === 'completed'" style="display: none;">
             <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm mb-4 opacity-50">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-md mb-2">Delivered</span>
                        <h3 class="font-bold text-gray-900 text-lg">Nike Dunk Low</h3>
                        <p class="text-gray-500 text-sm">1 item • Completed 3 days ago</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
