@extends('shopsynch.layout')

@section('content')
<div x-data="deliverySettingsFlow()" class="bg-gray-50 min-h-screen pb-6 relative">
    <!-- Header -->
    <div class="bg-white p-4 border-b border-gray-200 flex items-center shadow-sm sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-lg font-bold">Delivery Settings</h1>
    </div>

    <div class="p-4 space-y-6">
        <!-- Master Toggle -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-800">Auto-Calculate Delivery</h2>
                <p class="text-xs text-gray-500">Add fee automatically at checkout</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalculate = !autoCalculate" :class="{'bg-blue-600': autoCalculate, 'bg-gray-300': !autoCalculate}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                <span :class="{'translate-x-6': autoCalculate, 'translate-x-1': !autoCalculate}" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div>
            <h3 class="text-sm font-bold text-gray-500 mb-3 uppercase">Active Zones</h3>

            <div class="space-y-3" x-show="zones.length > 0">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <h4 class="font-bold text-gray-800" x-text="zone.name"></h4>
                            <p class="text-xs text-gray-500" x-text="zone.locations + ' locations'"></p>
                        </div>
                        <div class="flex items-center">
                            <span class="font-bold text-gray-800 mr-3" x-text="'₦ ' + zone.fee"></span>
                            <button @click="removeZone(index)" class="text-red-500 hover:text-red-700 bg-red-50 p-1 rounded">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="zones.length === 0" class="text-center py-8 bg-white rounded-xl shadow-sm border border-gray-100 border-dashed">
                <p class="text-gray-500 text-sm">No delivery zones configured yet.</p>
            </div>
        </div>

        <!-- Add Zone Button -->
        <button @click="showModal = true" class="w-full bg-blue-50 border border-blue-200 text-blue-700 font-bold py-4 rounded-xl shadow-sm hover:bg-blue-100 transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 bg-black bg-opacity-50" x-cloak>
        <div @click.away="showModal = false" class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl relative"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Add Delivery Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Mainland" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="2500" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
            </div>

            <button @click="saveZone" :disabled="!newZone.name || !newZone.fee" :class="{'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg shadow-md hover:bg-blue-700 transition">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    function deliverySettingsFlow() {
        return {
            autoCalculate: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 12 },
                { name: 'Lagos Island', fee: '4,000', locations: 8 }
            ],
            newZone: {
                name: '',
                fee: ''
            },

            saveZone() {
                if (this.newZone.name && this.newZone.fee) {
                    // Simple formatting for demo
                    const formattedFee = parseFloat(this.newZone.fee).toLocaleString();

                    this.zones.push({
                        name: this.newZone.name,
                        fee: formattedFee,
                        locations: Math.floor(Math.random() * 5) + 1 // mock
                    });

                    this.newZone = { name: '', fee: '' };
                    this.showModal = false;
                }
            },

            removeZone(index) {
                this.zones.splice(index, 1);
            }
        }
    }
</script>
@endsection