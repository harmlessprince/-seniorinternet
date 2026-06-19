@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings')

@section('content')
<div class="p-6 h-full bg-gray-50 relative pb-24" x-data="{ autoDelivery: true }">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-3">
            <button onclick="window.location.href='/shopsynch/dashboard'" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-600 shadow-sm border border-gray-200">
                <i class="fas fa-arrow-left"></i>
            </button>
            <h1 class="text-2xl font-bold text-gray-800">Delivery</h1>
        </div>
    </div>

    <!-- Toggle Auto Calculation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6 flex items-center justify-between">
        <div class="pr-4">
            <h2 class="font-bold text-gray-800">Auto-Calculate Fees</h2>
            <p class="text-xs text-gray-500 mt-1">Automatically add delivery fee to customer total based on their address.</p>
        </div>
        <!-- Simple Alpine Toggle -->
        <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
            <span aria-hidden="true" :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <div x-show="autoDelivery" x-transition>
        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 px-1">Active Zones</h3>

        <div class="space-y-3">
            <!-- Zone Item -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-800 text-lg">Lagos Mainland</h4>
                    <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba...</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600 text-lg">₦ 2,500</p>
                    <button class="text-xs text-gray-400 hover:text-gray-600 mt-1">Edit</button>
                </div>
            </div>

            <!-- Zone Item -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-800 text-lg">Lagos Island</h4>
                    <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600 text-lg">₦ 4,000</p>
                    <button class="text-xs text-gray-400 hover:text-gray-600 mt-1">Edit</button>
                </div>
            </div>

            <!-- Zone Item -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex justify-between items-center opacity-75">
                <div>
                    <h4 class="font-bold text-gray-800 text-lg">Outside Lagos</h4>
                    <p class="text-xs text-gray-500">All other states</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-blue-600 text-lg">₦ 6,000</p>
                    <button class="text-xs text-gray-400 hover:text-gray-600 mt-1">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Empty State / Disabled State -->
    <div x-show="!autoDelivery" style="display:none;" class="text-center py-10">
        <p class="text-gray-500">Auto-calculation is disabled. You will need to manually arrange delivery with customers.</p>
    </div>

    <!-- FAB -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-10" x-show="autoDelivery">
        <button onclick="window.location.href='/shopsynch/settings/delivery/create'" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-blue-700 transition duration-200 text-lg flex items-center justify-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Add New Zone</span>
        </button>
    </div>

</div>
@endsection
