@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<div x-data="deliverySettingsFlow()" class="flex-grow flex flex-col bg-gray-50 pb-24 relative overflow-y-auto">

    <!-- Header -->
    <div class="bg-white px-6 pt-12 pb-4 shadow-sm sticky top-0 z-10 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Delivery Config</h1>
        </div>
    </div>

    <div class="p-6 space-y-6 flex-grow">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">Auto-Calculate Fees</h3>
                <p class="text-sm text-gray-500 mt-1">Charge customers based on location</p>
            </div>

            <!-- Custom Toggle -->
            <button @click="autoDelivery = !autoDelivery"
                    :class="{'bg-blue-600': autoDelivery, 'bg-gray-200': !autoDelivery}"
                    class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors duration-300 focus:outline-none">
                <span :class="{'translate-x-6': autoDelivery, 'translate-x-1': !autoDelivery}"
                      class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform duration-300"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-transition>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xs uppercase font-bold text-gray-400 tracking-wider">Active Zones</h2>
            </div>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="font-bold text-gray-800" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        </div>
                    </div>
                </template>

                <template x-if="zones.length === 0">
                    <div class="text-center py-6 text-gray-400">
                        <p>No zones added yet.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- FAB -->
    <button x-show="autoDelivery" @click="openModal" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white font-bold px-6 py-4 rounded-full shadow-lg flex items-center space-x-3 hover:bg-black transition z-10 w-11/12 max-w-sm justify-center text-lg">
        <i class="fa-solid fa-plus"></i>
        <span>Add New Zone</span>
    </button>

    <!-- Modal Backdrop -->
    <div x-show="isModalOpen" style="display: none;" class="absolute inset-0 bg-black/60 z-20" x-transition.opacity></div>

    <!-- Add Zone Drawer -->
    <div x-show="isModalOpen"
         style="display: none;"
         @click.away="closeModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-full"
         x-transition:enter-end="transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform translate-y-0"
         x-transition:leave-end="transform translate-y-full"
         class="absolute bottom-0 left-0 w-full bg-white rounded-t-3xl shadow-2xl z-30 flex flex-col max-h-[90%]">

        <div class="p-6 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Add Delivery Zone</h2>
                <button @click="closeModal" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800">
                </div>

                <!-- Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-4 text-gray-500 font-bold">₦</span>
                        <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full p-4 pl-10 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 font-bold text-lg">
                    </div>
                </div>

                <!-- Locations (Mock Multi-select) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Applies to (Optional)</label>
                    <input type="text" x-model="newZoneLocations" placeholder="e.g. Lekki, Ikoyi, Victoria Island" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 text-sm">
                </div>

                <!-- Save Button -->
                <button
                    @click="saveZone"
                    :disabled="!newZoneName || !newZoneFee"
                    :class="{'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee}"
                    class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-xl shadow-lg mt-4">
                    Save Zone
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettingsFlow', () => ({
            autoDelivery: true,
            isModalOpen: false,
            newZoneName: '',
            newZoneFee: '',
            newZoneLocations: '',

            // Initial mock data
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Yaba, Surulere, Ikeja' },
                { name: 'Lagos Island', fee: 4000, locations: 'Lekki, VI, Ikoyi' },
                { name: 'Outside Lagos', fee: 6500, locations: 'All other states' }
            ],

            openModal() {
                this.isModalOpen = true;
                this.newZoneName = '';
                this.newZoneFee = '';
                this.newZoneLocations = '';
            },

            closeModal() {
                this.isModalOpen = false;
            },

            saveZone() {
                if(this.newZoneName && this.newZoneFee) {
                    this.zones.unshift({
                        name: this.newZoneName,
                        fee: parseInt(this.newZoneFee),
                        locations: this.newZoneLocations || 'Custom Selection'
                    });
                    this.closeModal();
                }
            }
        }))
    })
</script>
@endsection