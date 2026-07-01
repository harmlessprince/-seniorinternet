@extends('shopsynch.layouts.app')

@section('title', 'Settings')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
    <i class="fas fa-home text-xl"></i>
</a>
@endsection

@section('content')
<div x-data="settingsFlow()" class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Delivery Settings</h1>

    <!-- Global Toggle -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-800">Automatic Delivery Calculation</h2>
            <p class="text-xs text-gray-500 mt-1">Add fees to checkout automatically</p>
        </div>
        <!-- Toggle Switch -->
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" x-model="autoCalculate" class="sr-only peer">
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
        </label>
    </div>

    <!-- Zones List -->
    <div x-show="autoCalculate" x-collapse class="space-y-4">
        <div class="flex justify-between items-center border-b pb-2">
            <h3 class="font-semibold text-gray-800">Delivery Zones</h3>
        </div>

        <template x-for="(zone, index) in zones" :key="index">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <div class="font-medium text-gray-800" x-text="zone.name"></div>
                    <div class="text-xs text-gray-500" x-text="zone.locations"></div>
                </div>
                <div class="font-bold text-blue-600" x-text="'₦' + zone.fee"></div>
            </div>
        </template>

        <!-- Empty State -->
        <div x-show="zones.length === 0" class="text-center py-6 text-gray-500 text-sm border-2 border-dashed border-gray-200 rounded-xl">
            No delivery zones configured.<br>Customers will not be charged for delivery.
        </div>
    </div>

    <!-- Floating Action Button for Add Zone -->
    <div x-show="autoCalculate" class="absolute bottom-6 right-6">
        <button @click="showModal = true" class="flex items-center justify-center w-14 h-14 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 transition-transform duration-200">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.away="showModal = false" class="bg-white w-full max-w-sm rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-5 py-4 border-b flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-800">Add Delivery Zone</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
            </div>

            <div class="p-5 overflow-y-auto space-y-4 flex-grow">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" x-model="newZone.name" placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <input type="number" x-model="newZone.fee" placeholder="3000" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Locations Covered</label>
                    <textarea x-model="newZone.locations" placeholder="e.g. Lekki, Ikoyi, V.I (Optional)" rows="2" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border"></textarea>
                </div>
            </div>

            <div class="p-4 border-t bg-gray-50 flex justify-end space-x-3">
                <button @click="showModal = false" class="px-4 py-2 text-gray-600 font-medium hover:bg-gray-200 rounded-lg transition">Cancel</button>
                <button @click="saveZone()" :disabled="!newZone.name || !newZone.fee" :class="{'opacity-50 cursor-not-allowed': !newZone.name || !newZone.fee}" class="px-4 py-2 bg-blue-600 text-white font-bold rounded-lg shadow hover:bg-blue-700 transition">Save Zone</button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('settingsFlow', () => ({
            autoCalculate: true,
            showModal: false,
            zones: [
                { name: 'Lagos Mainland', fee: '2500', locations: 'Ikeja, Surulere, Yaba' },
                { name: 'Lagos Island', fee: '4000', locations: 'Lekki, Ikoyi, V.I' }
            ],
            newZone: { name: '', fee: '', locations: '' },

            saveZone() {
                if (this.newZone.name && this.newZone.fee) {
                    this.zones.push({...this.newZone});
                    this.newZone = { name: '', fee: '', locations: '' };
                    this.showModal = false;
                }
            }
        }))
    })
</script>
@endsection