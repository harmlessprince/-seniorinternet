@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-20" x-data="{ autoCalc: true, showModal: false, zoneName: '', zoneFee: '' }">
    <div class="bg-white p-6 shadow-sm flex items-center mb-4">
        <a href="/shopsynch/dashboard" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="p-4 space-y-6">
        <!-- Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="font-bold text-gray-900">Auto-Calculate Delivery</p>
                <p class="text-xs text-gray-500">Charge customers based on their location</p>
            </div>
            <!-- Toggle Switch (Alpine) -->
            <button @click="autoCalc = !autoCalc" :class="{ 'bg-blue-600': autoCalc, 'bg-gray-200': !autoCalc }" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none">
                <span :class="{ 'translate-x-5': autoCalc, 'translate-x-0': !autoCalc }" class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalc">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-3 px-2">Active Zones</h3>
            <div class="space-y-3">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900">Lagos Mainland</p>
                        <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba, etc.</p>
                    </div>
                    <span class="font-bold text-blue-600">₦2,500</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900">Lagos Island</p>
                        <p class="text-xs text-gray-500">Lekki, VI, Ikoyi, etc.</p>
                    </div>
                    <span class="font-bold text-blue-600">₦4,000</span>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900">Outside Lagos</p>
                        <p class="text-xs text-gray-500">All other states</p>
                    </div>
                    <span class="font-bold text-blue-600">₦6,000</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB -->
    <button x-show="autoCalc" @click="showModal = true" class="absolute bottom-6 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 transition z-10 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Add Zone Modal -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-50 flex items-end sm:items-center bg-black bg-opacity-50">
        <div @click.away="showModal = false" class="bg-white w-full rounded-t-3xl sm:rounded-3xl p-6 flex flex-col shadow-2xl"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full opacity-0"
             x-transition:enter-end="transform translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0 opacity-100"
             x-transition:leave-end="transform translate-y-full opacity-0">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add New Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="zoneName" class="w-full border border-gray-300 rounded-lg p-3" placeholder="e.g. Island">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₦</span>
                        </div>
                        <input type="number" x-model="zoneFee" class="w-full border border-gray-300 rounded-lg p-3 pl-8" placeholder="0.00">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations</label>
                    <select class="w-full border border-gray-300 rounded-lg p-3 text-gray-500">
                        <option>Select States or LGAs...</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Multi-select available</p>
                </div>
            </div>

            <button @click="showModal = false; /* Logic to add zone would go here */" class="w-full bg-blue-600 text-white rounded-lg p-4 font-bold text-lg hover:bg-blue-700">
                Save Zone
            </button>
        </div>
    </div>
</div>
@endsection
