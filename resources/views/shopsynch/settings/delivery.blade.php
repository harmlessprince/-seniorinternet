@extends('shopsynch.layout')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 hover:text-gray-800">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div class="flex-1 text-center font-bold text-lg text-gray-800">
        Delivery Settings
    </div>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('content')
<div class="p-4 space-y-6" x-data="deliverySettingsData()">

    <!-- Auto Calculate Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-800">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Automatically add fee at checkout based on customer's location.</p>
        </div>
        <!-- Toggle Switch -->
        <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
            <input type="checkbox" x-model="autoCalculate" name="toggle" id="toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer transition-transform duration-200 ease-in-out" :class="autoCalculate ? 'translate-x-6 border-blue-600' : 'translate-x-0 border-gray-300'"/>
            <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer transition-colors duration-200 ease-in-out" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-300'"></label>
        </div>
        <style>
            .toggle-checkbox:checked { right: 0; border-color: #2563EB; }
            .toggle-checkbox:checked + .toggle-label { background-color: #2563EB; }
            .toggle-checkbox { top: 0; bottom: 0; margin: 0; border: 2px solid #D1D5DB; }
        </style>
    </div>

    <!-- Active Zones List -->
    <div>
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 px-1">Active Delivery Zones</h3>

        <div class="space-y-3" x-show="zones.length > 0">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-800" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800" x-text="'₦ ' + zone.fee.toLocaleString()"></p>
                        <button @click="editZone(index)" class="text-blue-600 text-xs mt-1 hover:underline">Edit</button>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="zones.length === 0" style="display: none;" class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-300">
            <i class="fas fa-map-marked-alt text-3xl text-gray-300 mb-2"></i>
            <p class="text-gray-500 text-sm">No delivery zones set up yet.</p>
        </div>
    </div>

    <!-- FAB: Add Zone -->
    <button @click="openAddZoneModal" class="absolute bottom-24 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-xl flex items-center justify-center text-2xl hover:bg-blue-700 transition transform hover:scale-105 active:scale-95 z-20">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Add/Edit Zone Modal -->
    <template x-teleport="body">
        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center max-w-md mx-auto bg-black bg-opacity-50">
            <div x-show="showModal"
                @click.away="closeModal"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="transform translate-y-full opacity-0"
                x-transition:enter-end="transform translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="transform translate-y-0 opacity-100"
                x-transition:leave-end="transform translate-y-full opacity-0"
                class="bg-white w-full rounded-t-2xl sm:rounded-2xl p-6 shadow-2xl relative">

                <button @click="closeModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>

                <h2 class="text-xl font-bold text-gray-800 mb-4" x-text="isEditing ? 'Edit Zone' : 'Add New Zone'"></h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="currentZone.name" placeholder="e.g. Lagos Mainland" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <input type="number" x-model="currentZone.fee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Advanced)</label>
                        <p class="text-xs text-gray-500 mb-2">Allow multi-select specific States or LGAs for precision.</p>
                        <!-- Simple mockup of a multi-select -->
                        <div class="border border-gray-300 rounded-lg p-3 max-h-32 overflow-y-auto space-y-2">
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500" checked>
                                <span class="text-sm text-gray-700">Ikeja</span>
                            </label>
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500" checked>
                                <span class="text-sm text-gray-700">Surulere</span>
                            </label>
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">Lekki</span>
                            </label>
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" class="rounded text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">Victoria Island</span>
                            </label>
                        </div>
                    </div>

                    <button @click="saveZone" :disabled="!isFormValid" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition disabled:opacity-50 flex justify-center items-center mt-2">
                        <span x-show="!isSaving">Save Zone</span>
                        <span x-show="isSaving"><i class="fas fa-spinner fa-spin mr-2"></i> Saving...</span>
                    </button>

                    <button x-show="isEditing" @click="deleteZone" class="w-full text-red-500 font-bold py-2 mt-2 text-sm hover:bg-red-50 rounded-lg transition">
                        Delete Zone
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function deliverySettingsData() {
        return {
            autoCalculate: true,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 12 },
                { name: 'Lagos Island', fee: 4000, locations: 5 },
                { name: 'Outside Lagos', fee: 6000, locations: 'All other' }
            ],
            showModal: false,
            isEditing: false,
            editIndex: null,
            isSaving: false,
            currentZone: { name: '', fee: '', locations: 0 },

            get isFormValid() {
                return this.currentZone.name.trim() !== '' && this.currentZone.fee > 0;
            },

            openAddZoneModal() {
                this.isEditing = false;
                this.editIndex = null;
                this.currentZone = { name: '', fee: '', locations: 2 }; // Default locations selected in mockup
                this.showModal = true;
            },

            editZone(index) {
                this.isEditing = true;
                this.editIndex = index;
                this.currentZone = { ...this.zones[index] };
                this.showModal = true;
            },

            saveZone() {
                if (!this.isFormValid) return;
                this.isSaving = true;

                setTimeout(() => {
                    if (this.isEditing) {
                        this.zones[this.editIndex] = { ...this.currentZone };
                    } else {
                        this.zones.push({ ...this.currentZone });
                    }
                    this.isSaving = false;
                    this.closeModal();
                }, 800);
            },

            deleteZone() {
                if(confirm('Are you sure you want to delete this zone?')) {
                    this.zones.splice(this.editIndex, 1);
                    this.closeModal();
                }
            },

            closeModal() {
                this.showModal = false;
            }
        }
    }
</script>
@endsection

@section('footer')
    <!-- Bottom Tab Navigation -->
    <div class="flex justify-around items-center py-3 px-2 text-xs font-medium text-gray-500">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </a>
    </div>
@endsection