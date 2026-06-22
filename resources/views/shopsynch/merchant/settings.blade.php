@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative bg-gray-50 h-full" x-data="settingsData()">
    <!-- Header -->
    <div class="bg-white p-5 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="mr-4 text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="p-5 flex-grow overflow-y-auto space-y-6">

        <!-- Toggle Automatic Calculation -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer" @click="autoDelivery = !autoDelivery">
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Auto Delivery Calculation</h3>
                <p class="text-xs text-gray-500 max-w-[200px]">Automatically calculate delivery fees at checkout based on zones.</p>
            </div>

            <!-- Custom Toggle -->
            <div :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'" class="w-12 h-6 rounded-full relative transition-colors duration-200 ease-in-out">
                <div :class="autoDelivery ? 'translate-x-6' : 'translate-x-0'" class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-200 ease-in-out shadow-sm"></div>
            </div>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" class="space-y-4 transition-all" style="display: none;">
            <div class="flex justify-between items-end mb-2">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Active Zones</h3>
            </div>

            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="font-bold text-blue-600" x-text="'₦' + zone.fee.toLocaleString()"></span>
                        <button class="text-gray-400 hover:text-red-500" @click="deleteZone(index)"><i class="fas fa-trash-alt"></i></button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8">
                <p class="text-gray-500 text-sm">No delivery zones set up yet.</p>
            </div>
        </div>

    </div>

    <!-- Floating Action Button for Add Zone -->
    <div class="absolute bottom-6 right-6 z-20" x-show="autoDelivery" style="display: none;">
        <button @click="showAddModal = true" class="w-14 h-14 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white text-xl hover:bg-blue-700 transition-colors focus:outline-none focus:ring-4 focus:ring-blue-300">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddModal" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black/40 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl shadow-2xl transform transition-all flex flex-col max-h-[90vh]" @click.away="showAddModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mt-4 mb-2 sm:hidden"></div>

            <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
                <h2 class="text-xl font-bold text-gray-900">Add New Zone</h2>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 text-xl"><i class="fas fa-times"></i></button>
            </div>

            <div class="p-6 overflow-y-auto">
                <form @submit.prevent="saveZone" class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full px-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-lg font-bold">₦</span>
                            </div>
                            <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full pl-10 pr-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select States/LGAs (Optional)</label>
                        <select class="w-full px-4 py-3 text-base border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 appearance-none bg-gray-50">
                            <option value="">Lekki, Victoria Island, Ikoyi...</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Leave blank to apply to anywhere not specified in other zones.</p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition-colors text-lg mt-4">
                        Save Zone
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function settingsData() {
    return {
        autoDelivery: true,
        showAddModal: false,
        zones: [
            { name: 'Lagos Mainland', fee: 2500, locations: 12 },
            { name: 'Lagos Island', fee: 4000, locations: 5 },
            { name: 'Outside Lagos', fee: 6000, locations: 'All other' }
        ],
        newZone: {
            name: '',
            fee: ''
        },

        saveZone() {
            if(this.newZone.name && this.newZone.fee) {
                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: 'Custom'
                });

                this.newZone.name = '';
                this.newZone.fee = '';
                this.showAddModal = false;
            }
        },

        deleteZone(index) {
            this.zones.splice(index, 1);
        }
    }
}
</script>
@endsection
