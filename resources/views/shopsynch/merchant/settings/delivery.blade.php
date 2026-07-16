@extends('shopsynch.layouts.app')

@section('header')
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-gray-900 px-2 py-1">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Delivery Settings</h1>
    <div class="w-8"></div>
@endsection

@section('content')
<div class="px-4 py-6 pb-24 h-full relative" x-data="deliverySettings()">

    <!-- Top Toggle -->
    <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm mb-6 flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500 mt-1">Add fees automatically at checkout.</p>
        </div>
        <!-- Toggle Switch -->
        <button
            @click="autoDelivery = !autoDelivery"
            class="w-12 h-6 rounded-full focus:outline-none transition-colors duration-300 ease-in-out relative"
            :class="autoDelivery ? 'bg-blue-600' : 'bg-gray-300'"
        >
            <div class="w-5 h-5 rounded-full bg-white shadow-md transform transition-transform duration-300 ease-in-out absolute top-0.5 left-0.5" :class="autoDelivery ? 'translate-x-6' : 'translate-x-0'"></div>
        </button>
    </div>

    <!-- Zones List -->
    <div x-show="autoDelivery" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0">
        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-3 px-1">Your Delivery Zones</h3>

        <div class="space-y-3">
            <template x-for="(zone, index) in zones" :key="index">
                <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900" x-text="zone.name"></h4>
                        <p class="text-xs text-gray-500 mt-0.5" x-text="zone.locations + ' locations'"></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-blue-700" x-text="'₦' + zone.fee.toLocaleString()"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- FAB for New Zone -->
    <button
        x-show="autoDelivery"
        @click="showModal = true"
        class="absolute bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition z-20 focus:outline-none focus:ring-4 focus:ring-blue-300"
    >
        <i class="fas fa-plus text-xl"></i>
    </button>

    <!-- Empty State when disabled -->
    <div x-show="!autoDelivery" class="text-center py-12 px-6">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-4">
            <i class="fas fa-motorcycle text-3xl"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Delivery Fees Disabled</h3>
        <p class="text-sm text-gray-500">Turn on auto-calculate to set up pricing rules based on your customer's location.</p>
    </div>

    <!-- Add Zone Modal (Slide up) -->
    <div
        x-show="showModal"
        class="fixed inset-0 z-40 bg-gray-900 bg-opacity-50 flex items-end justify-center"
        style="display: none;"
    >
        <div
            class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 pb-safe shadow-2xl relative"
            @click.away="showModal = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="transform translate-y-full"
            x-transition:enter-end="transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="transform translate-y-0"
            x-transition:leave-end="transform translate-y-full"
        >
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button @click="showModal = false" class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 flex items-center justify-center hover:bg-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form @submit.prevent="saveZone" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Lagos Island" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZoneFee" placeholder="3000" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Locations</label>
                    <div class="text-xs text-gray-500 mb-2">Select areas covered by this fee.</div>
                    <select class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none">
                        <option>All Lagos</option>
                        <option>Island Only</option>
                        <option>Mainland Only</option>
                        <option>Outside Lagos</option>
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-xl text-lg px-5 py-4 text-center shadow-md transition" :disabled="!newZoneName || !newZoneFee">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('deliverySettings', () => ({
            autoDelivery: true,
            showModal: false,
            newZoneName: '',
            newZoneFee: '',
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: 'Ikeja, Yaba, Surulere...' },
                { name: 'Lagos Island', fee: 3500, locations: 'Lekki, VI, Ikoyi...' },
                { name: 'Outside Lagos', fee: 6000, locations: 'Abuja, PH, Kano...' }
            ],

            saveZone() {
                if (this.newZoneName && this.newZoneFee) {
                    this.zones.push({
                        name: this.newZoneName,
                        fee: parseInt(this.newZoneFee),
                        locations: 'Custom Selection'
                    });
                    this.newZoneName = '';
                    this.newZoneFee = '';
                    this.showModal = false;
                }
            }
        }))
    })
</script>
@endsection
