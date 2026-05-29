@extends('shopsynch.layouts.app')

@section('title', '| Delivery Settings')

@section('content')
<div class="flex-1 flex flex-col h-full bg-gray-50 relative" x-data="deliverySettings()">
    <!-- Header -->
    <div class="bg-white px-6 pt-8 pb-4 shadow-sm z-10 sticky top-0">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 mr-2 rounded-full hover:bg-gray-100 text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Delivery Zones</h1>
        </div>
    </div>

    <!-- Content -->
    <div class="flex-1 overflow-y-auto px-6 py-6 pb-24">

        <!-- Toggle Automatic Calculation -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-sm text-gray-500">Apply fees at checkout</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalculate = !autoCalculate" :class="autoCalculate ? 'bg-green-500' : 'bg-gray-300'" class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors focus:outline-none">
                <span :class="autoCalculate ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Active Zones</h3>

        <!-- Zone List -->
        <div class="space-y-4">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-sm text-gray-500" x-text="zone.locations || 'All locations in zone'"></p>
                    </div>
                    <p class="font-bold text-gray-900 bg-gray-50 px-3 py-1 rounded-lg">₦<span x-text="zone.fee"></span></p>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8">
                <p class="text-gray-500">No delivery zones set up yet.</p>
            </div>
        </div>
    </div>

    <!-- FAB -->
    <div class="absolute bottom-8 left-0 right-0 flex justify-center px-6 z-20 pointer-events-none">
        <button @click="showModal = true" class="pointer-events-auto bg-black text-white font-bold text-lg py-4 px-8 rounded-full shadow-lg hover:bg-gray-800 transition active:scale-95 flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal (Bottom Sheet) -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-50 flex items-end justify-center bg-black/50 backdrop-blur-sm transition-opacity" x-transition.opacity>
        <div @click.away="closeModal" class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform h-auto max-h-[90vh] overflow-y-auto" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h2 class="text-2xl font-bold text-gray-900 mb-6">Add Delivery Zone</h2>

            <form @submit.prevent="saveZone" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg font-bold">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Included Locations <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="text" x-model="newZone.locations" placeholder="e.g. Lekki, Ikoyi, V.I." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-sm">
                </div>

                <div class="pt-4">
                    <button type="submit" :disabled="!isModalReady" :class="{ 'opacity-50 cursor-not-allowed': !isModalReady }" class="w-full bg-green-500 text-white font-bold h-14 rounded-xl shadow-lg hover:bg-green-600 transition active:scale-95 flex items-center justify-center text-lg">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalculate: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: '4,000', locations: 'Lekki, Ikoyi, V.I.' },
                { name: 'Outside Lagos', fee: '6,000', locations: 'All other states' }
            ],
            newZone: {
                name: '',
                fee: '',
                locations: ''
            },

            get isModalReady() {
                return this.newZone.name.trim() !== '' && this.newZone.fee !== '';
            },

            closeModal() {
                this.showModal = false;
                this.newZone = { name: '', fee: '', locations: '' };
            },

            saveZone() {
                if (this.isModalReady) {
                    // Format fee with commas before saving
                    const formattedFee = Number(this.newZone.fee).toLocaleString();
                    this.zones.unshift({
                        name: this.newZone.name,
                        fee: formattedFee,
                        locations: this.newZone.locations
                    });
                    this.closeModal();
                }
            }
        }))
    })
</script>
@endsection
