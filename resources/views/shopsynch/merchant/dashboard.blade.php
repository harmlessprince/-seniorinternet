@extends('shopsynch.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex-grow overflow-y-auto bg-gray-50 pb-24">
    <!-- Header -->
    <div class="bg-blue-600 text-white p-6 rounded-b-2xl shadow-md">
        <h1 class="text-2xl font-bold">Hello, John's Kicks</h1>
        <p class="text-blue-100 text-sm mt-1">Today's Revenue: ₦45,000</p>
    </div>

    <!-- Content -->
    <div class="p-6">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-sm text-blue-600 font-medium">See all</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:bg-gray-50" onclick="window.location.href='{{ route('shopsynch.merchant.orders.show', ['id' => 1]) }}'">
                <div>
                    <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500 mt-1">Just now • Chinedu Okafor</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                    <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded mt-1">Pending</span>
                </div>
            </div>

            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:bg-gray-50" onclick="window.location.href='{{ route('shopsynch.merchant.orders.show', ['id' => 2]) }}'">
                <div>
                    <p class="font-bold text-gray-800">Nike Socks (Pack of 3)</p>
                    <p class="text-xs text-gray-500 mt-1">2 hours ago • Sarah A.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦5,000</p>
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mt-1">Paid</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-6 right-6 z-50">
    <button onclick="window.location.href='{{ route('shopsynch.merchant.link-create') }}'" class="w-14 h-14 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white hover:bg-blue-700 transition transform hover:scale-105">
        <i class="fa-solid fa-plus text-2xl"></i>
    </button>
</div>
@endsection
