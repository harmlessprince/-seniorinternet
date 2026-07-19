@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings')

@section('content')
    <!-- Header -->
    <header class="bg-white p-4 border-b border-gray-200 flex items-center gap-3 shadow-sm z-10 relative">
        <a href="/shopsynch" class="text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold">Delivery Settings</h1>
    </header>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto bg-gray-50 p-4 pb-24" x-data="deliverySettings()">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-0.5">Add fee to customer checkout based on zone.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                <span :class="autoDelivery ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Active Zones List -->
        <div x-show="autoDelivery" x-transition>
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 px-1">Delivery Zones</h2>

            <div class="space-y-3 mb-6">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-gray-900" x-text="zone.name"></h3>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦<span x-text="zone.fee"></span></p>
                            <button class="text-xs text-blue-600 font-medium mt-1 hover:underline">Edit</button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 text-gray-400 border-2 border-dashed border-gray-200 rounded-xl">
                    <p class="text-sm">No delivery zones configured.</p>
                </div>
            </div>
        </div>

        <!-- Add Zone Modal / Drawer -->
        <div x-show="showAddModal" class="absolute inset-0 bg-black bg-opacity-50 z-20 flex items-end justify-center" x-transition.opacity style="display: none;">
            <div class="bg-white w-full rounded-t-3xl p-6 pb-10 max-h-[90vh] overflow-y-auto" x-show="showAddModal" @click.away="showAddModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full" x-transition:enter-end="transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-y-0" x-transition:leave-end="transform translate-y-full">

                <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>
                <h2 class="text-xl font-bold mb-4">Add New Zone</h2>

                <form @submit.prevent="saveZone" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-bold">₦</span>
                            </div>
                            <input type="text" x-model="newZone.fee" placeholder="0.00" inputmode="numeric" required class="w-full pl-8 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Target Locations (LGAs)</label>
                        <p class="text-xs text-gray-500 mb-2">Select which areas fall into this pricing zone.</p>
                        <!-- Simplified simulated multi-select -->
                        <div class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto bg-gray-50 space-y-2">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" checked class="rounded text-blue-600 focus:ring-blue-500"> Lekki
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" checked class="rounded text-blue-600 focus:ring-blue-500"> Victoria Island
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" checked class="rounded text-blue-600 focus:ring-blue-500"> Ikoyi
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500"> Ajah
                            </label>
                        </div>
                    </div>

                    <button type="submit" :disabled="!newZone.name || !newZone.fee" class="w-full bg-blue-600 text-white font-bold py-3.5 mt-4 rounded-xl shadow-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Save Zone
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Add Zone FAB -->
    <button @click="document.querySelector('[x-data]').__x.$data.showAddModal = true" class="absolute bottom-6 right-6 w-14 h-14 bg-black text-white rounded-full flex items-center justify-center shadow-lg hover:bg-gray-800 transition z-10" x-show="document.querySelector('[x-data]') && document.querySelector('[x-data]').__x.$data.autoDelivery">
        <i class="fas fa-plus text-xl"></i>
    </button>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('deliverySettings', () => ({
                autoDelivery: true,
                showAddModal: false,
                zones: [
                    { name: 'Lagos Island', fee: '2,500', locations: 4 },
                    { name: 'Lagos Mainland', fee: '3,000', locations: 8 },
                    { name: 'Outside Lagos', fee: '5,000', locations: 35 }
                ],
                newZone: {
                    name: '',
                    fee: ''
                },
                saveZone() {
                    if(!this.newZone.name || !this.newZone.fee) return;
                    this.zones.push({
                        name: this.newZone.name,
                        fee: this.newZone.fee,
                        locations: 3
                    });
                    this.newZone = { name: '', fee: '' };
                    this.showAddModal = false;
                }
            }))
        })
    </script>
@endsection