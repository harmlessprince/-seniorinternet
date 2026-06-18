@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50 relative" x-data="{
    showModal: false,
    autoCalculate: true,
    zones: [
        { name: 'Lagos Mainland', fee: 2500 },
        { name: 'Lagos Island', fee: 4000 },
        { name: 'Outside Lagos', fee: 6000 }
    ],
    newZoneName: '',
    newZoneFee: '',

    addZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({
                name: this.newZoneName,
                fee: parseInt(this.newZoneFee)
            });
            this.newZoneName = '';
            this.newZoneFee = '';
            this.showModal = false;
        }
    }
}">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center border-b border-gray-100 z-10">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-500 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Content -->
    <div class="p-6 flex-1 overflow-y-auto">
        <!-- Global Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Fees</h3>
                <p class="text-xs text-gray-500 mt-1">Add fees to checkout total automatically based on location.</p>
            </div>
            <!-- Toggle Switch (Alpine) -->
            <button @click="autoCalculate = !autoCalculate" :class="{'bg-green-500': autoCalculate, 'bg-gray-200': !autoCalculate}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span aria-hidden="true" :class="{'translate-x-5': autoCalculate, 'translate-x-0': !autoCalculate}" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div>
            <h2 class="text-lg font-bold text-gray-900 mb-4">Active Zones</h2>
            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900" x-text="zone.name"></p>
                                <p class="text-sm text-green-600 font-medium" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            </div>
                        </div>
                        <button @click="zones.splice(index, 1)" class="text-red-400 hover:text-red-600 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 text-gray-500 text-sm">
                    No delivery zones added yet.
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button @click="showModal = true" class="absolute bottom-6 right-6 left-6 bg-gray-900 text-white shadow-xl rounded-2xl p-4 flex items-center justify-center space-x-2 hover:bg-black transition-colors z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span class="text-lg font-bold">Add New Zone</span>
    </button>

    <!-- Add Zone Modal -->
    <div x-show="showModal" x-cloak class="absolute inset-0 z-50 flex flex-col justify-end">
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="showModal = false" x-show="showModal" x-transition.opacity></div>

        <div class="bg-white w-full rounded-t-3xl p-6 relative z-10 shadow-2xl"
             x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Ikeja Environs" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-gray-900 focus:border-gray-900 py-3 px-4 border text-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-gray-900 focus:border-gray-900 py-3 px-4 border text-lg">
                </div>
            </div>

            <button @click="addZone" :disabled="!newZoneName || !newZoneFee" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow hover:bg-green-700 disabled:opacity-50 transition-colors text-lg">
                Save Zone
            </button>
        </div>
    </div>
</div>
@endsection
