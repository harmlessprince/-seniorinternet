@extends('shopsynch.layouts.main')

@section('title', 'Dashboard')

@section('header')
    <div class="flex items-center space-x-3">
        <div class="w-8 h-8 bg-indigo-600 text-white rounded-lg flex items-center justify-center font-bold text-sm shadow-sm">
            <i class="fa-solid fa-store"></i>
        </div>
        <h1 class="text-lg font-bold text-gray-800 tracking-tight">My Store</h1>
    </div>
    <div class="flex items-center space-x-4 text-gray-500">
        <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-gear text-lg"></i>
        </a>
        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
            <i class="fa-solid fa-user text-gray-400"></i>
        </div>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Balance Card -->
    <div class="bg-indigo-600 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <!-- Abstract pattern background -->
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10"></div>
        <div class="absolute bottom-0 right-12 -mb-8 w-16 h-16 rounded-full bg-white opacity-10"></div>

        <div class="relative z-10">
            <p class="text-indigo-100 text-sm font-medium mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold tracking-tight">₦ 45,500<span class="text-indigo-300 text-lg">.00</span></h2>

            <div class="mt-6 flex space-x-3">
                <button class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-4 py-2 rounded-xl text-sm font-semibold transition-colors flex-1 flex justify-center items-center space-x-2">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                    <span>Withdraw</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-arrow-trend-up text-green-500"></i>
            </div>
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider mb-1">Today's Sales</p>
            <p class="text-xl font-bold text-gray-900">₦ 12,000</p>
        </div>
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center mb-3">
                <i class="fa-solid fa-box text-blue-500"></i>
            </div>
            <p class="text-gray-500 text-xs font-medium uppercase tracking-wider mb-1">Pending Orders</p>
            <p class="text-xl font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Central Action (Alternative to FAB for better visibility) -->
    <a href="{{ route('shopsynch.merchant.link.create') }}" class="block bg-gray-900 hover:bg-black text-white p-5 rounded-2xl shadow-md transition-transform active:scale-95 flex items-center justify-between group border-2 border-transparent hover:border-gray-700">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-gray-800 rounded-xl flex items-center justify-center text-xl text-indigo-400 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-link"></i>
            </div>
            <div>
                <h3 class="font-bold text-lg">Create Payment Link</h3>
                <p class="text-gray-400 text-sm">Generate a link to share on WhatsApp</p>
            </div>
        </div>
        <i class="fa-solid fa-chevron-right text-gray-500"></i>
    </a>

    <!-- Recent Activity -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900">Recent Activity</h3>
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-indigo-600 text-sm font-medium hover:underline">View All</a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden divide-y divide-gray-50">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Nike Air Force 1</p>
                        <p class="text-xs text-gray-500">Ibrahim Musa • 2h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦ 35,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-yellow-100 text-yellow-800">
                        Pending
                    </span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="p-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                        <i class="fa-solid fa-bag-shopping"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Denim Jacket M</p>
                        <p class="text-xs text-gray-500">Sarah Johnson • 5h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦ 15,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800">
                        Paid
                    </span>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Floating Action Button (Redundant to central card, but requested. Keeping it subtle or prominent based on preference. Opting for absolute positioning inside the layout wrapper as specified) -->
<a href="{{ route('shopsynch.merchant.link.create') }}" class="absolute bottom-6 right-6 w-14 h-14 bg-indigo-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-indigo-700 transition-colors hover:scale-105 z-20 focus:ring-4 focus:ring-indigo-300">
    <i class="fa-solid fa-plus text-xl"></i>
</a>
@endsection
