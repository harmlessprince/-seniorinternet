@extends('shopsynch.layouts.app')

@section('title', 'Settings - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-20" x-data="settingsForm()">
    <!-- Header -->
    <div class="bg-white p-4 shadow-sm z-10 flex items-center border-b border-gray-100">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600 mr-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="p-4 flex-1 overflow-y-auto">
        <!-- Main Toggle -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 flex items-center justify-between cursor-pointer" @click="autoDelivery = !autoDelivery">
            <div>
                <h2 class="font-bold text-gray-900 text-base">Automatic Delivery Fees</h2>
                <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery costs to customer checkout based on their location.</p>
            </div>
            <!-- Custom Toggle Switch -->
            <div class="relative inline-flex items-center cursor-pointer">
                <div class="w-11 h-6 rounded-full transition-colors duration-200 ease-in-out" :class="autoDelivery ? 'bg-green-500' : 'bg-gray-200'"></div>
                <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-200 ease-in-out shadow" :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"></div>
            </div>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-transition>
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-gray-800">Active Delivery Zones</h2>
                <span class="text-xs font-bold bg-gray-200 text-gray-700 px-2 py-1 rounded-full" x-text="zones.length + ' Zones'"></span>
            </div>

            <div class="space-y-3 mb-6">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-900 text-base" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500" x-text="zone.locations || 'All locations in this zone'"></p>
                        </div>
                        <div class="flex items-center">
                            <p class="font-bold text-gray-900 mr-4">₦<span x-text="zone.fee"></span></p>
                            <button @click="editZone(index)" class="text-gray-400 hover:text-gray-900 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- FAB: Add Zone -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-20" x-show="autoDelivery" x-transition>
        <button @click="openModal()" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-2xl shadow-xl flex items-center justify-center transition transform active:scale-95">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </button>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-end" x-transition.opacity style="display: none;">
        <div class="bg-white w-full rounded-t-3xl p-6 transform transition-transform" x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900" x-text="editingIndex === null ? 'Add Delivery Zone' : 'Edit Delivery Zone'"></h2>
                <button @click="closeModal()" class="p-2 bg-gray-100 rounded-full text-gray-500 hover:bg-gray-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="currentZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border font-medium text-gray-900">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold sm:text-sm">₦</span>
                        </div>
                        <input type="number" x-model="currentZone.fee" placeholder="0" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 pl-8 border font-bold text-gray-900">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Target Locations (Optional)</label>
                    <input type="text" x-model="currentZone.locations" placeholder="e.g. Lekki, Ikoyi, V.I" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-sm text-gray-900">
                    <p class="text-[10px] text-gray-400 mt-1">Comma separated list of LGAs or areas</p>
                </div>
            </div>

            <button @click="saveZone()" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-md transition disabled:opacity-50" :disabled="!currentZone.name || !currentZone.fee">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('settingsForm', () => ({
        autoDelivery: true,
        showModal: false,
        editingIndex: null,
        zones: [
            { name: 'Lagos Mainland', fee: '2500', locations: 'Ikeja, Surulere, Yaba' },
            { name: 'Lagos Island', fee: '4000', locations: 'Lekki, VI, Ikoyi' },
            { name: 'Outside Lagos', fee: '6000', locations: 'All other states' }
        ],
        currentZone: { name: '', fee: '', locations: '' },

        openModal() {
            this.editingIndex = null;
            this.currentZone = { name: '', fee: '', locations: '' };
            this.showModal = true;
        },

        editZone(index) {
            this.editingIndex = index;
            // Clone object to avoid live editing before save
            this.currentZone = JSON.parse(JSON.stringify(this.zones[index]));
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
        },

        saveZone() {
            if (this.editingIndex === null) {
                this.zones.push(this.currentZone);
            } else {
                this.zones[this.editingIndex] = this.currentZone;
            }
            this.closeModal();
        }
    }));
});
</script>
@endsection
