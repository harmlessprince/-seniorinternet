@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<header class="bg-white px-4 py-4 shadow-sm flex items-center z-10 relative">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-black mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div class="font-bold text-lg text-gray-800">Orders</div>
</header>

<main class="flex-1 flex flex-col overflow-hidden" x-data="{ tab: 'new' }">
    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 px-2 flex">
        <button @click="tab = 'new'"
                :class="{'border-black text-black font-semibold': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}"
                class="flex-1 py-4 border-b-2 text-center text-sm transition-colors">
            New (2)
        </button>
        <button @click="tab = 'shipped'"
                :class="{'border-black text-black font-semibold': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}"
                class="flex-1 py-4 border-b-2 text-center text-sm transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'"
                :class="{'border-black text-black font-semibold': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}"
                class="flex-1 py-4 border-b-2 text-center text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="flex-1 p-4 overflow-y-auto bg-gray-50">

        <!-- New Orders Tab -->
        <div x-show="tab === 'new'" class="space-y-3">
            <a href="{{ route('shopsynch.merchant.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">AirForce 1 - Size 42</h4>
                        <div class="text-sm text-gray-600 mt-1">Boluwatife Adeyemi</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">₦25,000</div>
                        <div class="text-xs text-gray-500 mt-1">2 mins ago</div>
                    </div>
                </div>
                <div class="flex items-center text-xs text-yellow-600 bg-yellow-50 inline-flex px-2 py-1 rounded mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Awaiting Fulfillment
                </div>
            </a>

            <a href="{{ route('shopsynch.merchant.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">Nike Joggers (Grey)</h4>
                        <div class="text-sm text-gray-600 mt-1">Femi Otedola</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">₦12,500</div>
                        <div class="text-xs text-gray-500 mt-1">1 hour ago</div>
                    </div>
                </div>
                <div class="flex items-center text-xs text-yellow-600 bg-yellow-50 inline-flex px-2 py-1 rounded mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Awaiting Fulfillment
                </div>
            </a>
        </div>

        <!-- Shipped Orders Tab -->
        <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
            <a href="{{ route('shopsynch.merchant.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h4 class="font-bold text-gray-900">Samsung Galaxy S21 Case</h4>
                        <div class="text-sm text-gray-600 mt-1">Chinedu Okeke</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-gray-900">₦5,000</div>
                        <div class="text-xs text-gray-500 mt-1">Yesterday</div>
                    </div>
                </div>
                <div class="flex items-center text-xs text-blue-600 bg-blue-50 inline-flex px-2 py-1 rounded mt-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    On the way
                </div>
            </a>
        </div>

        <!-- Completed Orders Tab -->
        <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
            <div class="text-center text-gray-500 mt-12">
                <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <p>No completed orders yet.</p>
            </div>
        </div>

    </div>
</main>
@endsection