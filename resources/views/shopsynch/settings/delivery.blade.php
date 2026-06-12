@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<div class="bg-white p-5 shadow-sm border-b border-gray-100 z-10 sticky top-0">
    <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    <p class="text-sm text-gray-500">Manage where you deliver and how much it costs.</p>
</div>

<div x-data="deliverySettings()" class="p-5 flex-1 pb-24 overflow-y-auto">

    <!-- Auto Calculate Toggle -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-8">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate at Checkout</h3>
            <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery fees based on customer's location.</p>
        </div>
        <!-- Toggle Switch -->
        <button type="button" @click="autoCalculate = !autoCalculate" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-200'">
            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'"></span>
        </button>
    </div>

    <!-- Active Zones List -->
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold text-gray-900">Active Zones</h2>
    </div>

    <div class="space-y-3">
        <template x-for="(zone, index) in zones" :key="index">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900" x-text="zone.name"></h3>
                    <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="font-bold text-blue-600" x-text="'₦' + zone.price.toLocaleString()"></span>
                    <button class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                </div>
            </div>
        </template>

        <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <p>No delivery zones added yet.</p>
        </div>
    </div>

    <!-- FAB for adding zones -->
    <div class="absolute bottom-24 right-6 z-20">
        <button @click="showModal = true" class="flex items-center justify-center w-14 h-14 bg-gray-900 text-white rounded-full shadow-lg hover:bg-black transition-transform transform hover:scale-105">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- Add Zone Modal/Drawer -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-gray-900 bg-opacity-50" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <div @click.away="closeModal" class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-6 transform transition-all h-[80vh] flex flex-col" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="saveZone" class="flex-1 overflow-y-auto space-y-5 pb-20">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Mainland" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold">₦</span>
                        </div>
                        <input type="number" x-model="newZone.price" placeholder="0.00" required class="w-full border-gray-300 rounded-lg shadow-sm p-3 pl-10 border focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Included Areas (Lagos)</label>
                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200 h-48 overflow-y-auto space-y-2">
                        <!-- Mocked LGAs -->
                        <template x-for="lga in lgas" :key="lga">
                            <label class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded cursor-pointer">
                                <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 w-5 h-5">
                                <span class="text-sm font-medium text-gray-700" x-text="lga"></span>
                            </label>
                        </template>
                    </div>
                </div>
            </form>

            <div class="absolute bottom-6 left-6 right-6">
                <button @click="saveZone" :disabled="!newZone.name || !newZone.price" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 disabled:opacity-50 transition-transform active:scale-95 text-lg">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Bar (Bottom) -->
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-500 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-500 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>

<script>
    function deliverySettings() {
        return {
            autoCalculate: true,
            showModal: false,
            lgas: ['Agege', 'Ajeromi-Ifelodun', 'Alimosho', 'Amuwo-Odofin', 'Apapa', 'Eti-Osa', 'Ibeju-Lekki', 'Ifako-Ijaiye', 'Ikeja', 'Ikorodu', 'Kosofe', 'Lagos Island', 'Lagos Mainland', 'Mushin', 'Ojo', 'Oshodi-Isolo', 'Shomolu', 'Surulere'],
            zones: [
                { name: 'Lagos Mainland', price: 2500, locations: 8 },
                { name: 'Lagos Island', price: 4000, locations: 4 },
                { name: 'Outside Lagos', price: 6000, locations: 'All other' }
            ],
            newZone: {
                name: '',
                price: ''
            },

            closeModal() {
                this.showModal = false;
                setTimeout(() => {
                    this.newZone = { name: '', price: '' };
                }, 300);
            },

            saveZone() {
                if(this.newZone.name && this.newZone.price) {
                    this.zones.push({
                        name: this.newZone.name,
                        price: parseInt(this.newZone.price),
                        locations: Math.floor(Math.random() * 5) + 1 // mock
                    });
                    this.closeModal();
                }
            }
        }
    }
</script>
@endsection
