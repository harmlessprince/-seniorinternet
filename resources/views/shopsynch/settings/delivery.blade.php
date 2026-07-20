@extends('shopsynch.layout')

@section('title', 'Delivery Settings - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto" x-data="deliverySettings()">
    <!-- Header -->
    <div class="flex items-center mt-6 mb-6">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="text-gray-500 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </button>
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Toggle Auto Calculation -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-8">
        <div>
            <h3 class="text-sm font-bold text-gray-900">Auto Delivery Calculation</h3>
            <p class="text-xs text-gray-500">Add fee to customer total based on location</p>
        </div>
        <button
            @click="autoCalc = !autoCalc"
            :class="{'bg-blue-600': autoCalc, 'bg-gray-200': !autoCalc}"
            class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none">
            <span
                :class="{'translate-x-5': autoCalc, 'translate-x-0': !autoCalc}"
                class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
        </button>
    </div>

    <!-- Active Zones -->
    <div class="flex-grow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Delivery Zones</h2>
        </div>

        <div class="space-y-3 pb-32">
            <!-- Zone Item -->
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900" x-text="zone.name"></h3>
                        <p class="text-xs text-gray-500" x-text="zone.details"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="text-sm font-bold text-gray-900 mr-3" x-text="formatCurrency(zone.fee)"></p>
                        <button class="text-gray-400 hover:text-red-500">
                            <i class="far fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Add Zone Button (Sticky Bottom) -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-10">
        <button
            @click="showModal = true"
            class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-lg text-base font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors">
            <i class="fas fa-plus mr-2"></i> Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showModal = false"></div>

            <!-- Modal Panel -->
            <div x-show="showModal" x-transition class="inline-block align-bottom bg-white rounded-t-2xl sm:rounded-lg text-left overflow-hidden shadow-xl transform transition-all w-full max-w-md sm:my-8 sm:align-middle p-6">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Add Delivery Zone</h3>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">₦</span>
                            </div>
                            <input type="number" x-model="newZone.fee" placeholder="0.00" class="block w-full pl-8 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Locations <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="text" x-model="newZone.details" placeholder="e.g., Lekki, Ikoyi, V.I" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
                    </div>
                </div>

                <div class="mt-6">
                    <button
                        @click="addZone"
                        :disabled="!newZone.name || !newZone.fee"
                        :class="{'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee}"
                        class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-3 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 focus:outline-none">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function deliverySettings() {
        return {
            autoCalc: true,
            showModal: false,
            newZone: { name: '', fee: '', details: '' },
            zones: [
                { name: 'Lagos Mainland', fee: 2500, details: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: 4000, details: 'Lekki, VI, Ikoyi' },
                { name: 'Outside Lagos', fee: 6000, details: 'Other States' }
            ],

            formatCurrency(amount) {
                return '₦' + Number(amount).toLocaleString();
            },

            addZone() {
                if (this.newZone.name && this.newZone.fee) {
                    this.zones.push({
                        name: this.newZone.name,
                        fee: this.newZone.fee,
                        details: this.newZone.details || 'All areas'
                    });
                    this.newZone = { name: '', fee: '', details: '' };
                    this.showModal = false;
                }
            }
        }
    }
</script>
@endsection