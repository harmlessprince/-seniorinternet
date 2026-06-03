@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Header -->
    <div class="bg-white p-4 border-b flex items-center sticky top-0 z-10 shadow-sm">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-600 hover:text-black">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white border-b px-4 flex space-x-6 overflow-x-auto hide-scrollbar sticky top-[60px] z-10">
        <button @click="tab = 'new'" :class="{'border-black text-black font-semibold': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}" class="whitespace-nowrap py-4 border-b-2 transition-colors">
            New / Pending (2)
        </button>
        <button @click="tab = 'shipped'" :class="{'border-black text-black font-semibold': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="whitespace-nowrap py-4 border-b-2 transition-colors">
            Shipped (1)
        </button>
        <button @click="tab = 'completed'" :class="{'border-black text-black font-semibold': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="whitespace-nowrap py-4 border-b-2 transition-colors">
            Completed (0)
        </button>
    </div>

    <!-- List -->
    <div class="p-4 space-y-4">

        <!-- New Tab -->
        <div x-show="tab === 'new'" class="space-y-4">
            <a href="{{ route('shopsynch.orders.details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center text-lg">👟</div>
                        <div>
                            <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                            <p class="text-sm text-gray-500">ORD-5928 • Today, 10:45 AM</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                    <div>
                        <p class="text-sm font-medium text-gray-900">John Doe</p>
                        <p class="text-xs text-gray-500">Ikeja, Lagos</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦25,000</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.details', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center text-lg">👕</div>
                        <div>
                            <h4 class="font-bold text-gray-900">Vintage T-Shirt</h4>
                            <p class="text-sm text-gray-500">ORD-5929 • Today, 11:30 AM</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Sarah Johnson</p>
                        <p class="text-xs text-gray-500">Lekki, Lagos</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦12,500</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Shipped Tab -->
        <div x-show="tab === 'shipped'" x-cloak class="space-y-4">
            <a href="{{ route('shopsynch.orders.details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-md flex items-center justify-center text-lg">📱</div>
                        <div>
                            <h4 class="font-bold text-gray-900">iPhone Case</h4>
                            <p class="text-sm text-gray-500">ORD-5920 • Yesterday</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Jane Smith</p>
                        <p class="text-xs text-gray-500">Abuja, FCT</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦5,000</p>
                        <p class="text-xs text-blue-600 font-medium">Shipped</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Completed Tab -->
        <div x-show="tab === 'completed'" x-cloak class="flex flex-col items-center justify-center py-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            <p class="text-gray-500 font-medium">No completed orders yet.</p>
        </div>

    </div>
</div>
@endsection
