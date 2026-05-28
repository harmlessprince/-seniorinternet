@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<div x-data="settingsFlow()" class="h-full min-h-screen relative flex flex-col bg-gray-50 pb-20">

    <!-- Top Header -->
    <div class="bg-white px-6 py-5 shadow-sm sticky top-0 z-10 flex items-center">
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <!-- Main Content -->
    <div class="p-6 flex-grow">

        <!-- Auto Calculation Toggle -->
        <div class="bg-white rounded-xl p-5 shadow-sm mb-6 flex justify-between items-center">
            <div>
                <h2 class="font-bold text-gray-900 text-lg">Auto Delivery Fee</h2>
                <p class="text-sm text-gray-500 mt-1">Automatically add delivery cost at checkout based on customer location.</p>
            </div>

            <!-- Custom Toggle -->
            <button @click="autoDelivery = !autoDelivery" class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2" :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-200'" role="switch" aria-checked="false">
                <span class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'"></span>
            </button>
        </div>

        <div x-show="autoDelivery" x-transition.opacity>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800 uppercase tracking-wider text-sm">Delivery Zones</h3>
            </div>

            <div class="space-y-3">

                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-900" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500 mt-1" x-text="zone.locations + ' locations'"></p>
                        </div>
                        <div class="text-right flex items-center space-x-3">
                            <p class="font-bold text-blue-600" x-text="'₦ ' + zone.fee"></p>
                            <button class="text-gray-400 hover:text-gray-600 p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>

            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <button x-show="autoDelivery" @click="openModal = true" class="absolute bottom-24 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-2xl flex items-center justify-center hover:bg-blue-700 transition-colors z-20 focus:outline-none focus:ring-4 focus:ring-blue-300">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Bottom Navigation (Mock) -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-safe z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="#" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>

    <!-- Modal overlay -->
    <div x-show="openModal" class="absolute inset-0 bg-black bg-opacity-50 z-30 transition-opacity" style="display: none;" @click="openModal = false"></div>

    <!-- Add Zone Bottom Sheet -->
    <div x-show="openModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-full"
         x-transition:enter-end="transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform translate-y-0"
         x-transition:leave-end="transform translate-y-full"
         style="display: none;"
         class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-40 flex flex-col">

        <div class="p-6">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Add Delivery Zone</h2>

            <div class="space-y-5">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>

                <!-- Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg font-bold">₦</span>
                        </div>
                        <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 border rounded-lg pl-10 px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                    </div>
                </div>

                <button
                    @click="addZone()"
                    :disabled="!newZone.name || !newZone.fee"
                    class="w-full bg-blue-600 text-white rounded-xl py-4 font-bold text-lg shadow-lg disabled:opacity-50 mt-4 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    Save Zone
                </button>
                <button @click="openModal = false" class="w-full text-gray-500 font-medium py-2 mt-2">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script>
    function settingsFlow() {
        return {
            autoDelivery: true,
            openModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 12 },
                { name: 'Lagos Island', fee: '4,000', locations: 8 },
                { name: 'Outside Lagos', fee: '6,000', locations: 35 },
            ],
            newZone: { name: '', fee: '' },

            addZone() {
                // Add comma formatting roughly for display
                const formattedFee = parseFloat(this.newZone.fee).toLocaleString();
                this.zones.push({
                    name: this.newZone.name,
                    fee: formattedFee,
                    locations: 0 // Mock default
                });
                this.newZone = { name: '', fee: '' };
                this.openModal = false;
            }
        }
    }
</script>
@endsection
