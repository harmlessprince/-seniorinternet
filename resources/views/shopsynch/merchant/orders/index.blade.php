@extends('shopsynch.layouts.app')

@section('header')
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-gray-900 px-2 py-1">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Orders</h1>
    <div class="w-8"></div>
@endsection

@section('content')
<div class="h-full flex flex-col" x-data="{ activeTab: 'pending' }">

    <!-- Sticky Tabs -->
    <div class="bg-white border-b border-gray-200 sticky top-0 z-10 px-4 pt-2">
        <div class="flex space-x-1">
            <button
                @click="activeTab = 'pending'"
                class="flex-1 pb-3 text-sm font-semibold transition border-b-2"
                :class="activeTab === 'pending' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
            >
                New (2)
            </button>
            <button
                @click="activeTab = 'shipped'"
                class="flex-1 pb-3 text-sm font-semibold transition border-b-2"
                :class="activeTab === 'shipped' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
            >
                Shipped (1)
            </button>
            <button
                @click="activeTab = 'completed'"
                class="flex-1 pb-3 text-sm font-semibold transition border-b-2"
                :class="activeTab === 'completed' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
            >
                Done
            </button>
        </div>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow p-4 pb-24 space-y-4">

        <!-- Pending Tab -->
        <div x-show="activeTab === 'pending'">

            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-4 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-md font-semibold mb-1">New</span>
                        <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                    </div>
                    <span class="font-bold text-gray-900">₦47,500</span>
                </div>

                <div class="text-sm text-gray-600 border-t border-gray-100 pt-3 flex flex-col space-y-1">
                    <p><i class="far fa-user w-4 text-center mr-1"></i> Chinedu Okoro</p>
                    <p><i class="far fa-clock w-4 text-center mr-1"></i> Today, 10:23 AM</p>
                    <p class="text-blue-600 font-medium mt-1">View Details <i class="fas fa-chevron-right text-xs ml-1"></i></p>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-4 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-md font-semibold mb-1">New</span>
                        <h3 class="font-bold text-gray-900">Vintage Graphic Tee</h3>
                    </div>
                    <span class="font-bold text-gray-900">₦14,000</span>
                </div>

                <div class="text-sm text-gray-600 border-t border-gray-100 pt-3 flex flex-col space-y-1">
                    <p><i class="far fa-user w-4 text-center mr-1"></i> Sarah Bello</p>
                    <p><i class="far fa-clock w-4 text-center mr-1"></i> Yesterday, 4:45 PM</p>
                    <p class="text-blue-600 font-medium mt-1">View Details <i class="fas fa-chevron-right text-xs ml-1"></i></p>
                </div>
            </a>
        </div>

        <!-- Shipped Tab -->
        <div x-show="activeTab === 'shipped'" style="display: none;">
            <a href="#" class="block bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-4">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-md font-semibold mb-1">Shipped</span>
                        <h3 class="font-bold text-gray-900">Gucci Bag Replica</h3>
                    </div>
                    <span class="font-bold text-gray-900">₦25,000</span>
                </div>

                <div class="text-sm text-gray-600 border-t border-gray-100 pt-3 flex flex-col space-y-1">
                    <p><i class="far fa-user w-4 text-center mr-1"></i> Ibrahim Musa</p>
                    <p><i class="fas fa-truck w-4 text-center mr-1"></i> Gig Logistics (Ref: GIG-293)</p>
                </div>
            </a>
        </div>

        <!-- Completed Tab -->
        <div x-show="activeTab === 'completed'" style="display: none;">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-3">
                    <i class="fas fa-box-open text-2xl"></i>
                </div>
                <p class="text-gray-500 font-medium">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection
