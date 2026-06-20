@extends('shopsynch.layout')

@section('title', 'Delivery Settings - ShopSynch')

@section('content')
<div x-data="deliverySettings()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200">
        <div class="flex items-center space-x-3 mb-2">
            <a href="/shopsynch/dashboard" class="text-gray-500 hover:text-gray-900">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        </div>
        <p class="text-sm text-gray-500 ml-8">Manage where you deliver and how much it costs.</p>
    </div>

    <!-- Main Content -->
    <div class="p-4 flex-grow overflow-y-auto no-scrollbar space-y-6">

        <!-- Toggle Setting -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Automatically add fee to customer's total at checkout.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalcEnabled = !autoCalcEnabled" :class="autoCalcEnabled ? 'bg-indigo-600' : 'bg-gray-200'" class="relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <span aria-hidden="true" :class="autoCalcEnabled ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Active Zones</h3>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div class="flex items-center space-x-3">
                            <div class="h-10 w-10 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-900" x-text="zone.name"></p>
                                <p class="text-xs text-gray-500" x-text="zone.locations + ' locations'"></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <p class="text-sm font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="editZone(index)" class="text-gray-400 hover:text-indigo-600 transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 text-gray-500 bg-white border border-gray-100 border-dashed rounded-xl">
                    <p class="text-sm">No delivery zones set up yet.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <button @click="openZoneModal()" class="absolute bottom-6 right-6 h-16 w-16 bg-indigo-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-indigo-700 transition transform hover:scale-105 z-10">
        <i class="fas fa-plus text-2xl"></i>
    </button>

    <!-- Add/Edit Zone Modal -->
    <div x-show="isModalOpen"
         style="display: none;"
         class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900 bg-opacity-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl shadow-xl overflow-hidden flex flex-col transform transition-transform"
             @click.away="closeZoneModal()"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <!-- Handle indicator -->
            <div class="w-full flex justify-center py-3" @click="closeZoneModal()">
                <div class="h-1.5 w-12 bg-gray-300 rounded-full"></div>
            </div>

            <div class="px-6 pb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-6" x-text="editingIndex !== null ? 'Edit Zone' : 'Add New Zone'"></h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="currentZone.name" placeholder="e.g., Lagos Mainland" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <input type="number" x-model="currentZone.fee" placeholder="2500" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State (Applies to all LGAs)</label>
                        <div class="relative">
                            <select x-model="currentZone.state" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md border shadow-sm appearance-none bg-white">
                                <option value="">Select a State</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Abuja">Abuja</option>
                                <option value="Ogun">Ogun</option>
                                <option value="Oyo">Oyo</option>
                                <option value="Rivers">Rivers</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-gray-200 flex space-x-3">
                    <button @click="saveZone" :disabled="!isZoneValid" class="flex-1 flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition-colors">
                        Save Zone
                    </button>
                    <button x-show="editingIndex !== null" @click="deleteZone" class="flex-none flex justify-center py-3 px-4 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none transition-colors">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalcEnabled: true,
            isModalOpen: false,
            editingIndex: null,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, state: 'Lagos', locations: 12 },
                { name: 'Lagos Island', fee: 4000, state: 'Lagos', locations: 8 },
                { name: 'Abuja Central', fee: 5000, state: 'Abuja', locations: 6 }
            ],
            currentZone: { name: '', fee: '', state: '' },

            get isZoneValid() {
                return this.currentZone.name.trim() !== '' && this.currentZone.fee !== '' && this.currentZone.state !== '';
            },

            openZoneModal() {
                this.editingIndex = null;
                this.currentZone = { name: '', fee: '', state: '' };
                this.isModalOpen = true;
            },

            editZone(index) {
                this.editingIndex = index;
                // Clone the object so we don't mutate the list directly until saved
                this.currentZone = { ...this.zones[index] };
                this.isModalOpen = true;
            },

            closeZoneModal() {
                this.isModalOpen = false;
            },

            saveZone() {
                if(this.isZoneValid) {
                    const zoneData = {
                        name: this.currentZone.name,
                        fee: Number(this.currentZone.fee),
                        state: this.currentZone.state,
                        locations: this.editingIndex !== null ? this.zones[this.editingIndex].locations : Math.floor(Math.random() * 10) + 1 // mock locations count
                    };

                    if (this.editingIndex !== null) {
                        this.zones[this.editingIndex] = zoneData;
                    } else {
                        this.zones.push(zoneData);
                    }
                    this.closeZoneModal();
                }
            },

            deleteZone() {
                if (this.editingIndex !== null) {
                    this.zones.splice(this.editingIndex, 1);
                    this.closeZoneModal();
                }
            }
        }));
    });
</script>
@endsection