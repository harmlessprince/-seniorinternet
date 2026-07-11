@extends('shopsynch.layouts.app')

@section('title', 'Settings - ShopSynch')

@section('content')
<div x-data="settingsPage()" class="flex flex-col h-full bg-gray-50 relative">

    <!-- Top Navigation -->
    <div class="bg-white px-6 pt-6 pb-4 flex items-center justify-between border-b border-gray-100 sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-800 text-lg mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-bold text-gray-800">Delivery Settings</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto p-6 space-y-6 no-scrollbar pb-32">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">Auto Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Charge customers based on their location</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 ease-in-out">
                <span :class="autoDelivery ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" class="space-y-4">
            <h3 class="text-sm font-bold text-gray-800 px-1">Active Zones</h3>

            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800 text-sm" x-text="zone.name"></p>
                        <p class="text-xs text-gray-500" x-text="zone.locations"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="font-bold text-gray-800 mr-4" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button @click="deleteZone(index)" class="text-red-400 hover:text-red-600">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 right-6 z-20" x-show="autoDelivery">
        <button @click="showAddZone = true" class="bg-blue-600 hover:bg-blue-700 text-white w-16 h-16 rounded-full flex justify-center items-center shadow-lg transition-transform transform hover:scale-105 active:scale-95">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Add Zone Drawer Modal -->
    <div
        x-show="showAddZone"
        style="display:none;"
        class="absolute inset-0 z-50 flex flex-col justify-end">

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-gray-900 bg-opacity-50 transition-opacity" @click="showAddZone = false"></div>

        <!-- Drawer -->
        <div
            class="bg-white w-full rounded-t-3xl p-6 relative z-10 transform transition-transform duration-300 shadow-2xl"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h2 class="text-xl font-bold text-gray-800 mb-6">Add New Delivery Zone</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Zone Name</label>
                    <input x-model="newZone.name" type="text" placeholder="e.g. Lagos Island" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Delivery Fee (₦)</label>
                    <input x-model.number="newZone.fee" type="number" placeholder="2000" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                </div>
            </div>

            <div class="mt-8 flex space-x-3">
                <button @click="showAddZone = false" class="flex-1 bg-gray-100 text-gray-700 font-bold py-4 px-4 rounded-xl hover:bg-gray-200 transition">
                    Cancel
                </button>
                <button @click="addZone" :disabled="!isNewZoneValid" :class="!isNewZoneValid ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 shadow-md'" class="flex-1 text-white font-bold py-4 px-4 rounded-xl transition">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function settingsPage() {
        return {
            autoDelivery: true,
            showAddZone: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: 4000, locations: 'Lekki, VI, Ikoyi' },
                { name: 'Outside Lagos', fee: 6000, locations: 'Ogun, Oyo, Osun' }
            ],
            newZone: {
                name: '',
                fee: ''
            },

            get isNewZoneValid() {
                return this.newZone.name.trim() !== '' && this.newZone.fee > 0;
            },

            addZone() {
                if (this.isNewZoneValid) {
                    this.zones.push({
                        name: this.newZone.name,
                        fee: this.newZone.fee,
                        locations: 'Custom Selection'
                    });
                    this.newZone.name = '';
                    this.newZone.fee = '';
                    this.showAddZone = false;
                }
            },

            deleteZone(index) {
                this.zones.splice(index, 1);
            }
        }
    }
</script>
@endsection