@extends('layouts.shopsynch')

@section('content')
<!-- Navigation Bar (Mobile) -->
<nav class="bg-white border-b border-gray-200 fixed top-0 w-full max-w-[430px] z-10">
    <div class="px-4 py-3 flex items-center">
        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4"><i class="fa-solid fa-arrow-left text-lg"></i></a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 px-4 mt-2">
        <button class="w-1/3 py-3 text-sm font-medium text-green-600 border-b-2 border-green-600">New</button>
        <button class="w-1/3 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">Shipped</button>
        <button class="w-1/3 py-3 text-sm font-medium text-gray-500 hover:text-gray-700">Completed</button>
    </div>
</nav>

<div class="pt-28 pb-24 px-4 h-full min-h-screen">

    <!-- Order List -->
    <div class="space-y-4">
        <!-- Order Card 1 -->
        <a href="{{ route('orders.show', 1) }}" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-400"></div>
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-xs text-gray-500">Ord #1042 • Today, 2:30 PM</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                    Pending Fulfillment
                </span>
            </div>
            <div class="flex items-center text-sm text-gray-600 mt-3">
                <i class="fa-regular fa-user w-5 text-center mr-1"></i> Chinedu Okafor
            </div>
            <div class="flex items-center text-sm text-gray-600 mt-1">
                <i class="fa-solid fa-location-dot w-5 text-center mr-1 text-gray-400"></i> Ikeja, Lagos
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center">
                <p class="text-sm font-bold text-gray-900">Total: ₦27,500</p>
                <button class="text-sm font-medium text-green-600">View Details <i class="fa-solid fa-chevron-right text-[10px] ml-1"></i></button>
            </div>
        </a>

        <!-- Order Card 2 -->
        <a href="{{ route('orders.show', 2) }}" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-400"></div>
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="font-bold text-gray-900">Samsung S21 Case</h3>
                    <p class="text-xs text-gray-500">Ord #1041 • Today, 1:15 PM</p>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                    Pending Fulfillment
                </span>
            </div>
            <div class="flex items-center text-sm text-gray-600 mt-3">
                <i class="fa-regular fa-user w-5 text-center mr-1"></i> Aisha Bello
            </div>
            <div class="flex items-center text-sm text-gray-600 mt-1">
                <i class="fa-solid fa-location-dot w-5 text-center mr-1 text-gray-400"></i> Lekki Phase 1, Lagos
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center">
                <p class="text-sm font-bold text-gray-900">Total: ₦7,000</p>
                <button class="text-sm font-medium text-green-600">View Details <i class="fa-solid fa-chevron-right text-[10px] ml-1"></i></button>
            </div>
        </a>
    </div>

</div>

<!-- Bottom Navigation -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 flex justify-around items-center pb-safe pt-2 px-2 z-10" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('orders.index') }}" class="flex flex-col items-center p-2 text-green-600">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('settings') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</div>
@endsection
