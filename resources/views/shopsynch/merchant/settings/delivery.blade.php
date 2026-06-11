@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<header class="bg-white px-4 py-4 shadow-sm flex items-center z-10 relative">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-black mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div class="font-bold text-lg text-gray-800">Delivery Settings</div>
</header>

<main class="flex-1 p-4 overflow-y-auto" x-data="deliverySettings()">

    <!-- Auto-calc Toggle -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
            <p class="text-xs text-gray-500 mt-1">Add fee to customer checkout based on zone.</p>
        </div>
        <button @click="autoCalc = !autoCalc"
                :class="{'bg-green-500': autoCalc, 'bg-gray-200': !autoCalc}"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
            <span :class="{'translate-x-5': autoCalc, 'translate-x-0': !autoCalc}"
                  class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <div class="flex justify-between items-center mb-4 mt-6">
        <h2 class="text-lg font-bold text-gray-900">Active Delivery Zones</h2>
    </div>

    <!-- Zones List -->
    <div class="space-y-3 mb-24">
        <template x-for="(zone, index) in zones" :key="index">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                    <p class="text-xs text-gray-500 mt-1" x-text="zone.locations || 'All locations in zone'"></p>
                </div>
                <div class="flex items-center">
                    <span class="font-bold text-gray-900 mr-4" x-text="'₦' + zone.fee.toLocaleString()"></span>
                    <button @click="removeZone(index)" class="text-red-500 hover:text-red-700 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
            </div>
        </template>

        <div x-show="zones.length === 0" class="text-center py-8 text-gray-500" style="display: none;">
            <p>No delivery zones added yet.</p>
        </div>
    </div>

    <!-- Floating Action Button (FAB) inside container constraints -->
    <div class="absolute bottom-6 right-6">
        <button @click="showModal = true" class="w-14 h-14 bg-black text-white rounded-full flex items-center justify-center shadow-xl hover:bg-gray-800 hover:scale-105 transition-all focus:outline-none focus:ring-4 focus:ring-gray-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- Add Zone Modal Drawer -->
    <div x-show="showModal"
         class="absolute inset-0 z-50 flex items-end justify-center sm:items-center p-4 bg-gray-900 bg-opacity-50 transition-opacity"
         style="display: none;">
        <div @click.away="showModal = false"
             x-show="showModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-md p-6 overflow-hidden shadow-xl transform transition-all -mb-4 sm:mb-0 relative">

            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <h3 class="text-xl leading-6 font-bold text-gray-900 mb-6" id="modal-title">Add New Zone</h3>

            <form @submit.prevent="addZone" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" required
                           placeholder="e.g. Lagos Mainland"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₦</span>
                        </div>
                        <input type="number" x-model="newZone.fee" required
                               placeholder="2500"
                               class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 pl-8 pr-4 bg-white border outline-none text-gray-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specific Locations (Optional)</label>
                    <input type="text" x-model="newZone.locations"
                           placeholder="e.g. Ikeja, Surulere, Yaba"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-black text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:bg-gray-800 transition-colors flex justify-center items-center">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>

</main>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('deliverySettings', () => ({
        autoCalc: true,
        showModal: false,
        zones: [
            { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
            { name: 'Lagos Island', fee: 4000, locations: 'Lekki, Ikoyi, V.I' },
            { name: 'Outside Lagos', fee: 6000, locations: '' }
        ],
        newZone: {
            name: '',
            fee: '',
            locations: ''
        },

        addZone() {
            if(this.newZone.name && this.newZone.fee) {
                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: this.newZone.locations
                });
                this.newZone = { name: '', fee: '', locations: '' };
                this.showModal = false;
            }
        },

        removeZone(index) {
            this.zones.splice(index, 1);
        }
    }))
})
</script>
@endsection