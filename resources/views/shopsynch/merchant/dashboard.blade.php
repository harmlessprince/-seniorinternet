@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-32">
    <!-- Header -->
    <div class="px-6 py-8 bg-gray-900 text-white rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold">ShopSynch</h1>
            <a href="{{ route('shopsynch.merchant.delivery_settings') }}" class="text-gray-300 hover:text-white">
                <i class="fas fa-cog text-xl"></i>
            </a>
        </div>
        <div class="mb-2 text-gray-300 text-sm">Total Revenue (This Week)</div>
        <div class="text-3xl font-extrabold tracking-tight">₦420,500</div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 py-6 flex-grow">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-bold text-gray-900">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-sm font-medium text-blue-600">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3 font-bold">
                        OO
                    </div>
                    <div>
                        <div class="font-bold text-gray-800">Oluwaseun O.</div>
                        <div class="text-xs text-gray-500">AirForce 1 - Size 42</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-900">₦45,000</div>
                    <div class="text-xs text-green-600 font-medium">Paid • 2h ago</div>
                </div>
            </div>

            <!-- Order Card -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 font-bold">
                        CA
                    </div>
                    <div>
                        <div class="font-bold text-gray-800">Chisom A.</div>
                        <div class="text-xs text-gray-500">Ankara 2 Yards</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-900">₦12,500</div>
                    <div class="text-xs text-green-600 font-medium">Paid • 5h ago</div>
                </div>
            </div>

            <!-- Empty State (Hidden, but good to have) -->
            <!-- <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i class="fas fa-box-open text-2xl"></i>
                </div>
                <p class="text-gray-500 text-sm">No orders yet. Create a link to get started!</p>
            </div> -->
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.merchant.create_link') }}" class="absolute bottom-8 right-6 bg-black text-white w-16 h-16 rounded-full flex items-center justify-center shadow-lg shadow-gray-500/50 hover:bg-gray-800 hover:scale-105 transition-transform z-10">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>
@endsection