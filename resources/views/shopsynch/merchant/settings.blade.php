@extends('shopsynch.layouts.app')

@section('header')
<div class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-100">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-xl font-bold">Delivery Settings</h1>
</div>
@endsection

@section('content')
<div class="p-4 bg-gray-50 flex-grow" x-data="settingsData()">

    <!-- Auto Calculation Toggle -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 flex justify-between items-center">
        <div>
            <h2 class="font-bold text-gray-900 text-lg">Auto-Calculate Delivery</h2>
            <p class="text-sm text-gray-500">Add fee to customer total automatically</p>
        </div>
        <!-- Toggle Switch -->
        <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in" @click="autoCalc = !autoCalc">
            <div :class="{'bg-blue-600': autoCalc, 'bg-gray-300': !autoCalc}" class="w-12 h-6 rounded-full shadow-inner transition-colors"></div>
            <div :class="{'translate-x-6': autoCalc, 'translate-x-0': !autoCalc}" class="absolute block w-6 h-6 rounded-full bg-white border-4 border-gray-100 appearance-none cursor-pointer top-0 bottom-0 shadow transition-transform"></div>
        </div>
    </div>

    <!-- Active Zones -->
    <div x-show="autoCalc" x-transition>
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-bold text-gray-800">Active Delivery Zones</h2>
        </div>

        <div class="space-y-3 mb-20">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900 text-lg" x-text="zone.name"></p>
                        <p class="text-sm text-gray-500" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="font-bold text-gray-900 mr-4" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button class="text-gray-400 hover:text-red-500 p-1" @click="zones.splice(index, 1)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- FAB for new zone -->
        <button @click="showModal = true" class="absolute bottom-6 right-4 bg-blue-600 hover:bg-blue-700 text-white rounded-full p-4 shadow-xl flex items-center justify-center transition-transform transform hover:scale-105 z-10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span class="font-bold pr-2">Add Zone</span>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex items-end bg-gray-900 bg-opacity-50" style="display: none;" x-transition.opacity>
        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.away="showModal = false">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showModal = false" class="text-gray-500 bg-gray-100 rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="2500" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 font-bold">
                </div>
                <div>
                     <label class="block text-sm font-semibold text-gray-700 mb-1">States/Locations (Advanced)</label>
                     <select class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 text-gray-500">
                         <option>Select locations...</option>
                         <option>Lagos</option>
                         <option>Abuja</option>
                         <option>Port Harcourt</option>
                     </select>
                     <p class="text-xs text-gray-500 mt-1">Leave blank to apply to all unassigned areas.</p>
                </div>
            </div>

            <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg shadow-md disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                Save Zone
            </button>
        </div>
    </div>

</div>

<script>
    function settingsData() {
        return {
            autoCalc: true,
            showModal: false,
            newZone: { name: '', fee: '', locations: 1 },
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 1 },
                { name: 'Lagos Island', fee: 4000, locations: 1 },
                { name: 'Outside Lagos', fee: 6000, locations: 'All other' }
            ],
            saveZone() {
                if (this.newZone.name && this.newZone.fee) {
                    this.zones.push({
                        name: this.newZone.name,
                        fee: parseInt(this.newZone.fee),
                        locations: 1 // simplified for MVP
                    });
                    this.newZone = { name: '', fee: '', locations: 1 };
                    this.showModal = false;
                }
            }
        }
    }
</script>
@endsection