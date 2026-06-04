@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<div class="pb-24"> <!-- Padding for FAB -->
    <!-- Header -->
    <div class="bg-blue-600 px-6 pt-10 pb-16 text-white rounded-b-3xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Hello, Vendor!</h1>
            <a href="{{ route('shopsynch.settings.delivery') }}" class="p-2 bg-blue-700 rounded-full hover:bg-blue-800 transition">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
        <p class="text-blue-100 text-sm mb-1">Today's Balance</p>
        <h2 class="text-4xl font-bold">₦125,000</h2>
    </div>

    <!-- Quick Actions Card (Overlapping header) -->
    <div class="px-6 -mt-8 relative z-10">
        <div class="bg-white rounded-xl shadow-md p-5 flex items-center justify-between border border-gray-100">
            <div>
                <h3 class="font-semibold text-gray-800 text-lg">Quick Link</h3>
                <p class="text-xs text-gray-500 mt-1">Get paid on WhatsApp instantly</p>
            </div>
            <a href="{{ route('shopsynch.links.create') }}" class="bg-blue-50 text-blue-600 p-3 rounded-full hover:bg-blue-100 transition shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 mt-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders.index') }}" class="text-blue-600 text-sm font-medium hover:underline">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-md mb-1">Paid</span>
                        <h4 class="font-semibold text-gray-900">AirForce 1 - Size 42</h4>
                    </div>
                    <span class="font-bold text-gray-900">₦45,000</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Chinedu Okafor</span>
                    <span>10 mins ago</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-md mb-1">Paid</span>
                        <h4 class="font-semibold text-gray-900">Samsung S21 Ultra</h4>
                    </div>
                    <span class="font-bold text-gray-900">₦280,000</span>
                </div>
                <div class="flex justify-between items-center text-sm text-gray-500">
                    <span>Amina Bello</span>
                    <span>2 hours ago</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Floating Action Button for Create Link -->
    <a href="{{ route('shopsynch.links.create') }}" class="absolute bottom-6 right-6 bg-blue-600 text-white p-4 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:scale-105 z-50 flex items-center justify-center">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>
@endsection
