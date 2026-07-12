@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settingsData()" class="flex flex-col h-full bg-gray-50 pb-20">
    <!-- Header -->
    <header class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/merchant/dashboard" class="text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900 flex-grow">Delivery Settings</h1>
    </header>

    <main class="flex-grow p-4 overflow-y-auto">
        <!-- Main Toggle -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery fees based on customer's location at checkout.</p>
            </div>

            <!-- Custom Toggle -->
            <button @click="autoCalculate = !autoCalculate"
                    class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors flex-shrink-0"
                    :class="autoCalculate ? 'bg-green-500' : 'bg-gray-300'">
                <span class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform"
                      :class="autoCalculate ? 'translate-x-6' : 'translate-x-1'"></span>
            </button>
        </div>

        <div x-show="autoCalculate" x-transition>
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Active Zones</h3>

            <div class="space-y-3">
                <!-- Zone List -->
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-green-500 mr-3 text-lg"></i>
                            <div>
                                <h4 class="font-bold text-gray-800 text-sm" x-text="zone.name"></h4>
                                <p class="text-xs text-gray-500" x-text="zone.locations"></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-6 bg-white rounded-xl border border-dashed border-gray-300">
                    <p class="text-gray-500 text-sm">No zones configured yet.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- FAB for Creating Zone -->
    <div x-show="autoCalculate" class="absolute bottom-6 right-6 z-10">
        <button @click="showModal = true" class="bg-gray-900 text-white px-5 py-3 rounded-full shadow-lg flex items-center justify-center font-bold hover:bg-black transition-transform transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i> Add Zone
        </button>
    </div>

    <!-- Add Zone Drawer/Modal -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="showModal = false" x-transition.opacity></div>

        <!-- Drawer Content -->
        <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 relative z-10 max-h-[90vh] flex flex-col"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add New Zone</h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="overflow-y-auto no-scrollbar flex-grow space-y-5 pb-4">
                <!-- Zone Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border">
                </div>

                <!-- Delivery Fee -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 font-bold">₦</div>
                        <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 pl-10 pr-4 bg-gray-50 border">
                    </div>
                </div>

                <!-- Targeted Locations -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Covered Locations</label>
                    <textarea x-model="newZone.locations" rows="2" placeholder="e.g. Lekki, Ikoyi, Victoria Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border"></textarea>
                    <p class="text-xs text-gray-500 mt-1">If customer's address contains these keywords, this fee applies.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 mt-auto">
                <button @click="saveZone" :disabled="!isFormValid" :class="isFormValid ? 'bg-gray-900 hover:bg-black text-white' : 'bg-gray-300 text-gray-500 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg shadow-md transition-colors">
                    Save Zone
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function settingsData() {
        return {
            autoCalculate: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', locations: 'Ikeja, Surulere, Yaba', fee: 2500 },
                { name: 'Lagos Island', locations: 'Lekki, VI, Ikoyi', fee: 4000 },
                { name: 'Outside Lagos', locations: 'Abuja, PH, Ibadan', fee: 6000 }
            ],
            newZone: {
                name: '',
                fee: '',
                locations: ''
            },

            get isFormValid() {
                return this.newZone.name.trim() !== '' && this.newZone.fee > 0;
            },

            saveZone() {
                if (!this.isFormValid) return;

                this.zones.push({
                    name: this.newZone.name,
                    fee: parseInt(this.newZone.fee),
                    locations: this.newZone.locations || 'All other areas'
                });

                // Reset form
                this.newZone = { name: '', fee: '', locations: '' };
                this.showModal = false;
            }
        }
    }
</script>
@endsection
