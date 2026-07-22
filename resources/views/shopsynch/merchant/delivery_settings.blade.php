@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<!-- Header -->
<div class="bg-white p-4 shadow-sm flex items-center z-10 sticky top-0">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 mr-4 text-xl"><i class="fas fa-arrow-left"></i></a>
    <h1 class="font-bold text-xl text-gray-900">Delivery Settings</h1>
</div>

<div class="p-4 flex-grow overflow-y-auto pb-24" x-data="deliveryData()">

    <!-- Master Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-6">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Add fees to customer checkout</p>
        </div>
        <!-- Custom Toggle Switch -->
        <button @click="enabled = !enabled" :class="enabled ? 'bg-primary' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" role="switch">
            <span aria-hidden="true" :class="enabled ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Zones List -->
    <div x-show="enabled" x-transition.opacity>
        <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Active Zones</h3>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-900" x-text="zone.name"></p>
                        <p class="text-sm text-gray-500" x-text="'₦ ' + zone.fee.toLocaleString()"></p>
                    </div>
                    <div class="flex space-x-2">
                        <button @click="editZone(index)" class="p-2 text-gray-400 hover:text-primary transition-colors"><i class="fas fa-pen"></i></button>
                        <button @click="deleteZone(index)" class="p-2 text-gray-400 hover:text-red-500 transition-colors"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8 text-gray-500">
                <p>No delivery zones set up yet.</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button for Add Zone -->
    <div x-show="enabled" class="absolute bottom-6 right-6 z-20">
        <button @click="openModal()" class="h-14 w-14 bg-primary hover:bg-primary_dark text-white rounded-full shadow-lg flex items-center justify-center transition-transform transform active:scale-95 text-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <!-- Backdrop -->
        <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity max-w-md mx-auto" @click="closeModal()"></div>

        <!-- Modal Content -->
        <div x-show="showModal"
             x-transition:enter="transform transition ease-in-out duration-300"
             x-transition:enter-start="scale-95 opacity-0"
             x-transition:enter-end="scale-100 opacity-100"
             x-transition:leave="transform transition ease-in-out duration-200"
             x-transition:leave-start="scale-100 opacity-100"
             x-transition:leave-end="scale-95 opacity-0"
             class="relative bg-white rounded-2xl w-full p-6 shadow-2xl z-50">

            <h3 class="text-xl font-bold text-gray-900 mb-4" x-text="editingIndex !== null ? 'Edit Zone' : 'Add New Zone'"></h3>

            <form @submit.prevent="saveZone" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="currentZone.name" required placeholder="e.g. Lagos Island" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm font-medium">₦</span>
                        </div>
                        <input type="number" x-model="currentZone.fee" required placeholder="0" class="block w-full pl-8 p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                    </div>
                </div>

                <div class="pt-4 flex space-x-3">
                    <button type="button" @click="closeModal()" class="flex-1 py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Cancel
                    </button>
                    <button type="submit" :disabled="!currentZone.name || !currentZone.fee" :class="(!currentZone.name || !currentZone.fee) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary_dark'" class="flex-1 py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function deliveryData() {
        return {
            enabled: true,
            zones: [
                { name: 'Lagos Mainland', fee: 2500 },
                { name: 'Lagos Island', fee: 3500 },
                { name: 'Outside Lagos', fee: 5000 }
            ],
            showModal: false,
            editingIndex: null,
            currentZone: { name: '', fee: '' },

            openModal(index = null) {
                if (index !== null) {
                    this.editingIndex = index;
                    this.currentZone = { ...this.zones[index] };
                } else {
                    this.editingIndex = null;
                    this.currentZone = { name: '', fee: '' };
                }
                this.showModal = true;
            },

            closeModal() {
                this.showModal = false;
            },

            saveZone() {
                if (!this.currentZone.name || !this.currentZone.fee) return;

                const feeNum = parseInt(this.currentZone.fee);

                if (this.editingIndex !== null) {
                    this.zones[this.editingIndex] = { name: this.currentZone.name, fee: feeNum };
                } else {
                    this.zones.push({ name: this.currentZone.name, fee: feeNum });
                }

                this.closeModal();
            },

            deleteZone(index) {
                if(confirm('Are you sure you want to delete this zone?')) {
                    this.zones.splice(index, 1);
                }
            }
        }
    }
</script>
@endsection
