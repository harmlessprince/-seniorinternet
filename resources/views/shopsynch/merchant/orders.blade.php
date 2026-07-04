@extends('shopsynch.layout')

@section('content')
<div x-data="{ tab: 'new' }" class="flex-grow flex flex-col relative bg-gray-50 h-screen">
    <!-- Header -->
    <div class="bg-white p-4 border-b border-gray-100 sticky top-0 z-10">
        <div class="flex items-center mb-4">
            <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-800">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-xl font-bold ml-2">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-2 bg-gray-100 p-1 rounded-xl">
            <button @click="tab = 'new'" :class="{'bg-white shadow-sm font-bold text-black': tab === 'new', 'text-gray-500 font-medium': tab !== 'new'}" class="flex-1 py-2 rounded-lg text-sm transition-all">New (1)</button>
            <button @click="tab = 'shipped'" :class="{'bg-white shadow-sm font-bold text-black': tab === 'shipped', 'text-gray-500 font-medium': tab !== 'shipped'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Shipped (1)</button>
            <button @click="tab = 'completed'" :class="{'bg-white shadow-sm font-bold text-black': tab === 'completed', 'text-gray-500 font-medium': tab !== 'completed'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Completed</button>
        </div>
    </div>

    <!-- Order Lists -->
    <div class="flex-grow overflow-y-auto p-4 space-y-4">

        <!-- New Orders -->
        <div x-show="tab === 'new'" x-transition>
            <a href="{{ route('shopsynch.order_details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Order #1024</span>
                    <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Pending</span>
                </div>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">John Doe • Lagos</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800 text-lg">₦45,000</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Shipped Orders -->
        <div x-show="tab === 'shipped'" x-transition style="display: none;">
            <a href="{{ route('shopsynch.order_details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Order #1023</span>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">Shipped</span>
                </div>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800 text-lg">Gucci Bag</p>
                        <p class="text-sm text-gray-500">Sarah Smith • Abuja</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800 text-lg">₦120,000</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Completed Orders -->
        <div x-show="tab === 'completed'" x-transition style="display: none;">
            <div class="text-center py-12 text-gray-400">
                <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                <p>No completed orders yet.</p>
            </div>
        </div>

    </div>
</div>
@endsection