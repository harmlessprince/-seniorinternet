@extends('shopsynch.layout')

@section('header')
    <h1 class="text-xl font-bold">Delivery Setup</h1>
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-800"><i class="fas fa-times"></i></a>
@endsection

@section('content')
<div x-data="deliverySettings()" class="p-4 relative min-h-screen pb-24">

    <!-- Global Toggle -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-6">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Add fee to checkout based on location.</p>
        </div>
        <!-- Toggle Switch -->
        <button @click="enabled = !enabled" :class="enabled ? 'bg-green-500' : 'bg-gray-300'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
            <span aria-hidden="true" :class="enabled ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
        </button>
    </div>

    <!-- Active Zones List -->
    <div x-show="enabled" x-transition.opacity>
        <h3 class="font-bold text-gray-900 mb-3 px-1">Your Delivery Zones</h3>

        <div class="space-y-3 mb-6">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <p class="font-bold text-gray-900" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        <button class="text-gray-400 hover:text-gray-600"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Add New Zone Button -->
        <button @click="showModal = true" class="w-full border-2 border-dashed border-gray-300 rounded-xl p-4 text-center hover:bg-gray-50 transition-colors flex items-center justify-center space-x-2">
            <i class="fas fa-plus text-green-600"></i>
            <span class="font-semibold text-gray-700">Add New Zone</span>
        </button>
    </div>

    <!-- Empty State / Disabled State -->
    <div x-show="!enabled" class="text-center py-10 px-4">
        <i class="fas fa-map-marked-alt text-5xl text-gray-200 mb-4"></i>
        <p class="text-gray-500 text-sm">Enable automatic delivery to let customers see shipping costs before they pay.</p>
    </div>


    <!-- Add Zone Modal -->
    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black bg-opacity-50">
        <div @click.away="showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-full" class="bg-white w-full max-w-md rounded-t-2xl sm:rounded-2xl p-5 h-[80vh] flex flex-col">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Add New Zone</h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 text-xl"><i class="fas fa-times"></i></button>
            </div>

            <div class="flex-1 overflow-y-auto space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g., Lagos Island" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-gray-500 text-lg">₦</span>
                        <input type="number" x-model="newZone.fee" placeholder="0" class="w-full pl-8 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Covered Locations</label>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 max-h-48 overflow-y-auto space-y-2">
                        <!-- Mock Locations -->
                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer">
                            <input type="checkbox" checked class="form-checkbox h-5 w-5 text-green-600 rounded">
                            <span class="text-sm font-medium">Lekki</span>
                        </label>
                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer">
                            <input type="checkbox" checked class="form-checkbox h-5 w-5 text-green-600 rounded">
                            <span class="text-sm font-medium">Victoria Island (VI)</span>
                        </label>
                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer">
                            <input type="checkbox" checked class="form-checkbox h-5 w-5 text-green-600 rounded">
                            <span class="text-sm font-medium">Ikoyi</span>
                        </label>
                        <label class="flex items-center space-x-3 p-2 hover:bg-white rounded cursor-pointer">
                            <input type="checkbox" class="form-checkbox h-5 w-5 text-green-600 rounded">
                            <span class="text-sm font-medium">Ajah</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <button @click="saveZone" class="w-full bg-green-600 hover:bg-green-700 py-4 rounded-xl text-white font-bold text-lg shadow-sm transition-colors">
                    Save Zone
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            enabled: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 12 },
                { name: 'Lagos Island', fee: 4000, locations: 4 },
                { name: 'Outside Lagos', fee: 6000, locations: 35 }
            ],
            newZone: {
                name: '',
                fee: ''
            },

            saveZone() {
                if(this.newZone.name && this.newZone.fee) {
                    this.zones.push({
                        name: this.newZone.name,
                        fee: parseInt(this.newZone.fee),
                        locations: 3 // Mock count
                    });
                    this.showModal = false;
                    this.newZone = { name: '', fee: '' };
                }
            }
        }))
    })
</script>
@endsection

@section('bottom-nav')
<div class="flex justify-around items-center pt-2">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-green-600 transition-colors">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-green-600">
        <i class="fas fa-truck text-xl mb-1"></i>
        <span class="text-[10px] font-semibold">Delivery</span>
    </a>
</div>
@endsection