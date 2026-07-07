@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
    </div>
@endsection

@section('content')
<div x-data="{
        autoCalculate: true,
        showAddModal: false,
        newZoneName: '',
        newZoneFee: '',
        zones: [
            { id: 1, name: 'Lagos Mainland', fee: '2,500' },
            { id: 2, name: 'Lagos Island', fee: '3,000' },
            { id: 3, name: 'Outside Lagos (South West)', fee: '5,000' }
        ],

        formatFee() {
            let val = this.newZoneFee.replace(/\D/g, '');
            if(val) {
                this.newZoneFee = parseInt(val).toLocaleString('en-NG');
            }
        },

        saveZone() {
            if(this.newZoneName && this.newZoneFee) {
                this.zones.push({
                    id: Date.now(),
                    name: this.newZoneName,
                    fee: this.newZoneFee
                });
                this.newZoneName = '';
                this.newZoneFee = '';
                this.showAddModal = false;
            }
        },

        deleteZone(id) {
            this.zones = this.zones.filter(z => z.id !== id);
        }
    }" class="space-y-6">

    <!-- Global Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Add delivery fees to customer checkout automatically.</p>
        </div>
        <!-- Toggle Switch -->
        <div @click="autoCalculate = !autoCalculate" :class="{'bg-primary': autoCalculate, 'bg-gray-300': !autoCalculate}" class="w-14 h-8 flex items-center rounded-full p-1 cursor-pointer transition-colors duration-300 ease-in-out">
            <div :class="{'translate-x-6': autoCalculate}" class="bg-white w-6 h-6 rounded-full shadow-md transform transition-transform duration-300 ease-in-out"></div>
        </div>
    </div>

    <!-- Zones List -->
    <div x-show="autoCalculate" x-transition class="space-y-4">
        <h3 class="font-bold text-gray-800 px-1">Active Zones</h3>

        <template x-if="zones.length === 0">
            <div class="text-center py-8 bg-gray-50 border border-dashed border-gray-300 rounded-xl">
                <p class="text-gray-500 text-sm">No delivery zones added yet.</p>
            </div>
        </template>

        <div class="space-y-3">
            <template x-for="zone in zones" :key="zone.id">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-sm font-semibold text-primary mt-1">₦<span x-text="zone.fee"></span></p>
                    </div>
                    <button @click="deleteZone(zone.id)" class="w-8 h-8 rounded-full bg-red-50 text-red-500 flex items-center justify-center hover:bg-red-100 transition">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                    </button>
                </div>
            </template>
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4">
        <!-- Backdrop -->
        <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>

        <!-- Panel -->
        <div x-show="showAddModal"
             x-transition:enter="transform transition ease-in-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transform transition ease-in-out duration-300"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-md mx-auto p-6 shadow-xl relative z-10">

            <div class="flex justify-between items-center mb-5">
                <h3 class="text-lg font-bold text-gray-900">Add New Zone</h3>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <form @submit.prevent="saveZone" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Island, Outside Lagos" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-bold">₦</span>
                        <input type="text" x-model="newZoneFee" @input="formatFee" placeholder="0" class="w-full pl-8 border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50 font-bold" required>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" :disabled="!newZoneName || !newZoneFee" :class="{'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee}" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button x-show="autoCalculate" @click="showAddModal = true" class="absolute bottom-6 right-6 w-14 h-14 bg-gray-900 text-white rounded-full shadow-lg flex items-center justify-center text-xl hover:bg-black transition transform hover:scale-105 z-40">
        <i class="fa-solid fa-plus"></i>
    </button>

</div>
@endsection
