@extends('shopsynch.layouts.app')

@section('header')
<div class="bg-white text-gray-900 p-4 shadow-sm flex items-center justify-between border-b border-gray-100 sticky top-0 z-20">
    <div class="flex items-center">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl font-bold">Orders</h1>
    </div>
</div>
@endsection

@section('content')
<div class="flex-grow flex flex-col bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Tabs -->
    <div class="flex border-b border-gray-200 bg-white sticky top-[60px] z-10">
        <button @click="tab = 'new'" :class="{'border-blue-600 text-blue-600': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}" class="flex-1 py-4 px-1 text-center border-b-2 font-semibold text-sm">
            New/Pending
        </button>
        <button @click="tab = 'shipped'" :class="{'border-blue-600 text-blue-600': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="flex-1 py-4 px-1 text-center border-b-2 font-semibold text-sm">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="{'border-blue-600 text-blue-600': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="flex-1 py-4 px-1 text-center border-b-2 font-semibold text-sm">
            Completed
        </button>
    </div>

    <!-- Order Lists -->
    <div class="p-4 space-y-3">
        <!-- New Tab -->
        <div x-show="tab === 'new'" class="space-y-3">
             <a href="{{ route('shopsynch.order-details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500 font-medium">Order #ORD-8492 • Today, 10:42 AM</p>
                    </div>
                    <p class="font-bold text-green-600 text-lg">₦25,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 bg-gray-50 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Chuks Ebuka
                </div>
            </a>
            <a href="{{ route('shopsynch.order-details', 4) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Zara Corporate Dress</p>
                        <p class="text-sm text-gray-500 font-medium">Order #ORD-8493 • Today, 11:15 AM</p>
                    </div>
                    <p class="font-bold text-green-600 text-lg">₦15,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600 bg-gray-50 p-2 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Ify Nwosu
                </div>
            </a>
        </div>

        <!-- Shipped Tab -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.order-details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Samsung S22 Ultra Case</p>
                        <p class="text-sm text-gray-500 font-medium">Order #ORD-8491 • Yesterday</p>
                    </div>
                    <p class="font-bold text-green-600 text-lg">₦8,500</p>
                </div>
                 <div class="flex items-center text-sm text-gray-600 bg-blue-50 text-blue-800 p-2 rounded-lg font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                    Out for delivery
                </div>
            </a>
        </div>

        <!-- Completed Tab -->
        <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.order-details', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Gucci Belt (Replica)</p>
                        <p class="text-sm text-gray-500 font-medium">Order #ORD-8480 • 3 days ago</p>
                    </div>
                    <p class="font-bold text-gray-600 text-lg">₦12,000</p>
                </div>
                 <div class="flex items-center text-sm text-gray-600 bg-green-50 text-green-800 p-2 rounded-lg font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Delivered
                </div>
            </a>
        </div>
    </div>
</div>
@endsection