@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings - ShopSynch')

@section('header_actions')
<a href="/shopsynch/dashboard" class="text-gray-500 hover:text-gray-900 transition-colors text-sm font-medium">Done</a>
@endsection

@section('content')
<div x-data="{
    autoDelivery: true,
    showModal: false,
    newZoneName: '',
    newZoneFee: '',

    zones: [
        { id: 1, name: 'Lagos Mainland', fee: 2500 },
        { id: 2, name: 'Lagos Island', fee: 4000 },
        { id: 3, name: 'Outside Lagos', fee: 6000 }
    ],

    saveZone() {
        if(this.newZoneName && this.newZoneFee) {
            this.zones.push({
                id: Date.now(),
                name: this.newZoneName,
                fee: parseInt(this.newZoneFee)
            });
            this.newZoneName = '';
            this.newZoneFee = '';
            this.showModal = false;
        }
    },

    deleteZone(id) {
        this.zones = this.zones.filter(z => z.id !== id);
    }
}" class="h-full flex flex-col relative pb-20">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Delivery Settings</h2>
        <p class="text-sm text-gray-500 mt-1">Manage where you deliver and how much you charge.</p>
    </div>

    <!-- Toggle Auto Calculation -->
    <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 flex items-center justify-between mb-6">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Fees</h3>
            <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery fees to the customer's total at checkout.</p>
        </div>
        <!-- Toggle Button -->
        <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-shopsynch' : 'bg-gray-200'" class="relative inline-flex h-7 w-12 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-shopsynch focus:ring-offset-2">
            <span :class="autoDelivery ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Zones List -->
    <div class="flex-grow">
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-900 uppercase text-sm tracking-wider">Active Zones</h3>
            <span class="text-xs font-semibold text-gray-400" x-text="zones.length + ' Zones'"></span>
        </div>

        <div class="space-y-3">
            <template x-for="zone in zones" :key="zone.id">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900" x-text="zone.name"></p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <p class="font-bold text-shopsynch-dark">₦<span x-text="zone.fee.toLocaleString()"></span></p>
                        <button @click="deleteZone(zone.id)" class="text-red-400 hover:text-red-600 p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                <p class="text-gray-500 font-medium">No delivery zones added.</p>
                <p class="text-xs text-gray-400 mt-1">Delivery will be free for all orders.</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button @click="showModal = true" class="absolute bottom-20 right-4 bg-gray-900 text-white px-5 py-3.5 rounded-full shadow-lg shadow-gray-900/30 font-bold text-sm flex items-center space-x-2 hover:bg-black transition-transform hover:scale-105 z-20">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span>Add Zone</span>
    </button>

    <!-- Add Zone Modal -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm">
        <div @click.away="showModal = false" x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4" class="w-full bg-white rounded-t-3xl sm:rounded-2xl p-6 shadow-2xl">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 bg-gray-50 p-2 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border font-medium">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-semibold">₦</span>
                        </div>
                        <input type="number" x-model="newZoneFee" placeholder="0" class="w-full pl-10 border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border font-medium text-lg">
                    </div>
                </div>

                <div class="pt-4">
                    <button @click="saveZone" :disabled="!newZoneName || !newZoneFee" :class="(newZoneName && newZoneFee) ? 'bg-shopsynch hover:bg-shopsynch-dark text-white shadow-lg shadow-shopsynch/30' : 'bg-gray-200 text-gray-400 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
    <span class="text-[10px] font-medium mt-1">Home</span>
</a>
<a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-shopsynch transition-colors">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Orders</span>
</a>
<a href="/shopsynch/settings/delivery" class="flex flex-col items-center text-shopsynch">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
    <span class="text-[10px] font-medium mt-1">Settings</span>
</a>
@endsection