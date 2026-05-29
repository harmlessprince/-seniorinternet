@extends('shopsynch.layouts.app')

@section('title', '| Dashboard')

@section('content')
<!-- Header -->
<div class="bg-white px-6 pt-10 pb-6 rounded-b-3xl shadow-sm z-10 relative">
    <div class="flex justify-between items-center mb-6">
        <div>
            <p class="text-sm text-gray-500">Welcome back,</p>
            <h1 class="text-2xl font-bold text-gray-900">Emeka's Kicks</h1>
        </div>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="p-2 bg-gray-100 rounded-full hover:bg-gray-200">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>

    <!-- Balance Card -->
    <div class="bg-black text-white rounded-2xl p-6 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 rounded-full bg-white opacity-10"></div>
        <p class="text-gray-300 text-sm mb-1">Incoming Balance</p>
        <h2 class="text-4xl font-bold tracking-tight mb-4">₦145,500</h2>
        <div class="flex items-center text-sm">
            <span class="bg-green-500/20 text-green-400 px-2 py-1 rounded flex items-center">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                +12% this week
            </span>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="flex-1 px-6 pt-6 pb-24 overflow-y-auto hide-scrollbar">
    <div class="flex justify-between items-end mb-4">
        <h3 class="text-lg font-bold text-gray-900">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders') }}" class="text-sm text-green-600 font-medium hover:underline">View All</a>
    </div>

    <!-- Order List -->
    <div class="space-y-4">
        <!-- Order Item 1 -->
        <a href="{{ route('shopsynch.order.details', ['id' => '1']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 active:scale-[0.98] transition">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600 font-bold text-lg mr-4">
                    AF
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    <p class="text-sm text-gray-500">Ngozi Adeleke • 2h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦45,000</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                    Pending
                </span>
            </div>
        </a>

        <!-- Order Item 2 -->
        <a href="{{ route('shopsynch.order.details', ['id' => '2']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center hover:bg-gray-50 active:scale-[0.98] transition">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 font-bold text-lg mr-4">
                    AW
                </div>
                <div>
                    <h4 class="font-bold text-gray-900">Apple Watch S8</h4>
                    <p class="text-sm text-gray-500">Chinedu Okafor • 5h ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦120,000</p>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                    Shipped
                </span>
            </div>
        </a>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-8 left-0 right-0 flex justify-center px-6 z-20 pointer-events-none">
    <a href="{{ route('shopsynch.link.create') }}" class="pointer-events-auto bg-green-500 text-white font-bold text-lg py-4 px-8 rounded-full shadow-[0_8px_30px_rgb(34,197,94,0.4)] hover:bg-green-600 transition active:scale-95 flex items-center">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Create Payment Link
    </a>
</div>
@endsection
