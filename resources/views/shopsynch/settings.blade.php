@extends('shopsynch.layouts.app')

@section('content')
<div x-data="settings()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Content -->
    <div class="px-6 py-6 flex-grow overflow-y-auto">

        <!-- Toggle Automatic Calculation -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-8">
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1 w-4/5">Automatically add delivery fee to customer checkout based on their location.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalculate = !autoCalculate" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span aria-hidden="true" :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <div x-show="autoCalculate" x-transition.opacity>
            <h3 class="text-lg font-bold text-gray-800 mb-4">Active Zones</h3>

            <div class="space-y-3">
                <template x-for="zone in zones" :key="zone.id">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="bg-blue-50 text-blue-600 h-10 w-10 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800 text-sm" x-text="zone.name"></p>
                                <p class="text-xs text-gray-500" x-text="zone.locations + ' locations'"></p>
                            </div>
                        </div>
                        <div class="text-right flex items-center">
                            <p class="font-bold text-gray-900 text-sm mr-3" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="deleteZone(zone.id)" class="text-gray-400 hover:text-red-500 transition-colors">
                                <i class="fas fa-trash-alt text-sm"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-10">
                    <p class="text-gray-500 text-sm">No delivery zones added yet.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Zone FAB -->
    <div x-show="autoCalculate" class="absolute bottom-24 right-6 z-10">
        <button @click="openModal()" class="bg-blue-600 text-white rounded-full h-16 w-16 shadow-lg shadow-blue-500/50 flex items-center justify-center hover:bg-blue-700 transition-transform transform active:scale-95">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center text-xs text-gray-500 z-0">
        <button @click="window.location.href = '{{ route('shopsynch.dashboard') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </button>
        <button @click="window.location.href = '{{ route('shopsynch.orders') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </button>
        <button class="flex flex-col items-center text-blue-600">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </button>
    </div>

    <!-- Add Zone Modal Drawer -->
    <div x-show="isModalOpen" x-cloak class="absolute inset-0 z-50 flex flex-col justify-end">
        <div x-show="isModalOpen" x-transition.opacity @click="closeModal()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="bg-white w-full rounded-t-3xl p-6 relative z-10 shadow-2xl h-[80%] flex flex-col">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h3 class="text-xl font-bold text-gray-900 mb-6">Add Delivery Zone</h3>

            <div class="flex-grow overflow-y-auto space-y-5">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                </div>

                <!-- Select States (Simplified multi-select mock) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Locations (Advanced)</label>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 max-h-40 overflow-y-auto space-y-2">
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" value="Lagos" x-model="newZone.selectedStates" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Lagos State</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" value="Ogun" x-model="newZone.selectedStates" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Ogun State</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" value="Oyo" x-model="newZone.selectedStates" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Oyo State</span>
                        </label>
                        <label class="flex items-center space-x-3">
                            <input type="checkbox" value="Abuja" x-model="newZone.selectedStates" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <span class="text-sm text-gray-700">Abuja (FCT)</span>
                        </label>
                    </div>
                    <p class="text-xs text-gray-500 mt-2"><i class="fas fa-info-circle"></i> Select specific states or leave empty to apply to 'Everywhere else'.</p>
                </div>
            </div>

            <!-- Action Button -->
            <div class="pt-4 border-t border-gray-100 mt-4">
                <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" :class="(!newZone.name || !newZone.fee) ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-md'" class="w-full text-white font-bold rounded-lg text-lg px-5 py-4 text-center transition-colors">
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
            isModalOpen: false,
            zones: [
                { id: 1, name: 'Lagos Mainland', fee: 2500, locations: 1 },
                { id: 2, name: 'Lagos Island', fee: 4000, locations: 1 },
                { id: 3, name: 'Outside Lagos', fee: 6000, locations: 35 }
            ],
            newZone: {
                name: '',
                fee: '',
                selectedStates: []
            },

            openModal() {
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
                this.newZone = { name: '', fee: '', selectedStates: [] };
            },

            saveZone() {
                if(this.newZone.name && this.newZone.fee) {
                    this.zones.push({
                        id: Date.now(),
                        name: this.newZone.name,
                        fee: parseInt(this.newZone.fee),
                        locations: this.newZone.selectedStates.length > 0 ? this.newZone.selectedStates.length : 'All remaining'
                    });
                    this.closeModal();
                }
            },

            deleteZone(id) {
                this.zones = this.zones.filter(z => z.id !== id);
            }
        }
    }
</script>
@endsection