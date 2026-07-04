@extends('shopsynch.layout')

@section('content')
<div x-data="deliverySettings()" class="flex-grow flex flex-col relative h-screen bg-gray-50">
    <!-- Header -->
    <div class="flex items-center p-4 border-b border-gray-100 bg-white sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-800">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold ml-2">Delivery Settings</h1>
    </div>

    <div class="flex-grow overflow-y-auto p-4 space-y-6 pb-24">

        <!-- Toggle Setting -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-800">Auto Calculate Delivery</h3>
                <p class="text-sm text-gray-500 mt-1">Add fee based on location at checkout</p>
            </div>

            <button @click="autoCalculate = !autoCalculate" :class="autoCalculate ? 'bg-green-500' : 'bg-gray-200'" class="relative inline-flex h-7 w-12 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-6 w-6 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div>
            <h3 class="font-bold text-gray-800 mb-3 px-1">Active Zones</h3>
            <div class="space-y-3">

                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800 text-lg" x-text="zone.name"></p>
                            <p class="text-sm text-gray-500" x-text="zone.locations"></p>
                        </div>
                        <div class="text-right flex flex-col items-end">
                            <p class="font-bold text-gray-800 text-lg">₦<span x-text="zone.fee"></span></p>
                            <button @click="editZone(index)" class="text-blue-600 text-sm font-medium mt-1">Edit</button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-8 text-gray-400">
                    <p>No delivery zones setup yet.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Zone FAB -->
    <button @click="openModal()" class="absolute bottom-8 right-6 bg-black text-white w-14 h-14 rounded-full flex justify-center items-center shadow-xl hover:bg-gray-800 transition-transform transform hover:scale-105 z-40">
        <i class="fa-solid fa-plus text-xl"></i>
    </button>

    <!-- Add/Edit Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center bg-black bg-opacity-50" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-2xl p-6 shadow-2xl transform transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95" x-transition:enter-end="translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:scale-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95" @click.away="closeModal()">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-800" x-text="editingIndex !== null ? 'Edit Zone' : 'Add New Zone'"></h3>
                <button @click="closeModal()" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="form.name" placeholder="e.g. Lagos Island" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg">₦</span>
                        </div>
                        <input type="number" x-model="form.fee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Target Locations</label>
                    <input type="text" x-model="form.locations" placeholder="e.g. Lekki, Ikoyi, V.I" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <p class="text-xs text-gray-500 mt-1">Comma separated list of LGAs or States</p>
                </div>

                <button @click="saveZone()" :disabled="!isFormValid" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl mt-4 disabled:opacity-50">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoCalculate: true,
            showModal: false,
            editingIndex: null,
            form: {
                name: '',
                fee: '',
                locations: ''
            },
            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: '4,000', locations: 'Lekki, Ikoyi, Victoria Island' },
                { name: 'Outside Lagos', fee: '6,000', locations: 'All other states' }
            ],

            get isFormValid() {
                return this.form.name.trim() !== '' && this.form.fee.toString().trim() !== '';
            },

            openModal() {
                this.form = { name: '', fee: '', locations: '' };
                this.editingIndex = null;
                this.showModal = true;
            },

            editZone(index) {
                this.editingIndex = index;
                // Deep copy
                this.form = JSON.parse(JSON.stringify(this.zones[index]));
                // Strip commas for input type number
                this.form.fee = this.form.fee.replace(/,/g, '');
                this.showModal = true;
            },

            closeModal() {
                this.showModal = false;
            },

            saveZone() {
                if(!this.isFormValid) return;

                // Format fee with commas
                const formattedFee = Number(this.form.fee).toLocaleString();

                const newZone = {
                    name: this.form.name,
                    fee: formattedFee,
                    locations: this.form.locations || 'All'
                };

                if (this.editingIndex !== null) {
                    this.zones[this.editingIndex] = newZone;
                } else {
                    this.zones.push(newZone);
                }

                this.closeModal();
            }
        }))
    })
</script>
@endsection