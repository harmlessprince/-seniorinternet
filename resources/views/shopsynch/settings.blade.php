@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('content')
<div x-data="settings()" class="flex-grow flex flex-col relative h-full">
    <!-- Header -->
    <div class="bg-white shadow-sm z-10 pt-6 px-6 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
    </div>

    <!-- Main Content Area -->
    <div class="flex-grow overflow-y-auto px-6 py-6 pb-32">
        <h2 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">Delivery Zones & Fees</h2>

        <!-- Toggle Automatic Calculation -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6 flex justify-between items-center shadow-sm">
            <div>
                <p class="font-semibold text-gray-900">Auto Delivery Calculation</p>
                <p class="text-xs text-gray-500">Add fee to customer checkout based on zone</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalc = !autoCalc" :class="{'bg-black': autoCalc, 'bg-gray-200': !autoCalc}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                <span :class="{'translate-x-6': autoCalc, 'translate-x-1': !autoCalc}" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div class="space-y-4">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-900 text-lg" x-text="zone.name"></p>
                        <p class="text-sm text-gray-500" x-text="'Includes ' + zone.locations + ' locations'"></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">₦<span x-text="zone.fee"></span></p>
                        <button class="text-xs text-blue-600 font-medium mt-1">Edit</button>
                    </div>
                </div>
            </template>

            <div x-show="zones.length === 0" class="text-center py-8">
                <p class="text-gray-500">No delivery zones set up yet.</p>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-20 right-6 z-40">
        <button @click="openModal()" class="w-14 h-14 bg-black text-white rounded-full shadow-xl flex items-center justify-center hover:bg-gray-800 transform hover:scale-105 transition-all">
            <i class="fas fa-plus text-xl"></i>
        </button>
    </div>

    <!-- Add Zone Modal Drawer -->
    <div x-show="isModalOpen" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="isModalOpen" x-transition.opacity @click="closeModal()" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Drawer Panel -->
        <div x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="bg-white w-full rounded-t-3xl relative z-10 flex flex-col max-h-[90%]">

            <div class="p-6 overflow-y-auto flex-grow">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                    <button @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Mainland" class="w-full border-gray-300 rounded-lg p-3 border text-lg focus:ring-black focus:border-black">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full border-gray-300 rounded-lg p-3 border text-lg font-mono focus:ring-black focus:border-black">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Applicable Locations (Optional)</label>
                        <p class="text-xs text-gray-500 mb-2">Customers selecting these areas will be charged this fee.</p>
                        <div class="border border-gray-300 rounded-lg p-3 max-h-32 overflow-y-auto bg-gray-50">
                            <!-- Mock locations -->
                            <label class="flex items-center space-x-3 mb-2">
                                <input type="checkbox" class="form-checkbox h-5 w-5 text-black rounded">
                                <span class="text-gray-700">Yaba</span>
                            </label>
                            <label class="flex items-center space-x-3 mb-2">
                                <input type="checkbox" class="form-checkbox h-5 w-5 text-black rounded">
                                <span class="text-gray-700">Surulere</span>
                            </label>
                            <label class="flex items-center space-x-3">
                                <input type="checkbox" class="form-checkbox h-5 w-5 text-black rounded">
                                <span class="text-gray-700">Ikeja</span>
                            </label>
                        </div>
                    </div>

                    <button @click="saveZone()" :disabled="!isFormValid" :class="{'opacity-50': !isFormValid}" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg mt-4 text-lg">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 flex justify-between items-center z-30">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-home mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-box mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-cog mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>
</div>

<script>
    function settings() {
        return {
            autoCalc: true,
            isModalOpen: false,
            newZoneName: '',
            newZoneFee: '',

            zones: [
                { name: 'Lagos Mainland', fee: '2,500', locations: 8 },
                { name: 'Lagos Island', fee: '4,000', locations: 5 },
                { name: 'Outside Lagos', fee: '6,000', locations: 35 }
            ],

            get isFormValid() {
                return this.newZoneName.trim() !== '' && this.newZoneFee !== '';
            },

            openModal() {
                this.newZoneName = '';
                this.newZoneFee = '';
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
            },

            saveZone() {
                if(this.isFormValid) {
                    this.zones.push({
                        name: this.newZoneName,
                        fee: Number(this.newZoneFee).toLocaleString(),
                        locations: Math.floor(Math.random() * 10) + 1
                    });
                    this.closeModal();
                }
            }
        }
    }
</script>
@endsection
