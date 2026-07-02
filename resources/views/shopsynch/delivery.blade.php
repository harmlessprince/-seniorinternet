@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<div x-data="deliverySettings()" class="h-full flex flex-col bg-gray-50 pb-20 relative">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center justify-between border-b border-gray-200 sticky top-0 z-20">
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Content -->
    <div class="p-6 overflow-y-auto flex-grow space-y-6">

        <!-- Auto Calc Toggle -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">Auto-Calculate Delivery</h3>
                <p class="text-sm text-gray-500">Add fee to checkout based on location.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalc = !autoCalc" :class="{'bg-green-500': autoCalc, 'bg-gray-200': !autoCalc}" class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span :class="{'translate-x-5': autoCalc, 'translate-x-0': !autoCalc}" class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalc" x-transition.opacity class="space-y-4">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Active Delivery Zones</h2>

            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <span class="font-bold text-gray-900 bg-gray-100 px-3 py-1.5 rounded-lg" x-text="'₦' + zone.fee.toLocaleString()"></span>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 text-gray-500">
                <p>No delivery zones defined yet.</p>
            </div>
        </div>
    </div>

    <!-- FAB for adding new zone -->
    <button x-show="autoCalc" @click="showAddModal = true" class="absolute bottom-24 right-6 w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 active:scale-95 transition-transform z-30">
        <i class="fa-solid fa-plus text-xl"></i>
    </button>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-50">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-xs font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-xs font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center p-2 text-blue-600">
            <i class="fa-solid fa-truck text-xl mb-1"></i>
            <span class="text-xs font-medium">Delivery</span>
        </a>
    </div>

    <!-- Add Zone Drawer/Modal -->
    <div x-show="showAddModal" class="absolute inset-0 z-[60] flex items-end justify-center bg-gray-900/60 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl p-6 pb-safe relative" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" @click.away="showAddModal = false">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-times text-xl"></i>
                </button>
            </div>

            <div class="space-y-5 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="4000" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium">
                </div>
            </div>

            <button @click="addZone" :disabled="!newZoneName || !newZoneFee" :class="{'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all text-lg">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalc: true,
            showAddModal: false,
            newZoneName: '',
            newZoneFee: '',
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 12 },
                { name: 'Lagos Island', fee: 4000, locations: 5 },
                { name: 'Outside Lagos', fee: 6000, locations: 35 }
            ],

            addZone() {
                if (this.newZoneName && this.newZoneFee) {
                    this.zones.push({
                        name: this.newZoneName,
                        fee: parseInt(this.newZoneFee),
                        locations: 0 // Default mock
                    });
                    this.newZoneName = '';
                    this.newZoneFee = '';
                    this.showAddModal = false;
                }
            }
        }));
    });
</script>
@endsection
