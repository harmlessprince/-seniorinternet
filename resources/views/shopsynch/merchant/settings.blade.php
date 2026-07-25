@extends('shopsynch.layouts.app')

@section('content')
<div class="flex flex-col h-screen bg-gray-50" x-data="settingsData()">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm z-10 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800 mr-4">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        <!-- Master Toggle -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-800">Auto-Calculate Delivery</p>
                <p class="text-xs text-gray-500 mt-1">Add fees to customer checkout</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalculate = !autoCalculate" :class="autoCalculate ? 'bg-blue-600' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span :class="autoCalculate ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <div x-show="autoCalculate" x-transition>
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Your Delivery Zones</h2>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="font-bold text-gray-800" x-text="zone.name"></p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="font-bold text-blue-600">₦<span x-text="zone.fee"></span></span>
                            <button class="text-gray-400 hover:text-red-500"><i class="far fa-trash-alt"></i></button>
                        </div>
                    </div>
                </template>

                <template x-if="zones.length === 0">
                    <div class="text-center py-8 text-gray-500 bg-white rounded-xl border border-dashed border-gray-300">
                        No delivery zones set up yet.
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div x-show="autoCalculate" class="absolute bottom-6 right-6">
        <button @click="showAddZoneModal = true" class="bg-blue-600 text-white rounded-full w-16 h-16 shadow-lg shadow-blue-300 flex justify-center items-center hover:bg-blue-700 transition-transform hover:scale-105 transform active:scale-95">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddZoneModal" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showAddZoneModal = false" x-transition.opacity></div>

        <div class="bg-white w-full rounded-t-3xl p-6 relative z-10 flex flex-col"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 flex-shrink-0"></div>

            <h2 class="text-xl font-bold text-gray-800 mb-6">Add Delivery Zone</h2>

            <div class="space-y-4 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="e.g. 3000" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>
            </div>

            <button @click="addZone" :disabled="!newZoneName || !newZoneFee" :class="(!newZoneName || !newZoneFee) ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white'" class="w-full py-4 rounded-xl font-bold text-lg shadow-sm">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    function settingsData() {
        return {
            autoCalculate: true,
            showAddZoneModal: false,
            newZoneName: '',
            newZoneFee: '',
            zones: [
                { name: 'Lagos Mainland', fee: '2500' },
                { name: 'Lagos Island', fee: '4000' },
                { name: 'Outside Lagos', fee: '6000' }
            ],

            addZone() {
                if(!this.newZoneName || !this.newZoneFee) return;

                this.zones.push({
                    name: this.newZoneName,
                    fee: this.newZoneFee
                });

                this.newZoneName = '';
                this.newZoneFee = '';
                this.showAddZoneModal = false;
            }
        }
    }
</script>
@endsection
