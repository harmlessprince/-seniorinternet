@extends('shopsynch.layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('header_actions')
<a href="/shopsynch/settings/delivery" class="text-gray-500 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
</a>
@endsection

@section('content')
<div class="space-y-6 pb-20">
    <!-- Balance Card -->
    <div class="bg-gradient-to-r from-shopsynch-dark to-shopsynch rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <div class="absolute top-0 right-0 opacity-10">
            <svg class="w-32 h-32 -mr-8 -mt-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91 2.84.69 4.18 1.82 4.18 3.8 0 2.08-1.57 3.01-3.12 3.27z"/></svg>
        </div>
        <h3 class="text-white/80 font-medium text-sm mb-1 relative z-10">Total Received (Today)</h3>
        <div class="text-3xl font-bold mb-4 relative z-10">₦145,000</div>
        <div class="flex space-x-4 relative z-10 text-sm">
            <div>
                <span class="block text-white/70">Orders</span>
                <span class="font-semibold">12</span>
            </div>
            <div>
                <span class="block text-white/70">Pending</span>
                <span class="font-semibold">3</span>
            </div>
        </div>
    </div>

    <!-- Quick Action -->
    <div class="flex flex-col items-center">
        <a href="/shopsynch/create-link" class="w-full bg-white border-2 border-shopsynch text-shopsynch-dark hover:bg-shopsynch-light font-bold py-4 rounded-xl flex items-center justify-center space-x-3 shadow-soft transition-all duration-200">
            <div class="bg-shopsynch text-white p-1 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <span class="text-lg">Create Payment Link</span>
        </a>
        <p class="text-xs text-gray-400 mt-2 text-center">Takes less than 10 seconds to create and share on WhatsApp.</p>
    </div>

    <!-- Recent Activity -->
    <div>
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
            <a href="/shopsynch/orders" class="text-sm font-semibold text-shopsynch hover:text-shopsynch-dark">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <a href="/shopsynch/orders/1" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-shopsynch-light transition-colors flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Nike Air Force 1</p>
                        <p class="text-xs text-gray-500">Ibrahim Musa • 10m ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦45,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mt-1">Pending Delivery</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="/shopsynch/orders/2" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-shopsynch-light transition-colors flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">iPhone 13 Case</p>
                        <p class="text-xs text-gray-500">Sarah Johnson • 1h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦5,000</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded-full mt-1">Shipped</span>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Floating Action Button (FAB) -->
<a href="/shopsynch/create-link" class="absolute bottom-20 right-4 w-14 h-14 bg-shopsynch text-white rounded-full shadow-lg shadow-shopsynch/40 flex items-center justify-center hover:bg-shopsynch-dark transition-transform hover:scale-105 z-20">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
</a>
@endsection

@section('bottom_nav')
<a href="/shopsynch/dashboard" class="flex flex-col items-center text-shopsynch">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    <span class="text-[10px] font-medium mt-1">Home</span>
</a>
<a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Orders</span>
</a>
<a href="/shopsynch/settings/delivery" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Settings</span>
</a>
@endsection