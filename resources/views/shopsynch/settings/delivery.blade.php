@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex items-center">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-indigo-600 mr-4">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
</div>
@endsection

@section('content')
<div class="p-6 bg-gray-50 min-h-full pb-24" x-data="deliverySettings()">

    <!-- Main Settings Card -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-6 flex justify-between items-center">
        <div>
            <h2 class="font-bold text-gray-800">Auto Delivery Calculation</h2>
            <p class="text-xs text-gray-500 mt-1">Add fees automatically at checkout.</p>
        </div>
        <!-- Toggle Switch -->
        <button @click="isEnabled = !isEnabled" :class="isEnabled ? 'bg-indigo-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            <span :class="isEnabled ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
        </button>
    </div>

    <!-- Zones List -->
    <div x-show="isEnabled" x-collapse>
        <div class="flex justify-between items-end mb-4">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Active Zones</h3>
            <button @click="openModal()" class="text-sm text-indigo-600 font-bold bg-indigo-50 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition">
                <i class="fa-solid fa-plus mr-1"></i> Add Zone
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800 text-lg" x-text="zone.name"></p>
                        <p class="text-sm text-gray-500 mt-0.5" x-text="'₦' + zone.fee"></p>
                    </div>
                    <div class="flex space-x-2">
                        <button @click="openModal(index)" class="w-8 h-8 rounded-full text-gray-400 hover:bg-gray-100 hover:text-indigo-600 flex items-center justify-center transition">
                            <i class="fa-solid fa-pen text-sm"></i>
                        </button>
                        <button @click="deleteZone(index)" class="w-8 h-8 rounded-full text-gray-400 hover:bg-red-50 hover:text-red-500 flex items-center justify-center transition">
                            <i class="fa-solid fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </template>
            <div x-show="zones.length === 0" class="text-center py-8 text-gray-500 bg-white rounded-xl border border-dashed border-gray-300">
                No delivery zones configured. Add one above.
            </div>
        </div>
    </div>

    <div x-show="!isEnabled" class="text-center p-8 bg-white rounded-xl border border-gray-200 mt-6">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4">
             <i class="fa-solid fa-truck-fast text-2xl"></i>
        </div>
        <p class="text-gray-500 text-sm">Automatic delivery calculation is disabled. Customers will not be charged delivery fees at checkout.</p>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="isModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 px-4">
        <div @click.away="closeModal()" class="bg-white w-full max-w-sm rounded-2xl shadow-2xl p-6 transform transition-all" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <h3 class="text-xl font-bold text-gray-800 mb-4" x-text="editIndex === null ? 'Add New Zone' : 'Edit Zone'"></h3>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                <input type="text" x-model="modalZone.name" placeholder="e.g. Lagos Mainland" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" x-model="modalZone.fee" placeholder="2500" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 font-bold">
            </div>

            <div class="flex space-x-3">
                <button @click="closeModal()" class="flex-1 bg-white border border-gray-300 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-50 transition">Cancel</button>
                <button @click="saveZone()" :disabled="!isModalValid" :class="{'opacity-50 cursor-not-allowed': !isModalValid}" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-xl shadow-lg hover:bg-indigo-700 transition">Save</button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            isEnabled: true,
            zones: [
                { name: 'Lagos Mainland', fee: '2500' },
                { name: 'Lagos Island', fee: '4000' },
                { name: 'Outside Lagos', fee: '6000' }
            ],
            isModalOpen: false,
            editIndex: null,
            modalZone: { name: '', fee: '' },

            get isModalValid() {
                return this.modalZone.name.trim() !== '' && this.modalZone.fee !== '';
            },

            openModal(index = null) {
                this.editIndex = index;
                if (index !== null) {
                    this.modalZone = { ...this.zones[index] };
                } else {
                    this.modalZone = { name: '', fee: '' };
                }
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
                setTimeout(() => {
                    this.modalZone = { name: '', fee: '' };
                    this.editIndex = null;
                }, 300);
            },

            saveZone() {
                if (this.editIndex !== null) {
                    this.zones[this.editIndex] = { ...this.modalZone };
                } else {
                    this.zones.push({ ...this.modalZone });
                }
                this.closeModal();
            },

            deleteZone(index) {
                if(confirm('Are you sure you want to remove this zone?')) {
                    this.zones.splice(index, 1);
                }
            }
        }))
    })
</script>
@endsection
