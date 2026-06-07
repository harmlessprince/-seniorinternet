@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<div class="flex-1 flex flex-col pb-20 bg-gray-50" x-data="{
    autoCalculate: true,
    showModal: false,
    newZoneName: '',
    newZoneFee: '',
    zones: [
        { id: 1, name: 'Lagos Mainland', fee: 2500 },
        { id: 2, name: 'Lagos Island', fee: 4000 },
        { id: 3, name: 'Outside Lagos', fee: 6000 }
    ],
    addZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({
                id: Date.now(),
                name: this.newZoneName,
                fee: parseInt(this.newZoneFee)
            });
            this.showModal = false;
            this.newZoneName = '';
            this.newZoneFee = '';
        }
    }
}">
    <!-- Header -->
    <header class="bg-white px-6 pt-5 pb-4 shadow-sm border-b border-gray-100 z-10 sticky top-0">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage where you deliver and how much it costs.</p>
    </header>

    <main class="flex-1 px-4 py-6 overflow-y-auto">

        <!-- Toggle Setting -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add fee to customer checkout based on their location.</p>
            </div>

            <!-- Custom Toggle -->
            <button @click="autoCalculate = !autoCalculate"
                :class="autoCalculate ? 'bg-shopsynch-500' : 'bg-gray-200'"
                class="relative inline-flex h-7 w-14 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span aria-hidden="true"
                    :class="autoCalculate ? 'translate-x-7' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalculate" x-transition>
            <h3 class="font-bold text-gray-800 mb-4 px-1">Active Delivery Zones</h3>

            <div class="space-y-3">
                <template x-for="zone in zones" :key="zone.id">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="font-bold text-gray-800" x-text="zone.name"></span>
                        </div>
                        <div class="font-bold text-gray-900 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200" x-text="'₦' + zone.fee.toLocaleString()"></div>
                    </div>
                </template>
            </div>
        </div>
    </main>

    <!-- Floating Action Button (Add Zone) -->
    <button x-show="autoCalculate" @click="showModal = true" class="absolute bottom-24 right-6 bg-gray-900 text-white p-4 rounded-full shadow-xl hover:bg-gray-800 transition active:scale-90 flex items-center justify-center z-20 group">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span class="ml-2 font-bold pr-2 hidden group-hover:block">Add Zone</span>
    </button>

    <!-- Bottom Navigation -->
    <nav class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 px-2 z-10 safe-area-bottom">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-900 transition">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="/shopsynch/delivery" class="flex flex-col items-center text-shopsynch-600">
            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </nav>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50 sm:items-center" style="display: none;">
        <div x-show="showModal"
            @click.away="showModal = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-full"
            class="w-full bg-white rounded-t-3xl sm:rounded-3xl p-6 sm:max-w-sm sm:w-full sm:mx-auto relative shadow-2xl pb-safe">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add New Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 bg-gray-100 p-2 rounded-full">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form @submit.prevent="addZone" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2">Zone Name</label>
                    <input type="text" x-model="newZoneName" required placeholder="e.g., Island, Outside Lagos"
                        class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-gray-50 border text-base">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold text-lg">₦</span>
                        </div>
                        <input type="number" x-model="newZoneFee" required placeholder="0.00"
                            class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 pl-10 pr-4 bg-gray-50 border text-lg font-bold">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95 text-lg">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection