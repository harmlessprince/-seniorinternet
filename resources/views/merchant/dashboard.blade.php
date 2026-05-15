@extends('layouts.shopsynch')

@section('title', '| Dashboard')

@section('content')
<div class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex justify-between items-center sticky top-0 z-10">
        <h1 class="text-xl font-bold text-gray-900">ShopSynch</h1>
        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-sm font-bold text-gray-600">
            JD
        </div>
    </div>

    <div class="px-6 py-6">
        <!-- Balance Card -->
        <div class="bg-black text-white rounded-2xl p-6 shadow-lg mb-8">
            <p class="text-gray-300 text-sm mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold">₦450,000.00</h2>
            <div class="mt-4 flex justify-between items-center text-sm">
                <span class="text-gray-400">Next payout: Today</span>
                <button class="bg-white text-black px-4 py-2 rounded-lg font-medium text-xs">Withdraw</button>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mb-8">
            <a href="/merchant/quick-link" class="block w-full bg-blue-600 text-white text-center font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Create Payment Link
            </a>
        </div>

        <!-- Recent Orders -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
                <a href="/merchant/orders" class="text-blue-600 text-sm font-medium">View All</a>
            </div>

            <div class="space-y-3">
                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-xl">👟</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Sarah O. • 2 mins ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">+₦45,000</p>
                        <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full font-medium">Pending</span>
                    </div>
                </div>

                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                            <span class="text-xl">📱</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">iPhone 13 Case</p>
                            <p class="text-xs text-gray-500">Michael B. • 1 hr ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">+₦12,500</p>
                        <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-1 rounded-full font-medium">Shipped</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Nav -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-20">
        <a href="/merchant/dashboard" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="/merchant/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="/merchant/settings" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>
</div>
@endsection