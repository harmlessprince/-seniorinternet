@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
    <div class="font-bold text-xl text-gray-900">ShopSynch</div>
    <div class="flex items-center space-x-3">
        <a href="{{ route('settings.delivery') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-sm">
            CA
        </div>
    </div>
</header>

<div class="flex-1 overflow-y-auto pb-24">
    <div class="p-6">
        <!-- Balance Card -->
        <div class="bg-gray-900 rounded-2xl p-6 text-white mb-8 shadow-md">
            <p class="text-gray-400 text-sm mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold mb-4">₦145,500<span class="text-xl text-gray-400">.00</span></h2>
            <div class="flex space-x-3">
                <button class="bg-white text-gray-900 px-4 py-2 rounded-lg text-sm font-medium flex-1">Withdraw</button>
            </div>
        </div>

        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-lg text-gray-800">Recent Orders</h3>
            <a href="{{ route('orders.index') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <!-- Recent Orders List -->
        <div class="space-y-3">
            <a href="{{ route('orders.show') }}" class="bg-white border border-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center block hover:bg-gray-50 transition-colors">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-lg bg-green-100 flex items-center justify-center text-green-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Toluwani O. • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">+₦35,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                </div>
            </a>

            <div class="bg-white border border-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-600 mr-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">G-Shock Watch</p>
                        <p class="text-xs text-gray-500">Ibrahim S. • Yesterday</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦22,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Shipped</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button Area -->
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-white via-white to-transparent">
    <a href="{{ route('link.create') }}" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Create Payment Link
    </a>
</div>
@endsection
