@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="{ tab: 'pending' }">
    <div class="bg-white p-6 shadow-sm flex items-center mb-2">
        <a href="/shopsynch/dashboard" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex bg-white px-6 border-b border-gray-200">
        <button @click="tab = 'pending'" :class="{ 'border-b-2 border-blue-600 text-blue-600': tab === 'pending', 'text-gray-500': tab !== 'pending' }" class="pb-3 px-2 font-medium flex-1">New</button>
        <button @click="tab = 'shipped'" :class="{ 'border-b-2 border-blue-600 text-blue-600': tab === 'shipped', 'text-gray-500': tab !== 'shipped' }" class="pb-3 px-2 font-medium flex-1">Shipped</button>
        <button @click="tab = 'completed'" :class="{ 'border-b-2 border-blue-600 text-blue-600': tab === 'completed', 'text-gray-500': tab !== 'completed' }" class="pb-3 px-2 font-medium flex-1">Completed</button>
    </div>

    <div class="p-4 space-y-3">
        <!-- Pending -->
        <div x-show="tab === 'pending'">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 cursor-pointer" onclick="window.location.href='/shopsynch/orders/1'">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Chinedu Okafor</p>
                    </div>
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">Pending Fulfillment</span>
                </div>
                <div class="flex justify-between items-end mt-2">
                    <p class="text-xs text-gray-400">Paid: 2 mins ago</p>
                    <p class="font-bold text-blue-600">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Shipped -->
        <div x-show="tab === 'shipped'" style="display: none;">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 cursor-pointer" onclick="window.location.href='/shopsynch/orders/2'">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900">Gucci Bag</p>
                        <p class="text-sm text-gray-500">Amina Bello</p>
                    </div>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full font-medium">Shipped</span>
                </div>
                <div class="flex justify-between items-end mt-2">
                    <p class="text-xs text-gray-400">Paid: 1 hr ago</p>
                    <p class="font-bold text-blue-600">₦20,000</p>
                </div>
            </div>
        </div>

        <!-- Completed -->
        <div x-show="tab === 'completed'" style="display: none;">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 cursor-pointer">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900">Macbook Pro M2</p>
                        <p class="text-sm text-gray-500">Tola Yomi</p>
                    </div>
                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Completed</span>
                </div>
                <div class="flex justify-between items-end mt-2">
                    <p class="text-xs text-gray-400">Paid: Yesterday</p>
                    <p class="font-bold text-blue-600">₦1,200,000</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
