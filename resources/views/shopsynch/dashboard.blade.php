@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Dashboard</h1>
    <a href="{{ route('shopsynch.settings') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-gear text-xl"></i>
    </a>
@endsection

@section('content')
<div class="p-4" x-data="{ totalIncoming: 154500 }">
    <!-- Summary Card -->
    <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-md mb-6">
        <p class="text-blue-100 text-sm mb-1">Incoming Payout (Next 24h)</p>
        <h2 class="text-3xl font-bold">₦<span x-text="totalIncoming.toLocaleString()"></span></h2>
    </div>

    <!-- Recent Orders -->
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders') }}" class="text-blue-600 text-sm font-medium hover:underline">View All</a>
    </div>

    <div class="space-y-4">
        <!-- Order Item 1 -->
        <a href="{{ route('shopsynch.order_details', 1) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Chidi O. • 10 mins ago</p>
                </div>
                <span class="font-bold text-green-600">₦45,000</span>
            </div>
            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Pending Fulfillment</span>
        </a>

        <!-- Order Item 2 -->
        <a href="{{ route('shopsynch.order_details', 2) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h4 class="font-bold text-gray-900">Gucci Handbag</h4>
                    <p class="text-sm text-gray-500">Aisha T. • 2 hours ago</p>
                </div>
                <span class="font-bold text-green-600">₦85,000</span>
            </div>
            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-medium">Pending Fulfillment</span>
        </a>
    </div>
</div>

<!-- Floating Action Button inside the relative container -->
<a href="{{ route('shopsynch.create_link') }}" class="absolute bottom-20 right-6 bg-blue-600 text-white rounded-full p-4 shadow-lg hover:bg-blue-700 transition duration-200 z-30 flex items-center justify-center">
    <i class="fa-solid fa-plus text-2xl"></i>
</a>
@endsection

@section('footer')
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-xs font-medium">Orders</span>
    </a>
@endsection
