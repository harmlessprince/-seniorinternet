@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settings()" class="flex-grow flex flex-col bg-gray-50 h-screen overflow-hidden">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center justify-between z-10 sticky top-0 shrink-0">
        <div class="flex items-center space-x-4">
            <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-gray-900">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-lg font-bold text-gray-900">Delivery Settings</h1>
        </div>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow overflow-y-auto p-4 pb-24 space-y-6">

        <!-- Toggle Automatic Calculation -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add delivery fees directly to customer totals.</p>
            </div>

            <!-- Custom Toggle -->
            <button
                @click="autoCalculate = !autoCalculate"
                :class="autoCalculate ? 'bg-primary' : 'bg-gray-300'"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span
                    :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalculate" x-transition class="space-y-4">
            <div class="flex justify-between items-end px-1">
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider">Active Delivery Zones</h2>
                <span class="text-xs text-gray-500 font-medium" x-text="zones.length + ' zones'"></span>
            </div>

            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center group hover:border-gray-300 transition-colors">
                    <div>
                        <h3 class="font-bold text-gray-900" x-text="zone.name"></h3>
                        <p class="text-xs text-gray-500 mt-1"><i class="fas fa-map-marker-alt mr-1"></i> Applies to <span x-text="zone.locations || 'All selected areas'"></span></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button @click="removeZone(index)" class="text-xs text-red-500 hover:text-red-700 mt-2 font-medium"><i class="far fa-trash-alt mr-1"></i>Remove</button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 bg-white rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-500 text-sm">No delivery zones configured.</p>
            </div>
        </div>
    </div>

    <!-- Add Zone FAB / Button -->
    <div x-show="autoCalculate" class="absolute bottom-6 w-full px-6 z-20">
        <button @click="showAddModal = true" class="w-full bg-dark hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
            <i class="fas fa-plus mr-2"></i> Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddModal" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black/50" style="display: none;">
        <div
            @click.away="showAddModal = false"
            x-show="showAddModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4"
            class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-xl p-6 shadow-2xl relative flex flex-col max-h-[90vh]">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
            </div>

            <div class="space-y-4 overflow-y-auto no-scrollbar pb-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 font-semibold">₦</span>
                        <input type="number" x-model="newZone.fee" placeholder="0.00" class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-8 pr-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Coverage Area Description</label>
                    <input type="text" x-model="newZone.locations" placeholder="e.g. Lekki, VI, Ikoyi" class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                    <p class="text-[10px] text-gray-400 mt-1">Optional. Just for your reference.</p>
                </div>

                <button
                    @click="addZone"
                    :disabled="!isModalReady"
                    :class="!isModalReady ? 'bg-gray-300 cursor-not-allowed' : 'bg-primary hover:bg-emerald-600 shadow-md'"
                    class="w-full text-white font-bold py-4 rounded-xl text-lg mt-4 transition-colors">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function settings() {
        return {
            autoCalculate: true,
            showAddModal: false,
            zones: [
                { name: 'Lagos Island', fee: 2500, locations: 'Lekki, VI, Ikoyi' },
                { name: 'Lagos Mainland', fee: 3500, locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Outside Lagos', fee: 6000, locations: 'Other States' }
            ],
            newZone: {
                name: '',
                fee: '',
                locations: ''
            },

            get isModalReady() {
                return this.newZone.name.trim() !== '' && this.newZone.fee > 0;
            },

            addZone() {
                if (!this.isModalReady) return;

                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: this.newZone.locations
                });

                this.newZone = { name: '', fee: '', locations: '' };
                this.showAddModal = false;
            },

            removeZone(index) {
                if(confirm('Are you sure you want to remove this delivery zone?')) {
                    this.zones.splice(index, 1);
                }
            }
        }
    }
</script>
@endsection
