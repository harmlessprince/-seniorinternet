@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50 pb-20 relative">
    <!-- Header -->
    <div class="bg-white px-6 py-6 shadow-sm z-10 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-gray-900">John's Store</h1>
            <p class="text-sm text-green-600 font-medium mt-1">Available Balance: ₦45,000</p>
        </div>
        <div class="w-10 h-10 bg-green-100 text-green-700 rounded-full flex items-center justify-center font-bold text-lg">
            JS
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="px-6 py-4 grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Sales</p>
            <p class="text-lg font-bold text-gray-900">₦120,500</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Pending Orders</p>
            <p class="text-lg font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 flex-1 mt-2">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-900">Recent Transactions</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-sm text-green-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Mock Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Today, 10:42 AM</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">+₦25,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending
                    </span>
                </div>
            </div>

            <!-- Mock Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Gucci Bag</p>
                        <p class="text-xs text-gray-500">Yesterday, 4:15 PM</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">+₦45,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                        Paid
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.merchant.create-link') }}" class="absolute bottom-6 right-6 left-6 bg-green-600 text-white shadow-xl rounded-2xl p-4 flex items-center justify-center space-x-2 hover:bg-green-700 transition-colors z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span class="text-lg font-bold">Create Payment Link</span>
    </a>
</div>
@endsection
