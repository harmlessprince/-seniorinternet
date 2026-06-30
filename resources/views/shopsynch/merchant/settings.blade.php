@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{
        autoCalculate: true,
        showZoneModal: false,
        newZoneName: '',
        newZoneFee: '',
        saveZone() {
            if(this.newZoneName && this.newZoneFee) {
                // Mock saving
                this.showZoneModal = false;
                this.newZoneName = '';
                this.newZoneFee = '';
            }
        }
    }" class="flex-1 flex flex-col h-full bg-gray-50 relative">

    <!-- Top Navigation Bar -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 bg-gray-50 rounded-full mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="font-bold text-gray-900 text-lg">Delivery Settings</h1>
    </div>

    <div class="p-4 space-y-6 flex-1 pb-24">

        <!-- Master Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-sm">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1 pr-4">Automatically add delivery fees to customer checkout based on their location.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalculate = !autoCalculate" :class="{'bg-primary': autoCalculate, 'bg-gray-300': !autoCalculate}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none">
                <span :class="{'translate-x-5': autoCalculate, 'translate-x-0': !autoCalculate}" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="autoCalculate" x-transition.opacity>
            <h3 class="font-bold text-gray-800 mb-3 px-1">Active Delivery Zones</h3>

            <div class="space-y-3">
                <!-- Zone 1 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">Lagos Mainland</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Ikeja, Yaba, Surulere, etc.</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="font-bold text-primary">₦2,500</span>
                        <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-900 transition-colors">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>

                <!-- Zone 2 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">Lagos Island</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Lekki, VI, Ikoyi, Ajah</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="font-bold text-primary">₦4,000</span>
                        <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-900 transition-colors">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>

                <!-- Zone 3 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-gray-900 text-sm">Outside Lagos</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Other States</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="font-bold text-primary">₦6,000</span>
                        <button class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 hover:text-gray-900 transition-colors">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <div x-show="autoCalculate" x-transition class="absolute bottom-6 left-0 right-0 px-6 z-20">
        <button @click="showZoneModal = true" class="w-full bg-gray-900 text-white font-bold py-4 rounded-2xl shadow-xl shadow-gray-900/30 flex items-center justify-center space-x-2 transition-transform active:scale-95">
            <i class="fas fa-plus"></i>
            <span>Add New Zone</span>
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showZoneModal" style="display: none;" class="absolute inset-0 z-30 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="showZoneModal" x-transition.opacity @click="showZoneModal = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div x-show="showZoneModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="relative bg-white rounded-t-3xl w-full flex flex-col shadow-2xl">

            <div class="flex justify-center pt-3 pb-1">
                <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
            </div>

            <div class="px-6 py-4 pb-8 flex flex-col">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">New Delivery Zone</h2>
                    <button @click="showZoneModal = false" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                        <input type="text" x-model="newZoneName" placeholder="e.g. Abuja Central" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">₦</span>
                            <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full rounded-xl border-gray-300 border pl-8 pr-4 py-3.5 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Advanced)</label>
                        <button class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-gray-50 text-left text-gray-500 flex justify-between items-center">
                            <span>Select States/LGAs</span>
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-8">
                    <button @click="saveZone" :disabled="!newZoneName || !newZoneFee" :class="{ 'opacity-50 cursor-not-allowed': !newZoneName || !newZoneFee }" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 transition-transform active:scale-95">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection