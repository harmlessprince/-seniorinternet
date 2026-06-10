@extends('shopsynch.layouts.app')

@section('header_title', 'Delivery Settings')

@section('content')
<div class="px-4 py-6 relative min-h-[calc(100vh-80px)]" x-data="deliverySettings()">

    <!-- Header info & Toggle -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
        <div class="flex justify-between items-center mb-2">
            <div>
                <h3 class="font-bold text-gray-900">Auto Calculate Delivery</h3>
                <p class="text-sm text-gray-500">Add fee based on customer's location.</p>
            </div>
            <!-- Toggle Switch -->
            <button
                type="button"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"
                role="switch"
                :class="isAutoCalculateEnabled ? 'bg-blue-600' : 'bg-gray-200'"
                @click="isAutoCalculateEnabled = !isAutoCalculateEnabled"
            >
                <span
                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                    :class="isAutoCalculateEnabled ? 'translate-x-5' : 'translate-x-0'"
                ></span>
            </button>
        </div>
    </div>

    <!-- Active Zones List -->
    <div x-show="isAutoCalculateEnabled" x-transition>
        <h3 class="text-lg font-bold text-gray-900 mb-4">Active Zones</h3>

        <div class="space-y-3 mb-24">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500" x-text="zone.locations + ' mapped'"></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-gray-900" x-text="'₦' + zone.fee"></span>
                        <button @click="removeZone(index)" class="text-red-500 hover:text-red-700 p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                No delivery zones set up yet.
            </div>
        </div>

        <!-- FAB Add Zone -->
        <button @click="showAddModal = true" class="absolute bottom-6 right-0 left-0 mx-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl p-4 shadow-[0_8px_30px_rgb(37,99,235,0.4)] flex items-center justify-center gap-2 transition-transform transform active:scale-95 z-20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span class="font-bold text-lg">Add New Zone</span>
        </button>
    </div>

    <!-- Disabled State Message -->
    <div x-show="!isAutoCalculateEnabled" class="text-center py-12 px-4">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Delivery Calculation Disabled</h3>
        <p class="text-gray-500 text-sm">Enable this feature to automatically add delivery fees to your customer's total at checkout.</p>
    </div>

    <!-- Add Zone Modal Backdrop -->
    <div x-show="showAddModal" style="display: none;" class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm z-30" x-transition.opacity></div>

    <!-- Add Zone Modal Content -->
    <div x-show="showAddModal" style="display: none;" class="fixed inset-x-0 bottom-0 max-w-md mx-auto bg-white rounded-t-3xl z-40 transform transition-transform" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
        <div class="p-5">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showAddModal = false" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form @submit.prevent="saveZone" class="space-y-4">

                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" required placeholder="e.g. Lagos Mainland" class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold">₦</span>
                        </div>
                        <input type="number" x-model="newZoneFee" required placeholder="0.00" class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 pl-8">
                    </div>
                </div>

                <!-- Advance Locations (Simplified for UI) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Select Locations (States/LGAs)</label>
                    <div class="p-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 text-sm flex justify-between items-center cursor-not-allowed">
                        <span>Multi-select locations...</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Select specific LGAs or States covered by this zone.</p>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold text-lg rounded-xl px-5 py-4 mt-6">
                    Save Zone
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function deliverySettings() {
        return {
            isAutoCalculateEnabled: true,
            showAddModal: false,
            newZoneName: '',
            newZoneFee: '',
            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 12 },
                { name: 'Lagos Island', fee: '4,000', locations: 8 },
                { name: 'Outside Lagos (South West)', fee: '6,000', locations: 5 },
            ],

            saveZone() {
                if (this.newZoneName && this.newZoneFee) {
                    this.zones.push({
                        name: this.newZoneName,
                        fee: Number(this.newZoneFee).toLocaleString(),
                        locations: 1 // Default mock
                    });
                    this.newZoneName = '';
                    this.newZoneFee = '';
                    this.showAddModal = false;
                }
            },

            removeZone(index) {
                this.zones.splice(index, 1);
            }
        }
    }
</script>
@endsection
