@extends('shopsynch.layout')

@section('title', 'Settings')

@section('content')
<div x-data="settings()" class="h-full flex flex-col bg-gray-50 pb-24">
    <!-- Header -->
    <header class="bg-white px-6 py-4 shadow-sm z-10 sticky top-0">
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </header>

    <!-- Content -->
    <div class="p-6 space-y-6 flex-1 overflow-y-auto">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
                <p class="text-xs text-gray-500">Calculate fees at checkout based on zones</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoDelivery = !autoDelivery"
                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'"
                    role="switch" aria-checked="false">
                <span aria-hidden="true"
                      class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                      :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"></span>
            </button>
        </div>

        <div x-show="autoDelivery" x-transition class="space-y-4">
            <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Active Zones</h3>

            <!-- Zone List -->
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500" x-text="zone.locations.join(', ')"></p>
                    </div>
                    <div class="text-right flex items-center gap-3">
                        <p class="font-bold text-blue-600" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-edit"></i></button>
                    </div>
                </div>
            </template>
        </div>

    </div>

    <!-- FAB for Add Zone -->
    <button x-show="autoDelivery" @click="openModal" class="absolute bottom-24 right-6 w-14 h-14 bg-gray-900 text-white rounded-full shadow-xl flex items-center justify-center hover:bg-black transition-transform hover:scale-105 z-30">
        <i class="fas fa-plus text-xl"></i>
    </button>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex flex-col justify-end" x-cloak>
        <div x-show="showModal" x-transition.opacity @click="closeModal" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="relative bg-white w-full rounded-t-3xl shadow-2xl flex flex-col max-h-[90vh]">

            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-3xl sticky top-0 z-10">
                <h3 class="text-lg font-bold text-gray-900">Add New Zone</h3>
                <button @click="closeModal" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto pb-10 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 font-medium">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 font-bold text-xl tracking-wider">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                    <input type="text" x-model="newZone.locationInput" placeholder="e.g. Lekki, Ikoyi, Victoria Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-sm">
                    <p class="text-xs text-gray-500 mt-1">Comma-separated list of LGAs or states.</p>
                </div>

                <button @click="saveZone" :disabled="!newZone.name || !newZone.fee" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 mt-4 disabled:opacity-50 disabled:cursor-not-allowed">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('settings', () => ({
        autoDelivery: true,
        showModal: false,
        zones: [
            { name: 'Lagos Mainland', fee: 2500, locations: ['Ikeja', 'Yaba', 'Surulere'] },
            { name: 'Lagos Island', fee: 4000, locations: ['Lekki', 'Ikoyi', 'VI'] },
            { name: 'Outside Lagos', fee: 6000, locations: ['Abuja', 'PH', 'Ibadan'] }
        ],
        newZone: {
            name: '',
            fee: '',
            locationInput: ''
        },

        openModal() {
            this.newZone = { name: '', fee: '', locationInput: '' };
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
        },

        saveZone() {
            if(!this.newZone.name || !this.newZone.fee) return;

            const locations = this.newZone.locationInput ? this.newZone.locationInput.split(',').map(l => l.trim()) : ['Anywhere'];

            this.zones.push({
                name: this.newZone.name,
                fee: parseFloat(this.newZone.fee),
                locations: locations
            });

            this.closeModal();
        }
    }))
})
</script>
@endsection
