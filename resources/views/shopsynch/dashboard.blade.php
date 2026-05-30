@extends('shopsynch.layout')

@section('content')
<!-- Navigation -->
<nav class="bg-white border-b border-gray-200 px-4 py-3 flex justify-between items-center shadow-sm">
    <div class="font-bold text-xl text-indigo-600">ShopSynch</div>
    <div class="flex gap-4">
        <a href="{{ route('shopsynch.orders') }}" class="text-gray-600 font-medium">Orders</a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="text-gray-600 font-medium">Settings</a>
    </div>
</nav>

<!-- Content -->
<div class="flex-grow p-4 pb-24 relative">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Orders</h2>

    <div class="space-y-3">
        <!-- Mock Order 1 -->
        <a href="{{ route('shopsynch.order-details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-500">Chinedu Okafor • 2 mins ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦45,000</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">New</span>
            </div>
        </a>

        <!-- Mock Order 2 -->
        <a href="{{ route('shopsynch.order-details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">Gucci Bag Replica</p>
                <p class="text-sm text-gray-500">Aisha Bello • 1 hr ago</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">₦22,500</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Shipped</span>
            </div>
        </a>
    </div>

    <!-- FAB -->
    <a href="{{ route('shopsynch.create-link') }}" class="absolute bottom-6 right-6 bg-indigo-600 text-white rounded-full p-4 shadow-lg hover:bg-indigo-700 transition flex items-center justify-center w-16 h-16 z-10">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
    </a>
</div>
@endsection
