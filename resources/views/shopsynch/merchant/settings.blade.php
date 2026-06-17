@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50" x-data="{
    autoDelivery: true,
    showAddZoneModal: false,
    zones: [
        { name: 'Lagos Mainland', fee: 2500 },
        { name: 'Lagos Island', fee: 4000 },
        { name: 'Outside Lagos', fee: 6000 }
    ],
    newZoneName: '',
    newZoneFee: '',
    addZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({ name: this.newZoneName, fee: parseInt(this.newZoneFee) });
            this.newZoneName = '';
            this.newZoneFee = '';
            this.showAddZoneModal = false;
        }
    }
}">

    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center z-10 relative">
        <a href="/shopsynch/merchant/dashboard" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Content -->
    <div class="flex-1 p-4 overflow-y-auto pb-24">

        <!-- Toggle Setting -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-6">
            <div>
                <p class="font-bold text-gray-900 text-lg">Auto-Calculate Delivery</p>
                <p class="text-xs text-gray-500 mt-1">Add fees automatically at checkout based on customer location.</p>
            </div>
            <!-- Simple Alpine.js Toggle -->
            <button @click="autoDelivery = !autoDelivery"
                    class="relative inline-flex flex-shrink-0 h-7 w-12 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none"
                    :class="{'bg-green-500': autoDelivery, 'bg-gray-200': !autoDelivery}">
                <span aria-hidden="true"
                      class="pointer-events-none inline-block h-6 w-6 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"
                      :class="{'translate-x-5': autoDelivery, 'translate-x-0': !autoDelivery}"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-transition>
            <h2 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Active Delivery Zones</h2>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="font-medium text-gray-900" x-text="zone.name"></span>
                        </div>
                        <span class="font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></span>
                    </div>
                </template>
            </div>

            <button @click="showAddZoneModal = true" class="w-full mt-4 py-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 font-medium hover:bg-gray-50 flex items-center justify-center transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add New Zone
            </button>
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddZoneModal" class="absolute inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4" style="display: none;" x-transition.opacity>
        <div class="bg-white w-full rounded-2xl shadow-xl overflow-hidden" @click.away="showAddZoneModal = false" x-show="showAddZoneModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="transform scale-95 opacity-0" x-transition:enter-end="transform scale-100 opacity-100">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showAddZoneModal = false" class="text-gray-400 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Abuja" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    <p class="text-[10px] text-gray-400 mt-1">Customers will select this region at checkout.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="0" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <button @click="addZone()" class="w-full bg-black text-white font-semibold py-3 rounded-xl hover:bg-gray-800 transition-colors mt-2" :disabled="!newZoneName || !newZoneFee" :class="{'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee}">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
