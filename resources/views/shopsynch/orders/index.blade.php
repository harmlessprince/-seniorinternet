@extends('shopsynch.layout')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 hover:text-gray-800">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="flex-1 text-center font-bold text-lg text-gray-800">
        Orders
    </div>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="flex flex-col h-full bg-gray-50" x-data="{ currentTab: 'new' }">

    <!-- Tabs Header -->
    <div class="flex border-b border-gray-200 bg-white sticky top-0 z-10">
        <button @click="currentTab = 'new'" :class="currentTab === 'new' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            New <span class="bg-blue-100 text-blue-600 text-xs px-2 py-0.5 rounded-full ml-1">2</span>
        </button>
        <button @click="currentTab = 'shipped'" :class="currentTab === 'shipped' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            Shipped
        </button>
        <button @click="currentTab = 'completed'" :class="currentTab === 'completed' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition">
            Completed
        </button>
    </div>

    <!-- Tab Content -->
    <div class="p-4 space-y-4 flex-grow">

        <!-- NEW TAB -->
        <div x-show="currentTab === 'new'" class="space-y-4">

            <a href="{{ route('shopsynch.orders.show', ['id' => '123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition relative">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-800">AirForce 1 - Size 42</h3>
                    <span class="font-bold text-gray-800">₦ 25,000</span>
                </div>
                <p class="text-sm text-gray-600 flex items-center mb-1">
                    <i class="fas fa-user w-5 text-center text-gray-400"></i> Jane Doe
                </p>
                <p class="text-sm text-gray-600 flex items-center mb-3">
                    <i class="fas fa-clock w-5 text-center text-gray-400"></i> Today, 2:30 PM
                </p>
                <div class="flex justify-between items-center border-t border-gray-50 pt-3">
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-md font-medium">Pending Fulfillment</span>
                    <span class="text-sm text-blue-600 font-medium">View Details <i class="fas fa-chevron-right text-xs ml-1"></i></span>
                </div>
            </a>

            <a href="{{ route('shopsynch.orders.show', ['id' => '124']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-800">Gucci Bag Replica</h3>
                    <span class="font-bold text-gray-800">₦ 15,000</span>
                </div>
                <p class="text-sm text-gray-600 flex items-center mb-1">
                    <i class="fas fa-user w-5 text-center text-gray-400"></i> Michael Okoro
                </p>
                <p class="text-sm text-gray-600 flex items-center mb-3">
                    <i class="fas fa-clock w-5 text-center text-gray-400"></i> Today, 9:15 AM
                </p>
                <div class="flex justify-between items-center border-t border-gray-50 pt-3">
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-md font-medium">Pending Fulfillment</span>
                    <span class="text-sm text-blue-600 font-medium">View Details <i class="fas fa-chevron-right text-xs ml-1"></i></span>
                </div>
            </a>

        </div>

        <!-- SHIPPED TAB -->
        <div x-show="currentTab === 'shipped'" class="space-y-4" style="display: none;">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 relative opacity-80">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-bold text-gray-800">Samsung S23 Case</h3>
                    <span class="font-bold text-gray-800">₦ 8,500</span>
                </div>
                <p class="text-sm text-gray-600 flex items-center mb-1">
                    <i class="fas fa-user w-5 text-center text-gray-400"></i> John Smith
                </p>
                <p class="text-sm text-gray-600 flex items-center mb-3">
                    <i class="fas fa-clock w-5 text-center text-gray-400"></i> Yesterday, 1:45 PM
                </p>
                <div class="flex justify-between items-center border-t border-gray-50 pt-3">
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-md font-medium">Out for Delivery</span>
                </div>
            </div>
        </div>

        <!-- COMPLETED TAB -->
        <div x-show="currentTab === 'completed'" class="space-y-4" style="display: none;">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400 text-2xl">
                    <i class="fas fa-check-double"></i>
                </div>
                <p class="text-gray-500 text-sm">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection

@section('footer')
    <!-- Bottom Tab Navigation -->
    <div class="flex justify-around items-center py-3 px-2 text-xs font-medium text-gray-500">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </a>
    </div>
@endsection