@extends('shopsynch.layouts.app')

@section('title', 'Settings - Delivery')

@section('content')
<div class="p-6" x-data="deliverySettingsFlow()">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Delivery Settings</h1>

    <!-- Toggle Auto Calc -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <div>
            <h3 class="text-sm font-bold text-gray-900">Automatic Delivery Calculation</h3>
            <p class="text-xs text-gray-500 mt-1">Add fees to customer's checkout based on their location.</p>
        </div>
        <!-- Simple Toggle -->
        <button @click="autoCalc = !autoCalc" :class="autoCalc ? 'bg-green-500' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
            <span :class="autoCalc ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Zones List -->
    <div x-show="autoCalc" x-transition.opacity>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Active Zones</h2>
        </div>

        <div class="space-y-3 mb-6">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm" x-text="zone.name"></p>
                        <p class="text-xs text-gray-500" x-text="zone.locations.join(', ') || 'All remaining areas'"></p>
                    </div>
                    <div class="flex items-center">
                        <p class="font-bold text-gray-900 text-sm mr-3" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button class="text-gray-400 hover:text-blue-500"><i class="fas fa-edit"></i></button>
                    </div>
                </div>
            </template>
        </div>

        <button @click="showAddModal = true" class="w-full bg-gray-100 text-gray-800 font-semibold rounded-lg p-4 border border-dashed border-gray-300 hover:bg-gray-200 transition flex items-center justify-center">
            <i class="fas fa-plus mr-2 text-gray-500"></i> Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddModal" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="showAddModal" x-transition.opacity @click="showAddModal = false" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Modal Content -->
        <div x-show="showAddModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="bg-white rounded-t-2xl p-6 relative z-10 w-full max-w-md mx-auto">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-5"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" x-model="newZone.fee" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Locations (LGAs/States)</label>
                <input type="text" x-model="newZone.locationsStr" placeholder="e.g. Lekki, Ikoyi, Victoria Island" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
                <p class="text-xs text-gray-500 mt-1">Separate locations with commas.</p>
            </div>

            <button @click="saveZone" :disabled="!newZone.name || !newZone.fee" :class="{'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee}" class="w-full bg-black text-white font-semibold rounded-lg p-4 shadow-md transition transform active:scale-95 flex justify-center items-center">
                <span x-show="!saving">Save Zone</span>
                <i x-show="saving" class="fas fa-spinner fa-spin"></i>
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettingsFlow', () => ({
            autoCalc: true,
            showAddModal: false,
            saving: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: ['Ikeja', 'Yaba', 'Surulere'] },
                { name: 'Lagos Island', fee: 4000, locations: ['Lekki', 'Victoria Island', 'Ikoyi'] },
                { name: 'Outside Lagos', fee: 6000, locations: ['Abuja', 'Port Harcourt', 'Others'] }
            ],
            newZone: {
                name: '',
                fee: '',
                locationsStr: ''
            },

            saveZone() {
                if (this.newZone.name && this.newZone.fee) {
                    this.saving = true;
                    setTimeout(() => {
                        this.zones.push({
                            name: this.newZone.name,
                            fee: parseInt(this.newZone.fee),
                            locations: this.newZone.locationsStr ? this.newZone.locationsStr.split(',').map(l => l.trim()) : []
                        });

                        this.newZone = { name: '', fee: '', locationsStr: '' };
                        this.saving = false;
                        this.showAddModal = false;
                    }, 500);
                }
            }
        }))
    });
</script>
@endsection

@section('navigation')
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-30 pb-safe">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-black">
        <i class="fas fa-cog text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection