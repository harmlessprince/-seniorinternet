@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen relative pb-24" x-data="deliverySettings()">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center gap-4 sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-800 hover:text-black">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </header>

    <div class="p-6 space-y-6">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Charge customers based on their location at checkout.</p>
            </div>
            <!-- Toggle Switch -->
            <button type="button"
                    @click="autoDelivery = !autoDelivery"
                    :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'"
                    class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <span aria-hidden="true"
                      :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"
                      class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-transition>
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4 px-2">Active Delivery Zones</h2>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                            <p class="text-xs text-gray-500 mt-1" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="deleteZone(index)" class="text-xs text-red-500 mt-1 font-medium hover:underline">Remove</button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 text-sm">
                    No delivery zones added yet.
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button for Add Zone -->
    <button x-show="autoDelivery" @click="showModal = true" class="absolute bottom-24 right-6 bg-black text-white rounded-full p-4 shadow-2xl hover:bg-gray-800 transition-colors flex items-center justify-center h-16 w-16 group z-50">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
    </button>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 flex justify-around items-center z-40">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-400 hover:text-gray-800 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs font-semibold">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-400 hover:text-gray-800 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span class="text-xs font-semibold">Orders</span>
        </a>
        <a href="#" class="text-blue-600 flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="text-xs font-semibold">Settings</span>
        </a>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal"
         class="absolute inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50"
         style="display: none;">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden" @click.away="showModal = false">
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Add Delivery Zone</h3>

                <form @submit.prevent="addZone" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" required
                               class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <input type="number" x-model.number="newZone.fee" placeholder="e.g., 2500" required
                               class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Covered Locations</label>
                        <input type="text" x-model="newZone.locations" placeholder="e.g., Lekki, Ikoyi, V.I." required
                               class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="pt-4 flex gap-3">
                        <button type="button" @click="showModal = false" class="flex-1 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200">Cancel</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700">Save Zone</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    function deliverySettings() {
        return {
            autoDelivery: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Yaba, Surulere' },
                { name: 'Lagos Island', fee: 3500, locations: 'Lekki, Victoria Island, Ikoyi' },
                { name: 'Outside Lagos', fee: 6000, locations: 'Abuja, Port Harcourt, Others' }
            ],
            newZone: {
                name: '',
                fee: null,
                locations: ''
            },

            addZone() {
                if(this.newZone.name && this.newZone.fee) {
                    this.zones.push({ ...this.newZone });
                    this.newZone = { name: '', fee: null, locations: '' };
                    this.showModal = false;
                }
            },

            deleteZone(index) {
                this.zones.splice(index, 1);
            }
        }
    }
</script>
@endsection