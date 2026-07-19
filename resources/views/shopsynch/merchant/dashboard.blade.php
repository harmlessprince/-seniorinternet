@extends('shopsynch.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold">ShopSynch</h1>
        <div class="flex items-center gap-3">
            <a href="/shopsynch/settings" class="text-white hover:text-gray-200">
                <i class="fas fa-cog"></i>
            </a>
            <div class="w-8 h-8 bg-white text-blue-600 rounded-full flex items-center justify-center font-bold">
                M
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto bg-gray-50 p-4 pb-24">

        <!-- Payout Alert (Simulated) -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-6 flex items-start gap-3">
            <i class="fas fa-exclamation-circle text-yellow-500 mt-1"></i>
            <div class="flex-grow">
                <h3 class="text-sm font-semibold text-yellow-800">Action Required</h3>
                <p class="text-xs text-yellow-700 mt-1">Please set up your payout details to receive payments.</p>
                <a href="/shopsynch/onboarding" class="text-xs font-bold text-blue-600 mt-2 inline-block">Complete Setup &rarr;</a>
            </div>
        </div>

        <!-- Dashboard Stats -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">Total Sales</p>
                <h2 class="text-xl font-bold">₦145,000</h2>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500 mb-1">New Orders</p>
                <h2 class="text-xl font-bold">12</h2>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-6">
            <h3 class="text-lg font-bold mb-3">Quick Actions</h3>
            <div class="grid grid-cols-2 gap-3">
                <a href="/shopsynch/create-link" class="bg-blue-50 text-blue-700 p-3 rounded-lg flex flex-col items-center justify-center gap-2 border border-blue-100 hover:bg-blue-100 transition">
                    <i class="fas fa-link text-xl"></i>
                    <span class="text-sm font-medium">Create Link</span>
                </a>
                <a href="/shopsynch/orders" class="bg-purple-50 text-purple-700 p-3 rounded-lg flex flex-col items-center justify-center gap-2 border border-purple-100 hover:bg-purple-100 transition">
                    <i class="fas fa-box text-xl"></i>
                    <span class="text-sm font-medium">View Orders</span>
                </a>
            </div>
        </div>

        <!-- Recent Orders Summary -->
        <div>
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-lg font-bold">Recent Orders</h3>
                <a href="/shopsynch/orders" class="text-sm text-blue-600 font-medium">View All</a>
            </div>

            <div class="space-y-3">
                <!-- Order Card -->
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Nike Air Force 1</p>
                            <p class="text-xs text-gray-500">John Doe • 2 hours ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm">₦45,000</p>
                        <span class="text-[10px] font-bold text-white bg-blue-500 px-2 py-0.5 rounded-full">New</span>
                    </div>
                </div>

                <!-- Order Card -->
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Gucci Bag</p>
                            <p class="text-xs text-gray-500">Jane Smith • Yesterday</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm">₦85,000</p>
                        <span class="text-[10px] font-bold text-gray-600 bg-gray-200 px-2 py-0.5 rounded-full">Shipped</span>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Action Button (FAB) -->
    <a href="/shopsynch/create-link" class="absolute bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition z-10">
        <i class="fas fa-plus text-xl"></i>
    </a>
@endsection