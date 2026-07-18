@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settingsData()" class="flex flex-col h-full bg-gray-50 flex-grow relative">

    <!-- Header -->
    <header class="pt-10 pb-4 px-6 bg-white shadow-sm relative z-10 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-800 hover:text-black">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-800">Delivery Settings</h1>
        </div>
    </header>

    <!-- Main Content Area -->
    <div class="px-6 py-6 flex-grow overflow-y-auto pb-32">

        <!-- Toggle Switch -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add fee automatically at checkout</p>
            </div>

            <button @click="autoCalc = !autoCalc" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" :class="autoCalc ? 'bg-primary' : 'bg-gray-200'">
                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform" :class="autoCalc ? 'translate-x-6' : 'translate-x-1'"></span>
            </button>
        </div>

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800">Active Delivery Zones</h3>
        </div>

        <!-- Zones List -->
        <div class="space-y-4">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-gray-800 text-sm" x-text="zone.name"></p>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' Locations'"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="font-bold text-gray-800 mr-4">₦<span x-text="zone.fee"></span></p>
                        <button @click="editZone(index)" class="w-8 h-8 rounded-full bg-gray-50 text-gray-500 flex items-center justify-center hover:bg-gray-100">
                            <i class="fas fa-pen text-xs"></i>
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 text-sm border-2 border-dashed border-gray-200 rounded-2xl">
                No delivery zones set up yet.
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-30">
        <button @click="openZoneModal()" class="w-full bg-gray-900 text-white rounded-2xl py-4 px-6 shadow-xl shadow-black/20 flex items-center justify-center space-x-2 transform transition active:scale-95 hover:bg-black">
            <i class="fas fa-plus text-sm"></i>
            <span class="font-bold">Add New Zone</span>
        </button>
    </div>

    <!-- Zone Form Modal -->
    <div x-show="isModalOpen"
         class="absolute inset-0 z-40 bg-black/50 backdrop-blur-sm transition-opacity"
         x-transition.opacity
         style="display: none;">

        <!-- Drawer content -->
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl transform transition-transform"
             x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="closeModal()">

            <!-- Drag handle -->
            <div class="w-full flex justify-center pt-4 pb-2" @click="closeModal()">
                <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
            </div>

            <div class="px-6 pb-8 pt-2">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-800" x-text="editingIndex === null ? 'Add Delivery Zone' : 'Edit Zone'"></h2>
                    <button @click="closeModal()" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form @submit.prevent="saveZone">
                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                            <input type="text" x-model="currentZone.name" placeholder="e.g. Lagos Island" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-gray-500 font-bold">₦</span>
                                </div>
                                <input type="number" x-model="currentZone.fee" placeholder="0.00" required min="0" class="block w-full pl-8 rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 border">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Applies To</label>
                            <select class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3 px-4 bg-gray-50 text-gray-700 appearance-none border">
                                <option>Lagos State (All LGAs)</option>
                                <option>Select specific LGAs...</option>
                                <option>Entire Nigeria</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-8 flex space-x-3">
                        <button type="button" x-show="editingIndex !== null" @click="deleteZone" class="w-1/3 bg-red-50 text-red-600 font-bold py-4 px-4 rounded-xl hover:bg-red-100 transition-all">
                            Delete
                        </button>
                        <button type="submit" :disabled="!isFormValid()" :class="{ 'opacity-50 cursor-not-allowed': !isFormValid() }" class="flex-grow bg-primary hover:bg-primary_dark text-white font-bold py-4 px-4 rounded-xl shadow-lg shadow-primary/30 transition-all transform active:scale-95">
                            Save Zone
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</div>

<script>
    function settingsData() {
        return {
            autoCalc: true,
            isModalOpen: false,
            editingIndex: null,
            zones: [
                { name: 'Lagos Mainland', fee: '2500', locations: 12 },
                { name: 'Lagos Island', fee: '4000', locations: 5 },
                { name: 'Outside Lagos', fee: '6000', locations: 35 }
            ],
            currentZone: { name: '', fee: '' },

            openZoneModal() {
                this.editingIndex = null;
                this.currentZone = { name: '', fee: '' };
                this.isModalOpen = true;
            },

            editZone(index) {
                this.editingIndex = index;
                this.currentZone = { ...this.zones[index] };
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
            },

            isFormValid() {
                return this.currentZone.name.trim() !== '' && this.currentZone.fee !== '';
            },

            saveZone() {
                if (this.isFormValid()) {
                    if (this.editingIndex !== null) {
                        this.zones[this.editingIndex] = { ...this.currentZone, locations: this.zones[this.editingIndex].locations };
                    } else {
                        this.zones.push({ ...this.currentZone, locations: 1 });
                    }
                    this.closeModal();
                }
            },

            deleteZone() {
                if (this.editingIndex !== null) {
                    this.zones.splice(this.editingIndex, 1);
                    this.closeModal();
                }
            }
        }
    }
</script>
@endsection
