@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col h-full relative" x-data="{
    autoCalculate: true,
    showAddModal: false,
    newZoneName: '',
    newZoneFee: '',

    zones: [
        { id: 1, name: 'Lagos Mainland', fee: '2,500' },
        { id: 2, name: 'Lagos Island', fee: '4,000' },
        { id: 3, name: 'Outside Lagos', fee: '6,000' }
    ],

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
    }
}">

    <!-- Top Navigation -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 flex items-center z-10 sticky top-0">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div class="font-bold text-xl text-gray-900 tracking-tight">Delivery Settings</div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto p-6 pb-24 space-y-6">

        <!-- Toggle -->
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="font-medium text-gray-900">Auto-Calculate Delivery</p>
                <p class="text-sm text-gray-500">Add fee to customer checkout</p>
            </div>
            <button @click="autoCalculate = !autoCalculate" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                <span :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <div>
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Active Zones</h2>

            <div class="space-y-3">
                <template x-for="zone in zones" :key="zone.id">
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                        <p class="font-medium text-gray-900" x-text="zone.name"></p>
                        <div class="flex items-center space-x-3">
                            <p class="font-bold text-gray-700" x-text="'₦' + zone.fee"></p>
                            <button class="text-gray-400 hover:text-red-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- FAB for Add Zone -->
        <button @click="showAddModal = true" class="absolute bottom-6 right-6 bg-blue-600 text-white rounded-full p-4 shadow-xl hover:bg-blue-700 transition-transform transform hover:scale-105 z-20 flex items-center justify-center">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddModal" class="absolute inset-0 bg-gray-900 bg-opacity-50 z-30 flex flex-col justify-end" style="display: none;" x-transition.opacity>
        <div class="bg-white rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.away="showAddModal = false">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h3 class="text-xl font-bold text-gray-900 mb-6">Add New Zone</h3>

            <div class="space-y-5 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Island" class="w-full border border-gray-300 rounded-lg p-3 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-lg">₦</span>
                        </div>
                        <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 bg-white text-gray-900 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <button @click="saveZone()" :disabled="!newZoneName || !newZoneFee" :class="newZoneName && newZoneFee ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'" class="w-full text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg">
                    Save Zone
                </button>
                <button @click="showAddModal = false" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-4 rounded-xl shadow-sm hover:bg-gray-50 transition-colors text-lg">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
