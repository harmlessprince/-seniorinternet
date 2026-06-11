@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 shadow-sm flex justify-between items-center z-10 relative">
    <div class="font-bold text-xl text-gray-800">ShopSynch</div>
    <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="text-gray-500 hover:text-gray-800">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
    </a>
</header>

<main class="flex-1 p-6 pb-24 overflow-y-auto">
    <!-- Balance Card -->
    <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-6 text-white shadow-lg mb-8">
        <div class="text-gray-400 text-sm mb-1">Available Balance</div>
        <div class="text-4xl font-bold mb-4 tracking-tight">₦45,000</div>
        <div class="flex justify-between items-end">
            <div>
                <div class="text-xs text-gray-400">Total Revenue</div>
                <div class="text-sm font-semibold">₦120,500</div>
            </div>
            <button class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium transition-colors backdrop-blur-sm">Withdraw</button>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-900">Quick Actions</h2>
        </div>
        <a href="{{ route('shopsynch.merchant.link.create') }}" class="block bg-white border border-gray-100 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow flex items-center justify-between group">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center mr-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Create Payment Link</h3>
                    <p class="text-sm text-gray-500">Sell instantly on WhatsApp</p>
                </div>
            </div>
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </a>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-green-600 text-sm font-medium hover:underline">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-md mb-1">New</span>
                        <h4 class="font-semibold text-gray-900">AirForce 1 - Size 42</h4>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">₦25,000</div>
                        <div class="text-xs text-gray-500">2 mins ago</div>
                    </div>
                </div>
                <div class="text-sm text-gray-600 flex items-center">
                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Boluwatife Adeyemi
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-md mb-1">Shipped</span>
                        <h4 class="font-semibold text-gray-900">Samsung Galaxy S21 Case</h4>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">₦5,000</div>
                        <div class="text-xs text-gray-500">Yesterday</div>
                    </div>
                </div>
                <div class="text-sm text-gray-600 flex items-center">
                    <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Chinedu Okeke
                </div>
            </a>
        </div>
    </div>
</main>

<!-- Floating Action Button (FAB) inside container constraints -->
<div class="absolute bottom-6 right-6">
    <a href="{{ route('shopsynch.merchant.link.create') }}" class="w-14 h-14 bg-black text-white rounded-full flex items-center justify-center shadow-xl hover:bg-gray-800 hover:scale-105 transition-all focus:outline-none focus:ring-4 focus:ring-gray-300">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </a>
</div>
@endsection