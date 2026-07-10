@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div x-data="ordersFlow()" class="flex-grow flex flex-col bg-gray-50 h-full">

    <!-- Header -->
    <div class="bg-white px-6 pt-12 pb-4 shadow-sm z-10 sticky top-0">
        <div class="flex items-center space-x-4 mb-4">
            <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex bg-gray-100 p-1 rounded-xl">
            <button @click="tab = 'new'" :class="{'bg-white shadow text-blue-600': tab === 'new', 'text-gray-500': tab !== 'new'}" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">New</button>
            <button @click="tab = 'shipped'" :class="{'bg-white shadow text-blue-600': tab === 'shipped', 'text-gray-500': tab !== 'shipped'}" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Shipped</button>
            <button @click="tab = 'completed'" :class="{'bg-white shadow text-blue-600': tab === 'completed', 'text-gray-500': tab !== 'completed'}" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Completed</button>
        </div>
    </div>

    <!-- Order List -->
    <div class="p-6 overflow-y-auto flex-grow space-y-4 pb-12 hide-scrollbar">

        <!-- New Orders -->
        <template x-if="tab === 'new'">
            <div class="space-y-4">
                <a href="{{ route('shopsynch.order_details') }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-3">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">PENDING</span>
                        <span class="text-sm text-gray-500">10:42 AM</span>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h3>
                    <div class="flex justify-between items-end mt-2">
                        <div class="text-sm text-gray-600">
                            <i class="fa-regular fa-user mr-1"></i> Chidi Okeke
                        </div>
                        <div class="font-bold text-green-600 text-lg">₦35,000</div>
                    </div>
                </a>

                <a href="{{ route('shopsynch.order_details') }}" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-3">
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">PENDING</span>
                        <span class="text-sm text-gray-500">Yesterday</span>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg">Macbook Pro Charger</h3>
                    <div class="flex justify-between items-end mt-2">
                        <div class="text-sm text-gray-600">
                            <i class="fa-regular fa-user mr-1"></i> Amina Bello
                        </div>
                        <div class="font-bold text-green-600 text-lg">₦25,000</div>
                    </div>
                </a>
            </div>
        </template>

        <!-- Shipped Orders -->
        <template x-if="tab === 'shipped'">
            <div class="space-y-4">
                <a href="#" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100 opacity-75">
                    <div class="flex justify-between items-start mb-3">
                        <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-1 rounded">SHIPPED</span>
                        <span class="text-sm text-gray-500">Mon, 12th</span>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg">Gucci Bag - Red</h3>
                    <div class="flex justify-between items-end mt-2">
                        <div class="text-sm text-gray-600">
                            <i class="fa-regular fa-user mr-1"></i> Seyi Makinde
                        </div>
                        <div class="font-bold text-gray-800 text-lg">₦150,000</div>
                    </div>
                </a>
            </div>
        </template>

        <!-- Completed Orders -->
        <template x-if="tab === 'completed'">
            <div class="text-center py-12 text-gray-400">
                <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                <p>No completed orders yet.</p>
            </div>
        </template>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('ordersFlow', () => ({
            tab: 'new'
        }))
    })
</script>
@endsection