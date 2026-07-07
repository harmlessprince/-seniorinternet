@extends('shopsynch.layouts.app')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">ShopSynch</h1>
    <div class="flex items-center space-x-3">
        <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
            <i class="fa-solid fa-gear"></i>
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Stats Card -->
    <div class="bg-gray-900 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white opacity-5 rounded-full blur-xl"></div>
        <p class="text-gray-400 text-sm font-medium mb-1">Available Balance</p>
        <h2 class="text-3xl font-bold mb-4">₦45,500</h2>
        <div class="flex space-x-3">
            <button class="bg-white text-gray-900 px-4 py-2 rounded-lg text-sm font-bold flex-1 shadow-sm">Withdraw</button>
        </div>
    </div>

    <!-- Recent Activity -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-primary text-sm font-semibold">View All</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 divide-y divide-gray-100">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-primary flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Chuka Obi • 2h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-800">+₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full uppercase tracking-wider">Pending</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-primary flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">Custom Wig (18")</p>
                        <p class="text-xs text-gray-500">Sarah B. • Yesterday</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-800">+₦85,000</p>
                    <span class="inline-block px-2 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full uppercase tracking-wider">Paid</span>
                </div>
            </a>

            <div class="p-4 text-center">
                <p class="text-sm text-gray-500">You have no older orders.</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.merchant.link.create') }}" class="absolute bottom-6 right-6 w-16 h-16 bg-primary text-white rounded-full shadow-lg flex items-center justify-center text-2xl hover:bg-primary-dark transition transform hover:scale-105 z-50">
        <i class="fa-solid fa-plus"></i>
    </a>

    <!-- CTA Label for FAB -->
    <div class="absolute bottom-10 right-24 bg-gray-900 text-white text-sm px-3 py-1.5 rounded-lg shadow-md font-medium pointer-events-none z-40 after:content-[''] after:absolute after:top-1/2 after:right-[-6px] after:-translate-y-1/2 after:border-t-[6px] after:border-t-transparent after:border-b-[6px] after:border-b-transparent after:border-l-[6px] after:border-l-gray-900">
        Create Payment Link
    </div>

</div>
@endsection
