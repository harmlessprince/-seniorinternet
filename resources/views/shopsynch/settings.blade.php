@extends('shopsynch.layout')

@section('title', 'Settings - ShopSynch')

@section('content')
<div class="p-6 pb-24" x-data="settingsFlow()">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage where and how you deliver</p>
    </div>

    <!-- Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-8">
        <div>
            <p class="font-bold text-gray-900">Auto-Calculate Delivery</p>
            <p class="text-xs text-gray-500 mt-1">Add fees to customer checkout</p>
        </div>
        <button @click="autoCalc = !autoCalc" :class="{'bg-blue-600': autoCalc, 'bg-gray-200': !autoCalc}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
            <span aria-hidden="true" :class="{'translate-x-5': autoCalc, 'translate-x-0': !autoCalc}" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Active Zones -->
    <div x-show="autoCalc" x-transition.opacity>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Active Zones</h2>
            <button @click="openModal = true" class="text-blue-600 text-sm font-medium hover:text-blue-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add Zone
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-medium text-gray-900" x-text="zone.name"></p>
                        <p class="text-xs text-gray-500" x-text="zone.locations || 'All locations'"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="font-bold text-gray-900 mr-4" x-text="'₦' + zone.fee"></p>
                        <button @click="removeZone(index)" class="text-red-500 hover:text-red-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="zones.length === 0">
                <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500 text-sm">No delivery zones added yet.</p>
                </div>
            </template>
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="openModal" x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-40 flex flex-col justify-end max-w-md mx-auto" x-transition.opacity>
        <div class="bg-white rounded-t-3xl p-6 pb-10 w-full relative"
             x-show="openModal"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="closeModal()">

            <button @click="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <h3 class="text-xl font-bold text-gray-900 mb-6">Add Delivery Zone</h3>

            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specific Locations (Optional)</label>
                    <input type="text" x-model="newZone.locations" placeholder="e.g. Lekki, Ikoyi, V.I" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                    <p class="text-xs text-gray-500 mt-1">Comma separated list of LGAs or States</p>
                </div>

                <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" class="w-full mt-4 bg-blue-600 text-white font-semibold py-3 rounded-xl shadow-sm hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function settingsFlow() {
    return {
        autoCalc: true,
        openModal: false,
        zones: [
            { name: 'Lagos Mainland', fee: '2,500', locations: 'Ikeja, Surulere, Yaba' },
            { name: 'Lagos Island', fee: '4,000', locations: 'Lekki, Ikoyi, Victoria Island' },
            { name: 'Outside Lagos', fee: '6,000', locations: 'Other States' }
        ],
        newZone: { name: '', fee: '', locations: '' },
        closeModal() {
            this.openModal = false;
            this.newZone = { name: '', fee: '', locations: '' };
        },
        saveZone() {
            if (this.newZone.name && this.newZone.fee) {
                // Add comma formatting roughly
                let formattedFee = Number(this.newZone.fee).toLocaleString();
                this.zones.push({
                    name: this.newZone.name,
                    fee: formattedFee,
                    locations: this.newZone.locations
                });
                this.closeModal();
            }
        },
        removeZone(index) {
            this.zones.splice(index, 1);
        }
    }
}
</script>
@endsection
