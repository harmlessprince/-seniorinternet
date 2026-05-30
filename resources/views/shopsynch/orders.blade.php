@extends('shopsynch.layout')

@section('content')
<!-- Navigation -->
<div class="bg-white px-4 py-3 border-b border-gray-200 flex items-center justify-between">
    <div class="flex items-center">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="font-bold text-lg text-gray-800">Orders</h1>
    </div>
</div>

<div x-data="{ tab: 'new' }" class="flex-grow flex flex-col">
    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 flex overflow-x-auto whitespace-nowrap scrollbar-hide">
        <button @click="tab = 'new'" :class="{'border-indigo-600 text-indigo-600': tab === 'new', 'border-transparent text-gray-500': tab !== 'new'}" class="px-6 py-3 border-b-2 font-medium text-sm flex-1 text-center transition">
            New (2)
        </button>
        <button @click="tab = 'shipped'" :class="{'border-indigo-600 text-indigo-600': tab === 'shipped', 'border-transparent text-gray-500': tab !== 'shipped'}" class="px-6 py-3 border-b-2 font-medium text-sm flex-1 text-center transition">
            Shipped (1)
        </button>
        <button @click="tab = 'completed'" :class="{'border-indigo-600 text-indigo-600': tab === 'completed', 'border-transparent text-gray-500': tab !== 'completed'}" class="px-6 py-3 border-b-2 font-medium text-sm flex-1 text-center transition">
            Completed (0)
        </button>
    </div>

    <!-- Tab Contents -->
    <div class="p-4 space-y-3 flex-grow bg-gray-50">

        <!-- New Orders Tab -->
        <div x-show="tab === 'new'">
            <a href="{{ route('shopsynch.order-details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-3">
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Chinedu Okafor • 2 mins ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦45,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">New</span>
                </div>
            </a>

            <a href="{{ route('shopsynch.order-details', ['id' => 3]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-3">
                <div>
                    <p class="font-bold text-gray-900">MacBook Charger</p>
                    <p class="text-sm text-gray-500">Ibrahim Musa • 5 hrs ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦15,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">New</span>
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" x-cloak>
            <a href="{{ route('shopsynch.order-details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-3">
                <div>
                    <p class="font-bold text-gray-900">Gucci Bag Replica</p>
                    <p class="text-sm text-gray-500">Aisha Bello • 1 day ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦22,500</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Shipped</span>
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" x-cloak class="flex flex-col items-center justify-center h-48 text-gray-400">
            <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
            <p>No completed orders yet.</p>
        </div>

    </div>
</div>
@endsection
