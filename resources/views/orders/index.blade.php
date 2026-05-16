@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="font-bold text-xl text-gray-900">Orders</h1>
</header>

<!-- Tabs -->
<div class="bg-white px-2 border-b border-gray-200 sticky top-[61px] z-10 flex overflow-x-auto hide-scrollbar">
    <button class="px-4 py-3 border-b-2 border-blue-600 text-blue-600 font-bold text-sm whitespace-nowrap">
        New (2)
    </button>
    <button class="px-4 py-3 border-b-2 border-transparent text-gray-500 font-medium text-sm whitespace-nowrap hover:text-gray-700">
        Shipped (15)
    </button>
    <button class="px-4 py-3 border-b-2 border-transparent text-gray-500 font-medium text-sm whitespace-nowrap hover:text-gray-700">
        Completed (142)
    </button>
</div>

<div class="flex-1 overflow-y-auto bg-gray-50 p-4 space-y-4">
    <!-- Order Card 1 -->
    <a href="{{ route('orders.show') }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-3">
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Order #ORD-8492</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦35,000</p>
                <p class="text-xs text-gray-400">2 mins ago</p>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
            <div class="flex items-center">
                <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs mr-2">
                    TO
                </div>
                <p class="text-sm text-gray-700 font-medium">Toluwani O.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                Action Needed
            </span>
        </div>
    </a>

    <!-- Order Card 2 -->
    <a href="{{ route('orders.show') }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow">
        <div class="flex justify-between items-start mb-3">
            <div>
                <p class="font-bold text-gray-900">Gucci Belt (Authentic)</p>
                <p class="text-xs text-gray-500">Order #ORD-8491</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦18,500</p>
                <p class="text-xs text-gray-400">1 hr ago</p>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
            <div class="flex items-center">
                <div class="h-8 w-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-xs mr-2">
                    CO
                </div>
                <p class="text-sm text-gray-700 font-medium">Chioma O.</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                Action Needed
            </span>
        </div>
    </a>
</div>

<style>
.hide-scrollbar::-webkit-scrollbar {
    display: none;
}
.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
@endsection
