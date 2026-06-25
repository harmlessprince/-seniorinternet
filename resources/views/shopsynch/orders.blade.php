@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="{ tab: 'new' }">
    <!-- Header -->
    <div class="px-5 py-4 bg-white flex items-center sticky top-0 z-10">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </button>
        <h1 class="text-lg font-bold text-gray-800">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 sticky top-[60px] z-10 px-5 flex space-x-6">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-3 border-b-2 text-sm transition-colors relative">
            New
            <span class="absolute top-1 -right-4 bg-blue-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">2</span>
        </button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-3 border-b-2 text-sm transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-blue-600 text-blue-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700'" class="py-3 border-b-2 text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="p-5 flex-1 overflow-y-auto">
        <!-- New Orders -->
        <div x-show="tab === 'new'" class="space-y-4">
            <div onclick="window.location.href='/shopsynch/order-details'" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 cursor-pointer hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold uppercase tracking-wider">Just In</span>
                        <h3 class="font-bold text-gray-800 mt-1">AirForce 1 - Size 42</h3>
                    </div>
                    <p class="font-bold text-gray-800 text-lg">₦25,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 w-4"></i> Ibrahim Musa
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-1">
                    <i class="fa-regular fa-clock mr-2 w-4"></i> 10 mins ago
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 cursor-pointer hover:bg-gray-50 transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h3 class="font-bold text-gray-800 mt-1">Nike Tech Fleece</h3>
                    </div>
                    <p class="font-bold text-gray-800 text-lg">₦45,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 w-4"></i> David Ojo
                </div>
                <div class="flex items-center text-sm text-gray-600 mt-1">
                    <i class="fa-regular fa-clock mr-2 w-4"></i> 3 hours ago
                </div>
            </div>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" class="space-y-4" style="display: none;">
             <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-800 font-bold uppercase tracking-wider">In Transit</span>
                        <h3 class="font-bold text-gray-800 mt-1">Gucci Bag - Red</h3>
                    </div>
                    <p class="font-bold text-gray-800 text-lg">₦45,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 w-4"></i> Sarah Johnson
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" class="space-y-4" style="display: none;">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-800 font-bold uppercase tracking-wider">Delivered</span>
                        <h3 class="font-bold text-gray-800 mt-1">Rolex Watch Copy</h3>
                    </div>
                    <p class="font-bold text-gray-800 text-lg">₦55,500</p>
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fa-regular fa-user mr-2 w-4"></i> Chinedu Eze
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
