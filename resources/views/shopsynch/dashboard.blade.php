@extends('shopsynch.layout')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24 relative">
    <!-- Header -->
    <div class="bg-blue-600 p-6 rounded-b-3xl text-white shadow-lg">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">ShopSynch</h1>
            <a href="{{ route('shopsynch.delivery-settings') }}" class="p-2 bg-blue-700 rounded-full hover:bg-blue-800 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
        <p class="text-sm opacity-80">Total Balance</p>
        <h2 class="text-3xl font-bold mt-1">₦ 124,500.00</h2>
    </div>

    <!-- Recent Orders -->
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">AirForce 1 - Size 42</h4>
                        <p class="text-xs text-gray-500">Ngozi A. • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 35,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full mt-1">Pending</span>
                </div>
            </a>

            <a href="{{ route('shopsynch.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:shadow-md transition">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800">Ankara Fabric (6 Yards)</h4>
                        <p class="text-xs text-gray-500">Tunde B. • 1 hour ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 15,500</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full mt-1">Paid</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.quick-link') }}" class="absolute bottom-8 right-6 left-6 bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center hover:bg-blue-700 transition z-10">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Create Payment Link
    </a>
</div>
@endsection