@extends('shopsynch.layout')

@section('content')
<div x-data="settingsFlow()" class="flex-grow flex flex-col h-screen overflow-hidden bg-gray-50 relative">

    <!-- Header -->
    <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-white z-10">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-bold">Delivery Settings</h1>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto p-4 space-y-6">

        <!-- Toggle Setting -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900">Auto Delivery Calculation</h2>
                <p class="text-xs text-gray-500 mt-1">Automatically add fee at checkout based on customer's location.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-black' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                <span :class="autoDelivery ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoDelivery" x-transition>
            <div class="flex justify-between items-center mb-3">
                <h2 class="font-bold text-gray-900 text-sm uppercase tracking-wider">Active Zones</h2>
            </div>

            <div class="space-y-3">
                <!-- Zone Item Template -->
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-900" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500 mt-1" x-text="zone.locations + ' locations'"></p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <p class="font-bold text-green-600" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="editZone(index)" class="text-blue-600 bg-blue-50 w-8 h-8 rounded-full flex items-center justify-center">
                                <i class="fas fa-pen text-xs"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>

    <!-- FAB for adding zone -->
    <div x-show="autoDelivery" x-transition class="absolute bottom-6 right-6 z-10">
        <button @click="openAddModal()" class="bg-black text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-gray-800 transition transform hover:scale-105 active:scale-95">
            <i class="fas fa-plus text-xl"></i>
        </button>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 bg-black bg-opacity-50 flex flex-col justify-end" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.stop x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold" x-text="editingIndex === null ? 'Add New Zone' : 'Edit Zone'"></h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-xl"></i></button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="currentZone.name" placeholder="e.g. Lagos Island" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black focus:border-black outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3 text-gray-500">₦</span>
                        <input type="number" x-model="currentZone.fee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 focus:ring-2 focus:ring-black focus:border-black outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Locations</label>
                    <div class="text-xs text-gray-500 mb-2">Select areas that fall under this zone.</div>
                    <select class="w-full border border-gray-300 rounded-lg p-3 outline-none text-gray-600 bg-gray-50">
                        <option>All LGAs in Lagos</option>
                        <option>Select Specific LGAs (Advanced)</option>
                    </select>
                </div>
            </div>

            <button @click="saveZone()" :disabled="!currentZone.name || !currentZone.fee" class="w-full bg-black text-white font-semibold py-4 rounded-lg mt-6 disabled:opacity-50 transition">
                Save Zone
            </button>
        </div>
    </div>

</div>

<script>
    function settingsFlow() {
        return {
            autoDelivery: true,
            showModal: false,
            editingIndex: null,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 12 },
                { name: 'Lagos Island', fee: 4000, locations: 8 }
            ],
            currentZone: { name: '', fee: '', locations: 5 },

            openAddModal() {
                this.editingIndex = null;
                this.currentZone = { name: '', fee: '', locations: 5 };
                this.showModal = true;
            },

            editZone(index) {
                this.editingIndex = index;
                this.currentZone = { ...this.zones[index] };
                this.showModal = true;
            },

            saveZone() {
                if(this.editingIndex !== null) {
                    this.zones[this.editingIndex] = { ...this.currentZone };
                } else {
                    this.zones.push({ ...this.currentZone });
                }
                this.showModal = false;
            }
        }
    }
</script>
@endsection
