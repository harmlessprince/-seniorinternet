@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50" x-data="{
    tab: 'new', // new, shipped, completed
}">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center justify-between border-b border-gray-100 z-10">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Orders</h1>
        </div>
        <a href="{{ route('shopsynch.merchant.delivery-settings') }}" class="text-gray-500 p-2 bg-gray-50 rounded-lg hover:bg-gray-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>

    <!-- Tabs -->
    <div class="bg-white flex border-b border-gray-200">
        <button @click="tab = 'new'" :class="{'border-green-500 text-green-600': tab === 'new', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'new'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition-colors">
            New (2)
        </button>
        <button @click="tab = 'shipped'" :class="{'border-green-500 text-green-600': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition-colors">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="{'border-green-500 text-green-600': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="flex-1 py-4 text-center border-b-2 font-medium text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Content -->
    <div class="p-6 flex-1 overflow-y-auto">
        <!-- New Orders -->
        <div x-show="tab === 'new'" class="space-y-4">
            <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Chinedu Okeke</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Paid 10 mins ago
                </div>
                <div class="bg-yellow-50 text-yellow-800 px-3 py-2 rounded-lg text-sm font-medium inline-flex items-center w-full justify-center">
                    Action Required: Ship Item
                </div>
            </a>

            <div class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Wireless Earbuds</p>
                        <p class="text-sm text-gray-500">Aisha Bello</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦15,000</p>
                </div>
                <div class="flex items-center text-sm text-gray-500 mb-4">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Paid 1 hour ago
                </div>
                <div class="bg-yellow-50 text-yellow-800 px-3 py-2 rounded-lg text-sm font-medium inline-flex items-center w-full justify-center">
                    Action Required: Ship Item
                </div>
            </div>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" x-cloak class="space-y-4">
            <div class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 opacity-75">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Gucci Bag</p>
                        <p class="text-sm text-gray-500">Funmi Alabi</p>
                    </div>
                    <p class="font-bold text-gray-900 text-lg">₦45,000</p>
                </div>
                <div class="flex items-center text-sm text-blue-600 mb-4 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                    In Transit
                </div>
            </div>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" x-cloak class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
            <p class="text-gray-500">No completed orders yet.</p>
        </div>
    </div>
</div>
@endsection
