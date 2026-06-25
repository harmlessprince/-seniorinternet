@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="settingsData()">
    <!-- Header -->
    <div class="px-5 py-4 bg-white border-b border-gray-100 flex items-center sticky top-0 z-10">
        <button onclick="window.history.back()" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </button>
        <h1 class="text-lg font-bold text-gray-800">Delivery Settings</h1>
    </div>

    <div class="p-5 flex-1 overflow-y-auto">
        <!-- Main Toggle -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-800">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add fee based on customer's location</p>
            </div>

            <!-- Toggle Switch -->
            <button
                @click="autoDelivery = !autoDelivery"
                :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span
                    :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out">
                </span>
            </button>
        </div>

        <div x-show="autoDelivery" x-transition>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-800">Active Delivery Zones</h3>
            </div>

            <!-- Zone List -->
            <div class="space-y-3 mb-6">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                        <div>
                            <h4 class="font-semibold text-gray-800" x-text="zone.name"></h4>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-blue-600" x-text="'₦' + formatNumber(zone.fee)"></p>
                            <button @click="removeZone(index)" class="text-xs text-red-500 hover:text-red-700 mt-1">Remove</button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 bg-white rounded-lg border border-gray-200 border-dashed">
                    <p class="text-sm text-gray-500">No delivery zones set up yet.</p>
                </div>
            </div>

            <!-- Add Zone Button -->
            <button @click="showModal = true" class="w-full bg-blue-50 text-blue-600 hover:bg-blue-100 border border-blue-200 py-3 rounded-lg font-semibold text-sm transition-colors flex justify-center items-center">
                <i class="fa-solid fa-plus mr-2"></i> Add New Zone
            </button>
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900/50 backdrop-blur-sm" x-transition.opacity>
        <div @click.away="showModal = false" x-show="showModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="bg-white w-full rounded-t-2xl shadow-xl p-6 pb-8 flex flex-col">

            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h2 class="text-xl font-bold text-gray-800 mb-6">Add Delivery Zone</h2>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Mainland" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-medium">₦</span>
                        </div>
                        <input type="text" x-model="newZone.feeInput" @input="formatNewZoneFee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 font-medium" inputmode="numeric">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Coverage Details (Optional)</label>
                    <input type="text" x-model="newZone.locations" placeholder="e.g., Ikeja, Surulere, Yaba" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 text-sm">
                </div>
            </div>

            <div class="flex space-x-3">
                <button @click="showModal = false" class="flex-1 bg-gray-100 text-gray-700 hover:bg-gray-200 py-3.5 rounded-lg font-semibold text-base transition-colors">
                    Cancel
                </button>
                <button
                    @click="addZone"
                    :disabled="!isValidZone"
                    :class="isValidZone ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                    class="flex-1 py-3.5 rounded-lg font-semibold text-base transition-colors">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('settingsData', () => ({
            autoDelivery: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: 4000, locations: 'Lekki, VI, Ikoyi' },
                { name: 'Outside Lagos', fee: 6000, locations: 'All other states' }
            ],
            newZone: {
                name: '',
                feeInput: '',
                fee: 0,
                locations: ''
            },

            get isValidZone() {
                return this.newZone.name.trim().length > 0 && this.newZone.fee > 0;
            },

            formatNumber(num) {
                return num.toLocaleString('en-US');
            },

            formatNewZoneFee() {
                let val = this.newZone.feeInput.replace(/\D/g, '');
                if (val !== '') {
                    this.newZone.fee = parseInt(val);
                    this.newZone.feeInput = this.formatNumber(this.newZone.fee);
                } else {
                    this.newZone.fee = 0;
                    this.newZone.feeInput = '';
                }
            },

            addZone() {
                if (!this.isValidZone) return;

                this.zones.push({
                    name: this.newZone.name,
                    fee: this.newZone.fee,
                    locations: this.newZone.locations || 'Selected areas'
                });

                // Reset
                this.newZone = { name: '', feeInput: '', fee: 0, locations: '' };
                this.showModal = false;
            },

            removeZone(index) {
                this.zones.splice(index, 1);
            }
        }));
    });
</script>
@endsection
