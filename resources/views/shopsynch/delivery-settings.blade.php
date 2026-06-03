@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 relative" x-data="{
        autoDelivery: true,
        showAddZoneModal: false,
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
                this.showAddZoneModal = false;
            }
        },
        deleteZone(id) {
            this.zones = this.zones.filter(z => z.id !== id);
        }
    }">

    <!-- Header -->
    <div class="bg-white p-4 border-b flex items-center shadow-sm">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-600 hover:text-black">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="p-4 space-y-6 flex-1">
        <!-- Master Toggle -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1 w-4/5">Add shipping fees to the customer's total automatically at checkout based on their location.</p>
            </div>
            <!-- Custom Toggle -->
            <button type="button" @click="autoDelivery = !autoDelivery" :class="{'bg-black': autoDelivery, 'bg-gray-200': !autoDelivery}" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black">
                <span :class="{'translate-x-5': autoDelivery, 'translate-x-0': !autoDelivery}" class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-collapse>
            <div class="flex justify-between items-end mb-4">
                <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider">Active Zones</h3>
            </div>

            <div class="space-y-3">
                <template x-for="zone in zones" :key="zone.id">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center group">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                                <p class="text-sm font-medium text-gray-600">₦<span x-text="zone.fee.toLocaleString()"></span></p>
                            </div>
                        </div>
                        <button @click="deleteZone(zone.id)" class="text-gray-400 hover:text-red-500 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 text-sm">
                    No delivery zones added yet.
                </div>
            </div>

            <button @click="showAddZoneModal = true" class="w-full mt-4 bg-white border-2 border-dashed border-gray-300 text-gray-600 font-semibold py-4 px-4 rounded-xl hover:bg-gray-50 hover:border-black hover:text-black transition-colors flex justify-center items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Add New Zone</span>
            </button>
        </div>
    </div>

    <!-- Add Zone Drawer/Modal -->
    <div x-show="showAddZoneModal" x-cloak class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black bg-opacity-50 transition-opacity">
        <div @click.away="showAddZoneModal = false" class="bg-white rounded-t-3xl sm:rounded-3xl p-6 w-full max-w-md shadow-2xl transform transition-all">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showAddZoneModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="saveZone" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" required placeholder="e.g. Island, Festac, Outside Lagos" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" required placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black p-3 bg-gray-50 border text-lg font-bold">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-black text-white font-semibold py-4 px-4 rounded-xl shadow hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors text-lg">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
