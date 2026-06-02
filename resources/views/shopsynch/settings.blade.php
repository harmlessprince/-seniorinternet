@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('header')
<header class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-200 sticky top-0 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="mr-3 p-2 bg-gray-100 rounded-full hover:bg-gray-200">
        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="font-bold text-xl">Delivery Settings</h1>
</header>
@endsection

@section('content')
<div x-data="settingsFlow()" class="relative h-full">

    <div class="p-6">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-200 mb-6 flex justify-between items-center cursor-pointer" @click="autoDelivery = !autoDelivery">
            <div>
                <p class="font-bold text-gray-900">Auto Delivery Calculation</p>
                <p class="text-sm text-gray-500 mt-1">Charge customers based on zones</p>
            </div>
            <!-- Toggle Switch -->
            <div class="relative w-12 h-7 transition duration-200 ease-linear rounded-full" :class="autoDelivery ? 'bg-primary' : 'bg-gray-300'">
                <div class="absolute left-1 top-1 bg-white w-5 h-5 rounded-full transition-transform duration-200 ease-linear transform" :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"></div>
            </div>
        </div>

        <h3 class="text-lg font-bold text-gray-800 mb-4">Active Zones</h3>

        <!-- Zone List -->
        <div class="space-y-4 mb-20">
            <!-- Mock Zones -->
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900 text-lg" x-text="zone.name"></p>
                        <p class="text-xs text-gray-500 mt-1" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-primary text-lg" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button class="text-xs text-secondary mt-1 font-semibold hover:underline">Edit</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Floating Action Button (Absolute) -->
    <div class="absolute bottom-8 right-6 z-20">
        <button @click="showForm = true" class="bg-primary hover:bg-primaryDark text-white shadow-xl rounded-full w-14 h-14 flex items-center justify-center transition duration-200 group">
            <svg class="w-8 h-8 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- Overlay -->
    <div x-show="showForm" x-transition.opacity class="absolute inset-0 bg-gray-900 bg-opacity-50 z-30" style="display: none;"></div>

    <!-- Add Zone Drawer -->
    <div x-show="showForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-40 p-6 flex flex-col" style="display: none; max-height: 85vh;">

        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-900">Add New Zone</h3>
            <button @click="showForm = false" class="text-gray-400 hover:text-gray-600 bg-gray-100 p-2 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="space-y-5 overflow-y-auto flex-grow no-scrollbar pb-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Mainland" class="w-full border-gray-300 rounded-xl p-4 text-base focus:ring-primary focus:border-primary bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-xl p-4 text-base focus:ring-primary focus:border-primary bg-gray-50 border">
            </div>

            <!-- Advanced Location Select (Mock) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Assign Locations <span class="text-xs font-normal text-gray-500">(Optional)</span></label>
                <div class="bg-gray-50 border border-gray-200 p-3 rounded-xl max-h-40 overflow-y-auto">
                    <label class="flex items-center space-x-3 mb-2 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-primary rounded border-gray-300">
                        <span class="text-gray-700">Ikeja, Lagos</span>
                    </label>
                    <label class="flex items-center space-x-3 mb-2 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-primary rounded border-gray-300">
                        <span class="text-gray-700">Yaba, Lagos</span>
                    </label>
                    <label class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-primary rounded border-gray-300">
                        <span class="text-gray-700">Surulere, Lagos</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 mt-2">
            <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" :class="(!newZone.name || !newZone.fee) ? 'opacity-50 cursor-not-allowed' : ''" class="w-full bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    function settingsFlow() {
        return {
            autoDelivery: true,
            showForm: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 12 },
                { name: 'Lagos Island', fee: 4000, locations: 5 },
                { name: 'Outside Lagos', fee: 6000, locations: 35 }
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
                        locations: 0 // Default mock
                    });
                    this.newZone.name = '';
                    this.newZone.fee = '';
                    this.showForm = false;
                }
            }
        }
    }
</script>
@endsection
