@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings')

@section('content')
<div class="flex-grow overflow-y-auto bg-gray-50 pb-24" x-data="{
    autoCalculate: true,
    showModal: false,
    newZoneName: '',
    newZoneFee: '',
    zones: [
        { name: 'Lagos Mainland', fee: 2500 },
        { name: 'Lagos Island', fee: 4000 },
        { name: 'Outside Lagos', fee: 6000 }
    ],
    saveZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({ name: this.newZoneName, fee: parseInt(this.newZoneFee) });
            this.newZoneName = '';
            this.newZoneFee = '';
            this.showModal = false;
        }
    }
}">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm mb-4">
        <div class="flex items-center">
            <button onclick="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="text-gray-600 mr-4">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </button>
            <h1 class="text-2xl font-bold">Delivery Settings</h1>
        </div>
    </div>

    <div class="p-4 space-y-6">
        <!-- Toggle Setting -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between cursor-pointer" @click="autoCalculate = !autoCalculate">
            <div>
                <h3 class="font-bold text-gray-800">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add fee to customer's total at checkout</p>
            </div>
            <!-- Toggle Switch -->
            <div class="w-14 h-8 rounded-full flex items-center p-1 transition duration-300 ease-in-out" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-300'">
                <div class="w-6 h-6 bg-white rounded-full shadow-md transform transition duration-300 ease-in-out" :class="autoCalculate ? 'translate-x-6' : ''"></div>
            </div>
        </div>

        <!-- Zones List -->
        <div>
            <h3 class="font-bold text-gray-800 mb-3 px-1">Active Delivery Zones</h3>
            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fa-solid fa-map-location-dot text-blue-500 mr-3"></i>
                            <span class="font-medium text-gray-800" x-text="zone.name"></span>
                        </div>
                        <span class="font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></span>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 right-6 z-40">
        <button @click="showModal = true" class="w-14 h-14 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white hover:bg-blue-700 transition transform hover:scale-105">
            <i class="fa-solid fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Add Zone Modal Drawer -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex items-end bg-black bg-opacity-50" style="display: none;">
        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform"
             @click.outside="showModal = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Add New Zone</h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Island, Outside Lagos" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                    <select class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-500">
                        <option>Map to specific States/LGAs...</option>
                    </select>
                </div>

                <button @click="saveZone()" class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-lg mt-4 shadow-md hover:bg-blue-700 transition" :disabled="!newZoneName || !newZoneFee" :class="{'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee}">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
