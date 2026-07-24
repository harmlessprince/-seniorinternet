@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col h-screen" x-data="{ activeTab: 'pending' }">
    <!-- Top Nav -->
    <div class="px-6 py-4 flex flex-col border-b border-gray-100 bg-white sticky top-0 z-10 shadow-sm">
        <div class="flex items-center mb-4">
            <button onclick="window.history.back()" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition-colors">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h1 class="ml-4 text-lg font-bold text-gray-900">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-2">
            <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold transition-colors">
                Pending
            </button>
            <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold transition-colors">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-black text-white' : 'bg-gray-100 text-gray-600'" class="px-4 py-2 rounded-full text-sm font-semibold transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Orders List -->
    <div class="px-6 py-6 overflow-y-auto flex-grow pb-24 space-y-4">

        <!-- Pending Tab -->
        <div x-show="activeTab === 'pending'" class="space-y-4">
            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <div class="text-xs font-semibold text-orange-500 bg-orange-50 px-2 py-1 rounded-md inline-block mb-1">Needs Shipping</div>
                        <div class="font-bold text-gray-900">Order #1024</div>
                    </div>
                    <div class="font-bold text-gray-900">₦45,000</div>
                </div>
                <div class="text-sm text-gray-600 mb-2"><i class="far fa-user mr-2 text-gray-400"></i>Oluwaseun O.</div>
                <div class="text-sm text-gray-600"><i class="fas fa-box mr-2 text-gray-400"></i>1x AirForce 1 - Size 42</div>
            </a>

            <a href="{{ route('shopsynch.merchant.order_details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <div class="text-xs font-semibold text-orange-500 bg-orange-50 px-2 py-1 rounded-md inline-block mb-1">Needs Shipping</div>
                        <div class="font-bold text-gray-900">Order #1025</div>
                    </div>
                    <div class="font-bold text-gray-900">₦12,500</div>
                </div>
                <div class="text-sm text-gray-600 mb-2"><i class="far fa-user mr-2 text-gray-400"></i>Chisom A.</div>
                <div class="text-sm text-gray-600"><i class="fas fa-box mr-2 text-gray-400"></i>1x Ankara 2 Yards</div>
            </a>
        </div>

        <!-- Shipped Tab -->
        <div x-show="activeTab === 'shipped'" x-cloak class="space-y-4">
            <div class="text-center py-10">
                <p class="text-gray-500 text-sm">No shipped orders yet.</p>
            </div>
        </div>

        <!-- Completed Tab -->
        <div x-show="activeTab === 'completed'" x-cloak class="space-y-4">
             <div class="text-center py-10">
                <p class="text-gray-500 text-sm">No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection