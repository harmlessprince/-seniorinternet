@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settingsFlow()" class="flex flex-col h-full bg-gray-50 flex-grow relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 py-6 border-b border-gray-100 shadow-sm sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
    </div>

    <!-- Main Content -->
    <div class="flex-grow px-6 py-6 overflow-y-auto">

        <div class="mb-8">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Delivery Zones & Fees</h2>

            <!-- Global Toggle -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-6">
                <div>
                    <p class="text-sm font-semibold text-gray-900">Auto-Calculate Delivery</p>
                    <p class="text-xs text-gray-500 mt-1">Add fee based on customer location</p>
                </div>
                <!-- Toggle Switch -->
                <button @click="autoDelivery = !autoDelivery" :class="{'bg-brand-600': autoDelivery, 'bg-gray-200': !autoDelivery}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                    <span aria-hidden="true" :class="{'translate-x-5': autoDelivery, 'translate-x-0': !autoDelivery}" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                </button>
            </div>

            <!-- Active Zones List -->
            <div class="space-y-3">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="text-sm font-bold text-gray-700">Active Zones</h3>
                </div>

                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-semibold text-gray-900" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500 mt-1" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        </div>
                    </div>
                </template>

            </div>
        </div>

    </div>

    <!-- Floating Action Button (Add Zone) -->
    <button @click="showZoneModal = true" class="absolute bottom-24 right-6 bg-brand-600 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-lg hover:bg-brand-500 hover:shadow-xl transition-all z-20">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Add Zone Modal (Overlay) -->
    <div x-show="showZoneModal" class="absolute inset-0 z-50 flex flex-col justify-end" style="display: none;">
        <!-- Backdrop -->
        <div x-show="showZoneModal" x-transition.opacity class="absolute inset-0 bg-gray-900 bg-opacity-50" @click="showZoneModal = false"></div>

        <!-- Drawer Panel -->
        <div x-show="showZoneModal" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="relative bg-white w-full rounded-t-3xl px-6 py-8 shadow-2xl flex flex-col">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mb-6 mx-auto absolute top-3 left-1/2 transform -translate-x-1/2"></div>

            <h2 class="text-xl font-bold text-gray-900 mb-6 text-center">Add Delivery Zone</h2>

            <div class="space-y-5 overflow-y-auto mb-6">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border" required>
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₦</span>
                        </div>
                        <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 pl-8 pr-4 border" required>
                    </div>
                </div>

                <!-- Select Locations -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Covered Locations (Optional)</label>
                    <input type="text" x-model="newZone.locations" placeholder="e.g., Lekki, Ikoyi, V.I" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border">
                    <p class="text-xs text-gray-500 mt-1">Customers selecting these areas will be charged this fee.</p>
                </div>
            </div>

            <div class="space-y-3 mt-auto">
                <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" :class="{'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all">
                    Save Zone
                </button>
                <button @click="showZoneModal = false" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-3.5 px-4 rounded-xl transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-brand-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('settingsFlow', () => ({
            autoDelivery: true,
            showZoneModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: 4000, locations: 'Lekki, V.I, Ikoyi' },
                { name: 'Outside Lagos', fee: 6000, locations: 'All other states' }
            ],
            newZone: {
                name: '',
                fee: '',
                locations: ''
            },

            saveZone() {
                if (this.newZone.name && this.newZone.fee) {
                    this.zones.push({
                        name: this.newZone.name,
                        fee: parseInt(this.newZone.fee),
                        locations: this.newZone.locations || 'All selected areas'
                    });

                    // Reset
                    this.newZone = { name: '', fee: '', locations: '' };
                    this.showZoneModal = false;
                }
            }
        }))
    })
</script>
@endsection