@extends('shopsynch.layout')

@section('content')
<!-- Navigation -->
<div class="bg-white px-4 py-3 border-b border-gray-200 flex items-center justify-between">
    <div class="flex items-center">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="font-bold text-lg text-gray-800">Delivery Settings</h1>
    </div>
</div>

<div x-data="deliverySettings()" class="flex-grow p-4 relative pb-24">

    <!-- Automatic Calculation Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-900">Auto Calculation</h3>
            <p class="text-sm text-gray-500">Calculate delivery at checkout</p>
        </div>
        <button
            @click="autoCalc = !autoCalc"
            :class="autoCalc ? 'bg-indigo-600' : 'bg-gray-200'"
            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
        >
            <span :class="autoCalc ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Active Zones</h2>

    <div class="space-y-3">
        <template x-for="(zone, index) in zones" :key="index">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900" x-text="zone.name"></p>
                    <p class="text-sm text-gray-500" x-text="zone.locations + ' Locations'"></p>
                </div>
                <div class="font-bold text-indigo-600" x-text="'₦' + zone.fee"></div>
            </div>
        </template>

        <div x-show="zones.length === 0" class="text-center p-6 bg-gray-50 rounded-xl border border-dashed border-gray-300 text-gray-500">
            No delivery zones created yet.
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900 bg-opacity-50 max-w-md mx-auto">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-sm overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-5 overflow-y-auto">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="3000" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
                </div>

                <div class="mb-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations</label>
                    <p class="text-xs text-gray-500 mb-2">Customers from these areas will be charged this fee.</p>
                    <select multiple class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border h-32">
                        <option>Lekki</option>
                        <option>Victoria Island</option>
                        <option>Ikoyi</option>
                        <option>Ajah</option>
                    </select>
                </div>
            </div>

            <div class="p-4 border-t border-gray-100 bg-gray-50">
                <button @click="saveZone" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-md hover:bg-indigo-700 transition">
                    Save Zone
                </button>
            </div>
        </div>
    </div>

    <!-- FAB -->
    <button @click="showModal = true" class="absolute bottom-6 right-6 bg-indigo-600 text-white rounded-full p-4 shadow-lg hover:bg-indigo-700 transition flex items-center justify-center w-16 h-16 z-10">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('deliverySettings', () => ({
        autoCalc: true,
        showModal: false,
        newZone: { name: '', fee: '' },
        zones: [
            { name: 'Lagos Mainland', fee: '2,500', locations: 12 },
            { name: 'Lagos Island', fee: '4,000', locations: 5 },
            { name: 'Outside Lagos', fee: '6,000', locations: 35 }
        ],

        saveZone() {
            if (this.newZone.name && this.newZone.fee) {
                this.zones.push({
                    name: this.newZone.name,
                    fee: this.newZone.fee.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","),
                    locations: Math.floor(Math.random() * 5) + 1
                });
                this.newZone = { name: '', fee: '' };
                this.showModal = false;
            }
        }
    }))
})
</script>
@endsection
