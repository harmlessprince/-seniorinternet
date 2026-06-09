@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-24 relative h-full">
    <!-- Header -->
    <div class="bg-gray-900 text-white px-6 pt-10 pb-16 rounded-b-3xl shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-gray-300 text-sm">Total Balance</p>
                <h1 class="text-4xl font-bold font-mono tracking-tight">₦425,500<span class="text-xl text-gray-400">.00</span></h1>
            </div>
            <button @click="window.location.href='{{ route('shopsynch.onboarding') }}'" class="bg-gray-800 p-2 rounded-full border border-gray-700">
                <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </button>
        </div>
        <div class="flex gap-4">
            <button @click="window.location.href='{{ route('shopsynch.orders') }}'" class="flex-1 bg-white text-gray-900 py-3 rounded-xl font-bold shadow-md text-sm text-center">Orders</button>
            <button @click="window.location.href='{{ route('shopsynch.delivery') }}'" class="flex-1 bg-gray-800 text-white py-3 rounded-xl font-bold border border-gray-700 text-sm text-center">Delivery Zones</button>
        </div>
    </div>

    <!-- Recent Orders Section -->
    <div class="px-6 -mt-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold text-gray-800">Recent Money In</h2>
                <a href="{{ route('shopsynch.orders') }}" class="text-sm text-green-600 font-semibold">View All</a>
            </div>

            <!-- List -->
            <div class="space-y-4">
                <!-- Item 1 -->
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">
                            AJ
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Adeola Johnson • 2 mins ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">+₦35,000</p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                            CO
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">Nike Dunk Low</p>
                            <p class="text-xs text-gray-500">Chidi Okeke • 1 hour ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">+₦42,000</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
         <div class="grid grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-1">Today's Links</p>
                <p class="text-2xl font-bold text-gray-900">12</p>
            </div>
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-gray-500 text-xs font-semibold uppercase tracking-wider mb-1">Pending Delivery</p>
                <p class="text-2xl font-bold text-orange-500">4</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-8 left-0 right-0 px-6 z-50">
        <button
            @click="window.location.href='{{ route('shopsynch.create-link') }}'"
            class="w-full bg-gray-900 text-white rounded-2xl py-4 flex items-center justify-center gap-2 shadow-2xl hover:-translate-y-1 transform transition-all duration-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            <span class="font-bold text-lg">Create Payment Link</span>
        </button>
    </div>
</div>
@endsection
