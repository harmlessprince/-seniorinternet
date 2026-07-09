@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-arrow-left text-xl"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Settings</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="p-4" x-data="settingsData()">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Delivery Zones</h2>
        <p class="text-gray-500 text-sm">Set up your delivery fees so customers are charged automatically at checkout.</p>
    </div>

    <!-- Toggle Automatic Calculation -->
    <div class="flex items-center justify-between bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-6">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500">Charge based on zones below</p>
        </div>
        <!-- Toggle Switch -->
        <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
            <input type="checkbox" name="toggle" id="toggle" x-model="autoCalculate" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-transform duration-200 ease-in-out" :class="{'translate-x-6 border-blue-600': autoCalculate, 'translate-x-0 border-gray-300': !autoCalculate}"/>
            <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-200 ease-in-out" :class="{'bg-blue-600': autoCalculate, 'bg-gray-300': !autoCalculate}"></label>
        </div>
    </div>

    <!-- Active Zones List -->
    <h3 class="font-bold text-gray-800 mb-3 uppercase text-sm tracking-wider">Active Zones</h3>
    <div class="space-y-3 mb-24">
        <template x-for="(zone, index) in zones" :key="index">
            <div class="flex justify-between items-center bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg" x-text="zone.name"></h4>
                    <p class="text-sm text-gray-500" x-text="zone.locations + ' Locations'"></p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-green-600 block text-lg" x-text="'₦' + zone.fee.toLocaleString()"></span>
                    <button @click="editZone(index)" class="text-blue-600 text-sm mt-1 hover:underline">Edit</button>
                </div>
            </div>
        </template>

        <div x-show="zones.length === 0" class="text-center py-8">
            <p class="text-gray-500">No delivery zones configured.</p>
        </div>
    </div>

    <!-- FAB for adding zone -->
    <button @click="openModal()" class="absolute bottom-6 right-6 bg-blue-600 text-white rounded-full p-4 shadow-lg hover:bg-blue-700 transition duration-200 z-30 flex items-center justify-center">
        <i class="fa-solid fa-plus text-2xl"></i>
    </button>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex flex-col justify-end bg-black bg-opacity-50 transition-opacity" style="display: none;">
        <div class="bg-white rounded-t-3xl p-6 w-full shadow-2xl transform transition-transform" @click.stop>
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900" x-text="editingIndex === null ? 'Add New Zone' : 'Edit Zone'"></h3>
                <button @click="closeModal" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times text-xl"></i></button>
            </div>

            <form @submit.prevent="saveZone">
                <!-- Zone Name -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="zoneName">Zone Name</label>
                    <input x-model="currentZone.name" type="text" id="zoneName" placeholder="e.g., Lagos Mainland" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50" required>
                </div>

                <!-- Delivery Fee -->
                <div class="mb-4 relative">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="zoneFee">Delivery Fee</label>
                    <span class="absolute left-4 bottom-3 text-gray-500 text-lg font-bold">₦</span>
                    <input x-model="currentZone.fee" type="number" id="zoneFee" placeholder="2500" class="appearance-none border border-gray-300 rounded-lg w-full py-3 pl-10 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50" required>
                </div>

                <!-- Locations (Simplified for MVP) -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Number of Locations Covered</label>
                    <input x-model="currentZone.locations" type="number" min="1" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">
                    <p class="text-xs text-gray-500 mt-1">Advanced mapping coming soon.</p>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg">
                    Save Zone
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function settingsData() {
    return {
        autoCalculate: true,
        showModal: false,
        editingIndex: null,
        zones: [
            { name: 'Lagos Mainland', fee: 2500, locations: 15 },
            { name: 'Lagos Island', fee: 4000, locations: 5 },
            { name: 'Outside Lagos', fee: 6000, locations: 36 }
        ],
        currentZone: { name: '', fee: '', locations: 1 },

        openModal() {
            this.editingIndex = null;
            this.currentZone = { name: '', fee: '', locations: 1 };
            this.showModal = true;
        },

        editZone(index) {
            this.editingIndex = index;
            // Create a copy to edit
            this.currentZone = { ...this.zones[index] };
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
        },

        saveZone() {
            if (this.currentZone.name && this.currentZone.fee) {
                if (this.editingIndex !== null) {
                    this.zones[this.editingIndex] = { ...this.currentZone, fee: Number(this.currentZone.fee) };
                } else {
                    this.zones.push({ ...this.currentZone, fee: Number(this.currentZone.fee) });
                }
                this.closeModal();
            }
        }
    }
}
</script>

<style>
/* Custom Toggle Switch Styles */
.toggle-checkbox:checked {
  right: 0;
  border-color: #2563eb; /* blue-600 */
}
.toggle-checkbox:checked + .toggle-label {
  background-color: #2563eb; /* blue-600 */
}
.toggle-checkbox {
    right: 0;
    z-index: 1;
}
.toggle-label {
    width: 3rem;
}
</style>
@endsection
