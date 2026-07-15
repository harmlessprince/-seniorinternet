@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-20 relative" x-data="deliverySettingsData()">

    <!-- Top Bar -->
    <div class="bg-white p-4 shadow-sm z-10 sticky top-0 flex items-center">
        <h1 class="text-xl font-bold text-gray-900 flex-grow">Delivery Settings</h1>
    </div>

    <div class="p-4 flex-grow overflow-y-auto">

        <!-- Main Toggle -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between mb-6">
            <div>
                <h2 class="text-sm font-bold text-gray-900">Auto-Calculate Delivery</h2>
                <p class="text-xs text-gray-500 mt-1">Add fees automatically at checkout</p>
            </div>

            <!-- Toggle Switch -->
            <button
                @click="isAutoDeliveryEnabled = !isAutoDeliveryEnabled"
                class="w-12 h-6 rounded-full focus:outline-none transition-colors duration-200 ease-in-out relative"
                :class="isAutoDeliveryEnabled ? 'bg-green-500' : 'bg-gray-300'"
            >
                <div class="w-5 h-5 bg-white rounded-full shadow absolute top-0.5 transition-transform duration-200 ease-in-out"
                     :class="isAutoDeliveryEnabled ? 'transform translate-x-6' : 'transform translate-x-0.5'">
                </div>
            </button>
        </div>

        <div x-show="isAutoDeliveryEnabled" x-transition.opacity>
            <h2 class="text-sm font-bold text-gray-800 mb-3 ml-1">Delivery Zones</h2>

            <div class="space-y-3">
                <!-- Zone List -->
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-bold text-gray-900" x-text="zone.name"></p>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations.length + ' locations selected'"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-green-600" x-text="'₦' + zone.fee.toLocaleString()"></p>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-8 text-gray-400 text-sm">
                    No zones configured yet.
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-24 right-6 z-20" x-show="isAutoDeliveryEnabled" x-transition.opacity>
        <button @click="openZoneModal = true" class="bg-gray-900 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:bg-black active:scale-95 transition-transform focus:outline-none">
            <i class="fa-solid fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('shopsynch.merchant.dashboard.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-clipboard-list mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="flex flex-col items-center text-green-600">
            <i class="fa-solid fa-gear mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Add Zone Modal Drawer -->
    <div x-show="openZoneModal" class="absolute inset-0 z-50 flex flex-col justify-end" style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="openZoneModal = false" x-show="openZoneModal" x-transition.opacity></div>

        <!-- Drawer Content -->
        <div class="bg-white w-full rounded-t-3xl relative flex flex-col max-h-[90%] overflow-y-auto" x-show="openZoneModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full" x-transition:enter-end="transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-y-0" x-transition:leave-end="transform translate-y-full">

            <div class="p-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white z-10 rounded-t-3xl">
                <h3 class="text-lg font-bold text-gray-900">Add Delivery Zone</h3>
                <button @click="openZoneModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="p-6 space-y-5 flex-grow">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="0.00" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select States/LGAs (Optional)</label>
                    <div class="border border-gray-200 rounded-md bg-gray-50 h-32 overflow-y-auto p-2">
                        <!-- Mock Multi-select list -->
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="l1" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="l1" class="ml-2 block text-sm text-gray-900">Lekki</label>
                        </div>
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="l2" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="l2" class="ml-2 block text-sm text-gray-900">Victoria Island</label>
                        </div>
                        <div class="flex items-center mb-2">
                            <input type="checkbox" id="l3" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                            <label for="l3" class="ml-2 block text-sm text-gray-900">Ikoyi</label>
                        </div>
                    </div>
                </div>

                <button
                    @click="saveZone()"
                    :disabled="!isZoneFormValid"
                    class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-all duration-200 mt-4 flex justify-center items-center"
                    :class="{ 'bg-gray-900 hover:bg-black': isZoneFormValid, 'bg-gray-300 cursor-not-allowed': !isZoneFormValid }"
                >
                    <span x-show="!isSavingZone">Save Zone</span>
                    <span x-show="isSavingZone" style="display: none;">
                        <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Saving...
                    </span>
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function deliverySettingsData() {
        return {
            isAutoDeliveryEnabled: true,
            openZoneModal: false,

            // Mock initial zones
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: ['Ikeja', 'Surulere'] },
                { name: 'Lagos Island', fee: 4000, locations: ['Lekki', 'VI'] }
            ],

            newZoneName: '',
            newZoneFee: '',
            isSavingZone: false,

            get isZoneFormValid() {
                return this.newZoneName.trim() !== '' && this.newZoneFee > 0;
            },

            saveZone() {
                if (!this.isZoneFormValid) return;

                this.isSavingZone = true;

                setTimeout(() => {
                    this.zones.push({
                        name: this.newZoneName,
                        fee: parseFloat(this.newZoneFee),
                        locations: ['Mock Location'] // Mocking the selected locations
                    });

                    this.isSavingZone = false;
                    this.openZoneModal = false;

                    // Reset form
                    this.newZoneName = '';
                    this.newZoneFee = '';
                }, 800);
            }
        }
    }
</script>
@endsection