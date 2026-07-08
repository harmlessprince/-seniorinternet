@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-20 overflow-y-auto" x-data="deliverySettings()">

    <!-- Header -->
    <div class="bg-white px-6 pt-8 pb-6 shadow-sm border-b border-gray-100 sticky top-0 z-20">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage where you deliver and how much it costs.</p>
    </div>

    <div class="px-4 py-6 space-y-6 flex-grow">

        <!-- Global Toggle -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Automatically add delivery fees at checkout based on location.</p>
            </div>
            <!-- Toggle Switch (Alpine) -->
            <button @click="autoCalc = !autoCalc" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none" :class="autoCalc ? 'bg-indigo-600' : 'bg-gray-200'" role="switch" aria-checked="true">
                <span aria-hidden="true" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out" :class="autoCalc ? 'translate-x-5' : 'translate-x-0'"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalc" x-transition.opacity>
            <h2 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider px-2">Delivery Zones</h2>

            <div class="space-y-3">
                <template x-for="(zone, index) in zones" :key="index">
                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm" x-text="zone.name"></h4>
                            <p class="text-xs text-gray-500 mt-0.5"><span x-text="zone.locations.length"></span> location(s) assigned</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-indigo-600" x-text="'₦' + zone.fee.toLocaleString()"></p>
                            <button @click="editZone(index)" class="text-xs font-semibold text-gray-400 hover:text-indigo-600 mt-1">Edit</button>
                        </div>
                    </div>
                </template>

                <div x-show="zones.length === 0" class="text-center py-8">
                    <p class="text-sm text-gray-500">No delivery zones set up yet.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 pb-8">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.delivery-settings') }}" class="flex flex-col items-center text-indigo-600">
            <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-gear text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Floating Action Button for Adding Zones -->
    <div x-show="autoCalc" class="absolute bottom-24 right-6 z-20">
        <button @click="openModal()" class="w-14 h-14 bg-indigo-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-indigo-700 hover:scale-105 transition-transform">
            <i class="fa-solid fa-plus text-xl"></i>
        </button>
    </div>

    <!-- Add/Edit Zone Modal -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center bg-gray-900/50 backdrop-blur-sm" style="display: none;">
        <div class="w-full max-w-md bg-white rounded-t-3xl sm:rounded-3xl p-6 relative flex flex-col max-h-[90vh]"
             x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             @click.away="closeModal()">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900" x-text="editIndex !== null ? 'Edit Zone' : 'New Zone'"></h2>
                <button @click="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="flex-grow overflow-y-auto pb-4">
                <form @submit.prevent="saveZone" class="space-y-4">

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="currentZone.name" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 text-sm" placeholder="e.g. Lagos Island">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <input type="number" x-model="currentZone.fee" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 text-sm font-bold" placeholder="2500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Locations</label>
                        <textarea x-model="locationsText" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 text-sm h-24" placeholder="Enter states or LGAs separated by commas (e.g. Lekki, Ikoyi, Victoria Island)"></textarea>
                        <p class="text-[10px] text-gray-500 mt-1">Customers entering these locations will be charged this fee.</p>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 mt-4">
                        Save Zone
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    function deliverySettings() {
        return {
            autoCalc: true,
            isModalOpen: false,
            editIndex: null,
            zones: [
                { name: 'Lagos Mainland', fee: 2500, locations: ['Yaba', 'Surulere', 'Ikeja'] },
                { name: 'Lagos Island', fee: 4000, locations: ['Lekki', 'Ikoyi', 'Victoria Island'] },
                { name: 'Outside Lagos', fee: 6000, locations: ['Abuja', 'Port Harcourt', 'Ibadan'] }
            ],
            currentZone: { name: '', fee: '', locations: [] },
            locationsText: '',

            openModal() {
                this.editIndex = null;
                this.currentZone = { name: '', fee: '', locations: [] };
                this.locationsText = '';
                this.isModalOpen = true;
            },

            editZone(index) {
                this.editIndex = index;
                this.currentZone = { ...this.zones[index] };
                this.locationsText = this.currentZone.locations.join(', ');
                this.isModalOpen = true;
            },

            closeModal() {
                this.isModalOpen = false;
            },

            saveZone() {
                // Parse locations
                this.currentZone.locations = this.locationsText.split(',').map(l => l.trim()).filter(l => l !== '');
                this.currentZone.fee = Number(this.currentZone.fee);

                if (this.editIndex !== null) {
                    this.zones[this.editIndex] = { ...this.currentZone };
                } else {
                    this.zones.push({ ...this.currentZone });
                }
                this.closeModal();
            }
        }
    }
</script>
@endsection