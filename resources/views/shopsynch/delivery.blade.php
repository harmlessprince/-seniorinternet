@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<div x-data="{ showModal: false, autoCalc: true }" class="flex-1 flex flex-col bg-gray-50 h-full relative">

    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center gap-4 shadow-sm z-10 relative border-b border-gray-100">
        <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="p-2 -ml-2 rounded-full hover:bg-gray-100">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </button>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto px-6 py-6 pb-24">

        <!-- Auto Calculation Toggle -->
        <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm mb-6 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
                <p class="text-xs text-gray-500 mt-1 w-4/5">Add fees automatically based on customer's selected location at checkout.</p>
            </div>
            <!-- Toggle Switch -->
            <button
                @click="autoCalc = !autoCalc"
                :class="autoCalc ? 'bg-green-500' : 'bg-gray-200'"
                class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors duration-300">
                <span
                    :class="autoCalc ? 'translate-x-6' : 'translate-x-1'"
                    class="inline-block h-5 w-5 transform rounded-full bg-white transition duration-300"></span>
            </button>
        </div>

        <h2 class="text-lg font-bold text-gray-800 mb-4">Active Zones</h2>

        <!-- Zones List -->
        <div class="space-y-4">
            <!-- Zone 1 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Lagos Mainland</h3>
                    <p class="text-gray-500 text-sm">Ikeja, Surulere, Yaba, etc.</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦2,500</p>
                    <button class="text-green-600 text-sm font-semibold mt-1">Edit</button>
                </div>
            </div>

            <!-- Zone 2 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Lagos Island</h3>
                    <p class="text-gray-500 text-sm">Lekki, VI, Ikoyi, Ajah</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦4,000</p>
                    <button class="text-green-600 text-sm font-semibold mt-1">Edit</button>
                </div>
            </div>

             <!-- Zone 3 -->
             <div class="bg-white border border-gray-200 rounded-2xl p-4 shadow-sm flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900 text-lg">Outside Lagos</h3>
                    <p class="text-gray-500 text-sm">Nationwide Delivery</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦6,000</p>
                    <button class="text-green-600 text-sm font-semibold mt-1">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-8 left-0 right-0 px-6 z-20">
        <button
            @click="showModal = true"
            class="w-full bg-gray-900 text-white rounded-2xl py-4 flex items-center justify-center gap-2 shadow-2xl hover:-translate-y-1 transform transition-all duration-200">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span class="font-bold text-lg">Add New Zone</span>
        </button>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div
        x-show="showModal"
        class="absolute inset-0 z-50 flex items-end justify-center" style="display: none;">

        <!-- Backdrop -->
        <div
            x-show="showModal"
            x-transition.opacity
            @click="showModal = false"
            class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div
            x-show="showModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="transform translate-y-full"
            x-transition:enter-end="transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="transform translate-y-0"
            x-transition:leave-end="transform translate-y-full"
            class="relative w-full bg-white rounded-t-3xl p-6 pb-10 shadow-2xl h-[70vh] flex flex-col">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <h2 class="text-2xl font-bold text-gray-900 mb-6">New Delivery Zone</h2>

            <div class="flex-1 overflow-y-auto space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Zone Name</label>
                    <input type="text" placeholder="e.g. South West States" class="block w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gray-900 text-lg">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Fee (₦)</label>
                    <input type="number" placeholder="0.00" class="block w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-gray-900 text-lg">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Applicable Locations (Optional)</label>
                    <div class="border border-gray-300 rounded-xl p-4 bg-gray-50 h-32 flex items-center justify-center text-gray-500 text-sm text-center">
                        Multi-select State/LGA logic would go here
                    </div>
                </div>
            </div>

            <button @click="showModal = false" class="w-full bg-gray-900 text-white rounded-xl py-4 font-bold text-lg mt-4 shadow-lg">Save Zone</button>
        </div>
    </div>
</div>
@endsection
