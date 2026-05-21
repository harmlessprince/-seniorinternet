@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/dashboard" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
    </header>

    <!-- Tabs -->
    <div class="bg-white px-6 border-b border-gray-200 sticky top-[80px] z-10">
        <nav class="-mb-px flex space-x-6">
            <a href="#" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm">
                New
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Shipped
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Completed
            </a>
        </nav>
    </div>

    <!-- Order List -->
    <main class="flex-1 p-6 overflow-y-auto space-y-4">

        <!-- Order Card 1 -->
        <a href="/shopsynch/orders/1" class="block bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-bold text-lg text-gray-900">AirForce 1 - Size 42</h3>
                    <p class="text-sm text-gray-500">Chinedu Okeke</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block">₦35,000</span>
                    <span class="text-xs text-gray-400">10 mins ago</span>
                </div>
            </div>
            <div class="flex items-center text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded w-max">
                <span class="w-2 h-2 rounded-full bg-yellow-500 mr-1.5"></span> Pending Fulfillment
            </div>
        </a>

        <!-- Order Card 2 -->
        <a href="/shopsynch/orders/2" class="block bg-white p-5 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-bold text-lg text-gray-900">Gucci Bag</h3>
                    <p class="text-sm text-gray-500">Aisha Bello</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block">₦120,000</span>
                    <span class="text-xs text-gray-400">2 hrs ago</span>
                </div>
            </div>
            <div class="flex items-center text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded w-max">
                <span class="w-2 h-2 rounded-full bg-yellow-500 mr-1.5"></span> Pending Fulfillment
            </div>
        </a>

    </main>
</div>
@endsection
