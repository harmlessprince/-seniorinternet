@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-24" x-data="deliverySettings()">
    <!-- Header -->
    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200 sticky top-0 z-20">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 mr-2 text-gray-500 hover:text-gray-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
        </div>
    </div>

    <div class="p-4 space-y-6">

        <!-- Auto Calc Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-base">Automatic Delivery</h3>
                <p class="text-sm text-gray-500 mt-1">Add fee based on customer location</p>
            </div>

            <!-- Toggle Switch -->
            <button
                type="button"
                @click="autoCalcEnabled = !autoCalcEnabled"
                :class="{'bg-blue-600': autoCalcEnabled, 'bg-gray-200': !autoCalcEnabled}"
                class="relative inline-flex flex-shrink-0 h-7 w-12 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none"
            >
                <span
                    aria-hidden="true"
                    :class="{'translate-x-5': autoCalcEnabled, 'translate-x-0': !autoCalcEnabled}"
                    class="pointer-events-none inline-block h-6 w-6 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"
                ></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalcEnabled" x-transition>
            <div class="flex justify-between items-end mb-3 px-1">
                <h3 class="font-bold text-gray-800">Active Delivery Zones</h3>
            </div>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                        </div>
                        <div class="flex items-center">
                            <span class="font-bold text-gray-900 mr-3" x-text="'₦' + zone.fee.toLocaleString()"></span>
                            <button @click="removeZone(index)" class="text-red-500 p-1 hover:bg-red-50 rounded">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500 text-sm">No zones added yet.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button for Add Zone -->
    <button
        x-show="autoCalcEnabled"
        @click="showAddModal = true"
        class="absolute bottom-6 right-6 bg-blue-600 text-white p-4 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:scale-105 z-30 flex items-center justify-center"
    >
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Add Zone Modal/Drawer -->
    <div x-show="showAddModal" class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900 bg-opacity-50" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <div class="bg-white w-full h-[85vh] rounded-t-3xl p-6 flex flex-col transform transition-all" @click.away="showAddModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-4 flex-shrink-0"></div>

            <div class="flex justify-between items-center mb-6 flex-shrink-0">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-5 overflow-y-auto flex-grow pb-24">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input
                        type="text"
                        x-model="newZone.name"
                        placeholder="e.g., Lagos Mainland"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg"
                    >
                </div>

                <!-- Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg font-bold">₦</span>
                        </div>
                        <input
                            type="number"
                            x-model="newZone.fee"
                            class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 pl-10 pr-4 border text-lg"
                            placeholder="0.00"
                        >
                    </div>
                </div>

                <!-- Locations (Mock Select) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select LGAs for this zone</label>
                    <p class="text-xs text-gray-500 mb-2">Customers in these areas will be charged this fee.</p>

                    <div class="border border-gray-200 rounded-lg max-h-48 overflow-y-auto">
                        <!-- Mock list of LGAs -->
                        <div class="p-3 border-b border-gray-100 flex items-center">
                            <input type="checkbox" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <span class="ml-3 text-gray-700">Ikeja</span>
                        </div>
                        <div class="p-3 border-b border-gray-100 flex items-center">
                            <input type="checkbox" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <span class="ml-3 text-gray-700">Surulere</span>
                        </div>
                        <div class="p-3 border-b border-gray-100 flex items-center">
                            <input type="checkbox" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500" checked>
                            <span class="ml-3 text-gray-700">Yaba</span>
                        </div>
                        <div class="p-3 flex items-center">
                            <input type="checkbox" class="h-5 w-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="ml-3 text-gray-700">Lekki</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100">
                <button
                    @click="addZone()"
                    :disabled="!newZone.name || !newZone.fee"
                    class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors"
                    :class="{ 'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee }"
                >
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function deliverySettings() {
        return {
            autoCalcEnabled: true,
            showAddModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: 3000, locations: 12 },
                { name: 'Lagos Island', fee: 5000, locations: 5 },
                { name: 'Outside Lagos', fee: 8000, locations: 'All other' }
            ],
            newZone: {
                name: '',
                fee: ''
            },

            addZone() {
                if (!this.newZone.name || !this.newZone.fee) return;

                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: 3 // Mock count based on checkboxes
                });

                this.newZone.name = '';
                this.newZone.fee = '';
                this.showAddModal = false;
            },

            removeZone(index) {
                this.zones.splice(index, 1);
            }
        }
    }
</script>
@endsection
