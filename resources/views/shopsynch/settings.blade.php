@extends('shopsynch.layout')

@section('title', 'Settings')

@section('content')
<div class="flex flex-col h-screen" x-data="{
    autoCalc: true,
    showZoneModal: false,
    newZoneName: '',
    newZoneFee: '',
    zones: [
        { id: 1, name: 'Lagos Mainland', fee: 2500 },
        { id: 2, name: 'Lagos Island', fee: 4000 },
        { id: 3, name: 'Outside Lagos', fee: 6000 }
    ],

    saveZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({
                id: Date.now(),
                name: this.newZoneName,
                fee: parseInt(this.newZoneFee)
            });
            this.newZoneName = '';
            this.newZoneFee = '';
            this.showZoneModal = false;
        }
    },

    deleteZone(id) {
        this.zones = this.zones.filter(z => z.id !== id);
    }
}">
    <!-- Header -->
    <div class="px-6 py-4 bg-white border-b border-gray-100 flex items-center gap-4 sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 text-gray-400 hover:text-gray-800 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Settings</h1>
    </div>

    <!-- Content -->
    <div class="flex-1 p-6 overflow-y-auto bg-gray-50 pb-24">

        <h2 class="text-lg font-bold text-gray-800 mb-4">Delivery Configuration</h2>

        <!-- Main Toggle -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-800">Auto-Calculate Delivery</p>
                <p class="text-xs text-gray-500 mt-1">Add fee to customer checkout</p>
            </div>
            <button
                @click="autoCalc = !autoCalc"
                :class="autoCalc ? 'bg-blue-600' : 'bg-gray-200'"
                class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors focus:outline-none">
                <span :class="autoCalc ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalc" x-collapse>
            <div class="flex justify-between items-end mb-4 mt-2">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Active Delivery Zones</h3>
            </div>

            <div class="space-y-3">
                <template x-for="zone in zones" :key="zone.id">
                    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center group">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm" x-text="zone.name"></p>
                                <p class="text-blue-600 font-bold text-sm" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            </div>
                        </div>
                        <button @click="deleteZone(zone.id)" class="text-red-400 hover:text-red-600 p-2 opacity-50 focus:opacity-100 transition-opacity">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </template>

                <template x-if="zones.length === 0">
                    <div class="text-center py-8 bg-white rounded-xl border border-dashed border-gray-300">
                        <p class="text-gray-500 font-medium text-sm">No zones defined yet.</p>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 left-0 right-0 flex justify-center px-6 pointer-events-none" x-show="autoCalc" x-transition>
        <button
            @click="showZoneModal = true"
            class="pointer-events-auto bg-gray-900 text-white shadow-xl rounded-full py-4 px-6 flex items-center gap-2 hover:bg-black transition-transform transform active:scale-95 w-full justify-center max-w-xs font-bold text-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showZoneModal" class="absolute inset-0 z-50 flex flex-col justify-end" x-cloak>
        <div class="absolute inset-0 bg-black/50" @click="showZoneModal = false" x-transition.opacity></div>
        <div class="bg-white rounded-t-3xl w-full max-h-[90vh] overflow-y-auto relative z-10 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="p-6">
                <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

                <h3 class="text-xl font-bold text-gray-800 mb-6">Add Delivery Zone</h3>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZoneName" placeholder="e.g., Island, Abuja, Port Harcourt" class="w-full border border-gray-300 rounded-xl p-4 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-lg">₦</span>
                            <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full border border-gray-300 rounded-xl py-4 pl-10 pr-4 text-lg font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                        </div>
                    </div>

                    <button
                        @click="saveZone()"
                        :disabled="!newZoneName || !newZoneFee"
                        :class="(!newZoneName || !newZoneFee) ? 'bg-gray-300' : 'bg-blue-600 hover:bg-blue-700'"
                        class="w-full text-white font-bold py-4 rounded-xl transition-colors text-lg mt-4 shadow-md">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
