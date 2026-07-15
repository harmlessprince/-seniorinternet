@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-20 relative" x-data="{ tab: 'new' }">

    <!-- Top Bar -->
    <div class="bg-white p-4 shadow-sm z-10 sticky top-0">
        <h1 class="text-xl font-bold text-gray-900 mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2">
            <button @click="tab = 'new'" :class="{'bg-green-100 text-green-700': tab === 'new', 'bg-gray-100 text-gray-600': tab !== 'new'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                New
            </button>
            <button @click="tab = 'shipped'" :class="{'bg-green-100 text-green-700': tab === 'shipped', 'bg-gray-100 text-gray-600': tab !== 'shipped'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="{'bg-green-100 text-green-700': tab === 'completed', 'bg-gray-100 text-gray-600': tab !== 'completed'}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Order Lists -->
    <div class="p-4 flex-grow overflow-y-auto">

        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-green-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-medium">Pending Fulfillment</span>
                    </div>
                    <p class="text-xs text-gray-500">2 hrs ago</p>
                </div>
                <div class="mb-3">
                    <p class="text-lg font-bold text-gray-900">₦45,000</p>
                    <p class="text-sm text-gray-600">AirForce 1 - Size 42 (x1)</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 border-t border-gray-50 pt-2 mt-2">
                    <i class="fa-regular fa-user mr-2"></i> Oluwaseun Babatunde
                </div>
            </a>

            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-green-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-medium">Pending Fulfillment</span>
                    </div>
                    <p class="text-xs text-gray-500">5 hrs ago</p>
                </div>
                <div class="mb-3">
                    <p class="text-lg font-bold text-gray-900">₦15,000</p>
                    <p class="text-sm text-gray-600">Cargo Pants (x2)</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 border-t border-gray-50 pt-2 mt-2">
                    <i class="fa-regular fa-user mr-2"></i> Emmanuel Nwachukwu
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.merchant.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-green-300 transition-colors">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <span class="text-[10px] bg-blue-100 text-blue-800 px-2 py-1 rounded font-medium">Shipped</span>
                    </div>
                    <p class="text-xs text-gray-500">Yesterday</p>
                </div>
                <div class="mb-3">
                    <p class="text-lg font-bold text-gray-900">₦12,500</p>
                    <p class="text-sm text-gray-600">Vintage Shirt (x1)</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 border-t border-gray-50 pt-2 mt-2">
                    <i class="fa-regular fa-user mr-2"></i> Chioma Adeyemi
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-4 mx-auto">
                    <i class="fa-solid fa-box-open text-2xl"></i>
                </div>
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('shopsynch.merchant.dashboard.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders.index') }}" class="flex flex-col items-center text-green-600">
            <i class="fa-solid fa-clipboard-list mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-gear mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

</div>
@endsection