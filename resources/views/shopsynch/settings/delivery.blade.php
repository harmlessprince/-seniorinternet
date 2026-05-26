@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50 pb-24" x-data="deliverySettings()">
    <!-- Header -->
    <div class="bg-white p-6 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
        <a href="/shopsynch/dashboard" class="mr-4 text-gray-500 hover:text-black transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
    </div>

    <div class="p-4 flex-1 overflow-y-auto">

        <!-- Toggle Auto Calculation -->
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between mb-6">
            <div>
                <p class="font-bold text-gray-800">Auto Calculate Delivery</p>
                <p class="text-xs text-gray-500 mt-1">Add fee based on customer location</p>
            </div>

            <button @click="autoCalcEnabled = !autoCalcEnabled"
                    :class="autoCalcEnabled ? 'bg-green-500' : 'bg-gray-200'"
                    class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                <span aria-hidden="true"
                      :class="autoCalcEnabled ? 'translate-x-5' : 'translate-x-0'"
                      class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 px-1">Active Delivery Zones</h2>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800 text-lg" x-text="zone.name"></p>
                        <p class="text-sm text-gray-500 mt-1" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-lg" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button @click="editZone(index)" class="text-xs font-bold text-gray-400 mt-1 hover:text-black">Edit</button>
                    </div>
                </div>
            </template>
        </div>

    </div>

    <!-- Floating Action Button for Add Zone -->
    <button @click="openModal()" class="absolute bottom-6 right-6 bg-black text-white p-4 rounded-full shadow-lg hover:bg-gray-800 hover:scale-105 transition transform duration-200 flex items-center justify-center z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal"
         class="absolute inset-0 bg-black bg-opacity-50 z-[60] flex items-end justify-center"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform"
             @click.away="closeModal()"
             x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800" x-text="isEditing ? 'Edit Zone' : 'Add New Zone'"></h3>
                <button @click="closeModal()" class="text-gray-400 hover:text-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Zone Name</label>
                <input type="text" x-model="form.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Fee (₦)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-bold">₦</span>
                    <input type="number" x-model="form.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 pl-8 border">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Select Locations (LGAs/States)</label>
                <input type="text" x-model="form.locations" placeholder="e.g. Lekki, Ikoyi, V.I" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
                <p class="text-xs text-gray-500 mt-2">Comma separated if multiple</p>
            </div>

            <button @click="saveZone()" :disabled="!isFormValid" class="w-full bg-black text-white font-bold py-4 px-4 rounded-lg shadow disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-800 transition">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalcEnabled: true,
            showModal: false,
            isEditing: false,
            editIndex: null,

            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: 4000, locations: 'Lekki, Ikoyi, Victoria Island' },
                { name: 'Outside Lagos', fee: 6000, locations: 'Abuja, Port Harcourt, Ibadan' },
            ],

            form: {
                name: '',
                fee: '',
                locations: ''
            },

            get isFormValid() {
                return this.form.name.trim() !== '' && this.form.fee > 0;
            },

            openModal() {
                this.isEditing = false;
                this.form = { name: '', fee: '', locations: '' };
                this.showModal = true;
            },

            editZone(index) {
                this.isEditing = true;
                this.editIndex = index;
                this.form = { ...this.zones[index] };
                this.showModal = true;
            },

            closeModal() {
                this.showModal = false;
            },

            saveZone() {
                if (!this.isFormValid) return;

                if (this.isEditing) {
                    this.zones[this.editIndex] = { ...this.form, fee: Number(this.form.fee) };
                } else {
                    this.zones.push({ ...this.form, fee: Number(this.form.fee) });
                }

                this.closeModal();
            }
        }))
    })
</script>
@endsection
