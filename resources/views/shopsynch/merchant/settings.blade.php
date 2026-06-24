@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settings()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white p-6 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
    </div>

    <!-- Content -->
    <div class="p-4 space-y-6 overflow-y-auto flex-grow">

        <!-- Delivery Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Delivery Zones & Fees</h2>

            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-gray-700 font-medium">Enable Automatic Calculation</span>
                <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-green-500' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                    <span :class="autoDelivery ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
                </button>
            </div>

            <!-- List of Zones -->
            <div class="space-y-3 mt-4">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                        <div>
                            <p class="font-bold text-gray-900 text-sm" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right flex items-center">
                            <p class="font-bold text-green-600 mr-3" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="removeZone(index)" class="text-red-400 hover:text-red-600"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Add Zone Button -->
            <button @click="showModal = true" class="w-full mt-4 bg-gray-100 text-black font-bold py-3 rounded-lg flex items-center justify-center hover:bg-gray-200 transition-colors">
                <i class="fas fa-plus mr-2"></i> Add New Zone
            </button>
        </div>

        <!-- Account Section (Placeholder) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Account</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">Payout Bank</span>
                    <span class="font-bold text-gray-900">GTBank ••••1234</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-600">Business Name</span>
                    <span class="font-bold text-gray-900">Emeka Kicks</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-cog text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" x-cloak class="absolute inset-0 bg-black bg-opacity-50 z-20 flex flex-col justify-end">
        <div @click.outside="showModal = false" class="bg-white rounded-t-3xl p-6 pb-12 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input x-model="newZone.name" type="text" placeholder="e.g. Lagos Mainland"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold">₦</span>
                        </div>
                        <input x-model="newZone.fee" type="number" placeholder="2500"
                            class="w-full border border-gray-300 rounded-lg pl-8 p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none font-medium">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Applies to (Optional)</label>
                    <input x-model="newZone.locations" type="text" placeholder="e.g. Ikeja, Surulere, Yaba"
                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none text-sm">
                </div>
            </div>

            <div class="mt-6">
                <button @click="addZone" :disabled="!newZone.name || !newZone.fee"
                    class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                    Save Zone
                </button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('settings', () => ({
        autoDelivery: true,
        showModal: false,
        zones: [
            { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
            { name: 'Lagos Island', fee: 4000, locations: 'Lekki, VI, Ikoyi' },
            { name: 'Outside Lagos', fee: 6000, locations: 'All other states' }
        ],
        newZone: { name: '', fee: '', locations: '' },

        addZone() {
            if(this.newZone.name && this.newZone.fee) {
                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: this.newZone.locations || 'All'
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
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
