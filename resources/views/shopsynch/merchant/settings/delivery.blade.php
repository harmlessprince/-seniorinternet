@extends('shopsynch.layouts.main')

@section('title', 'Delivery Settings')

@section('header')
    <div class="flex items-center space-x-3 w-full">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800 tracking-tight flex-1 text-center pr-10">Delivery Settings</h1>
    </div>
@endsection

@section('content')
<div x-data="deliverySettings()" class="space-y-6">

    <!-- Auto Calculation Toggle -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery fees to customer checkout based on their location.</p>
        </div>

        <!-- Custom Toggle Switch -->
        <button type="button" @click="autoCalc = !autoCalc" :class="autoCalc ? 'bg-indigo-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
            <span :class="autoCalc ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Zones List -->
    <div x-show="autoCalc" x-transition class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-gray-900">Delivery Zones</h3>
            <button @click="openModal()" class="text-indigo-600 text-sm font-bold flex items-center space-x-1 hover:text-indigo-800">
                <i class="fa-solid fa-plus"></i>
                <span>Add Zone</span>
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between group">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500 mt-1" x-text="zone.locations.join(', ') || 'All other locations'"></p>
                    </div>
                    <div class="flex items-center space-x-3 text-right">
                        <p class="font-bold text-indigo-600 text-sm">₦ <span x-text="zone.fee"></span></p>
                        <button @click="editZone(index)" class="w-8 h-8 rounded-full bg-gray-50 text-gray-500 flex items-center justify-center hover:bg-gray-100">
                            <i class="fa-solid fa-pen text-xs"></i>
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-500 text-sm">No delivery zones set up yet.</p>
                <button @click="openModal()" class="mt-2 text-indigo-600 font-bold text-sm">Add your first zone</button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="isModalOpen" style="display: none;" class="absolute inset-0 z-40 bg-gray-900/40 backdrop-blur-sm flex flex-col justify-end">
        <div x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             @click.away="closeModal()"
             class="bg-white w-full rounded-t-3xl p-6 shadow-2xl relative h-[80vh] flex flex-col">

            <!-- Drag handle -->
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 shrink-0"></div>

            <div class="flex justify-between items-center mb-6 shrink-0">
                <h2 class="text-xl font-bold text-gray-900" x-text="editingIndex !== null ? 'Edit Zone' : 'New Zone'"></h2>
                <button @click="closeModal()" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Form Area (Scrollable) -->
            <div class="overflow-y-auto flex-grow space-y-5 pr-2 hide-scrollbar">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                    <input x-model="currentZone.name" type="text" placeholder="e.g. Lagos Island" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                            <span class="text-gray-500 font-bold">₦</span>
                        </div>
                        <input x-model="currentZone.fee" type="number" placeholder="0.00" class="w-full pl-10 bg-gray-50 border border-gray-200 text-gray-900 text-lg font-bold rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Locations Covered</label>
                    <p class="text-xs text-gray-500 mb-3">Type a state or LGA and press enter to add.</p>

                    <div class="flex items-center space-x-2 mb-3">
                        <input x-model="newLocation" @keydown.enter.prevent="addLocation()" type="text" placeholder="e.g. Lekki" class="flex-1 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
                        <button @click="addLocation()" class="w-12 h-12 bg-gray-900 text-white rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <template x-for="(loc, i) in currentZone.locations" :key="i">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                <span x-text="loc"></span>
                                <button @click="removeLocation(i)" class="ml-2 text-indigo-400 hover:text-indigo-600 focus:outline-none">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </span>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Modal Action Buttons (Sticky at bottom) -->
            <div class="pt-4 mt-4 border-t border-gray-100 space-y-3 shrink-0">
                <button @click="saveZone()" :disabled="!currentZone.name || !currentZone.fee" :class="{'opacity-50 cursor-not-allowed': !currentZone.name || !currentZone.fee}" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-bold rounded-xl text-lg px-5 py-3.5 text-center transition-all shadow-md active:scale-95">
                    Save Zone
                </button>
                <button x-show="editingIndex !== null" @click="deleteZone()" class="w-full text-red-600 bg-red-50 hover:bg-red-100 font-bold rounded-xl text-base px-5 py-3.5 text-center transition-all">
                    Delete Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalc: true,
            isModalOpen: false,
            editingIndex: null,
            newLocation: '',

            // Mock initial data
            zones: [
                { name: 'Lagos Mainland', fee: '2500', locations: ['Ikeja', 'Yaba', 'Surulere'] },
                { name: 'Lagos Island', fee: '4000', locations: ['Lekki', 'VI', 'Ikoyi'] },
                { name: 'Outside Lagos', fee: '6000', locations: ['Abuja', 'Port Harcourt', 'Ogun'] }
            ],

            currentZone: { name: '', fee: '', locations: [] },

            openModal() {
                this.currentZone = { name: '', fee: '', locations: [] };
                this.editingIndex = null;
                this.isModalOpen = true;
            },

            editZone(index) {
                // Deep copy
                this.currentZone = JSON.parse(JSON.stringify(this.zones[index]));
                this.editingIndex = index;
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
                this.newLocation = '';
            },

            addLocation() {
                const loc = this.newLocation.trim();
                if (loc && !this.currentZone.locations.includes(loc)) {
                    this.currentZone.locations.push(loc);
                }
                this.newLocation = '';
            },

            removeLocation(index) {
                this.currentZone.locations.splice(index, 1);
            },

            saveZone() {
                if (this.editingIndex !== null) {
                    this.zones[this.editingIndex] = this.currentZone;
                } else {
                    this.zones.push(this.currentZone);
                }
                this.closeModal();
            },

            deleteZone() {
                if (this.editingIndex !== null) {
                    this.zones.splice(this.editingIndex, 1);
                }
                this.closeModal();
            }
        }))
    })
</script>
@endsection
