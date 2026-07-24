@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-32" x-data="{
    autoDelivery: true,
    showModal: false,
    newZoneName: '',
    newZoneFee: ''
}">
    <!-- Top Nav -->
    <div class="px-6 py-4 flex items-center border-b border-gray-100 bg-white sticky top-0 z-10 shadow-sm">
        <button onclick="window.history.back()" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="ml-4 text-lg font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="px-6 py-6 space-y-6 overflow-y-auto flex-grow">

        <!-- Toggle Automatic Delivery -->
        <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <div class="font-bold text-gray-900">Auto-Calculate Delivery</div>
                <div class="text-sm text-gray-500 mt-1">Add fees automatically at checkout</div>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoDelivery = !autoDelivery" :class="autoDelivery ? 'bg-green-500' : 'bg-gray-200'" class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors focus:outline-none">
                <span :class="autoDelivery ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <div x-show="autoDelivery" x-transition class="space-y-4">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Active Zones</h2>

            <!-- Zone Card -->
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-900">Lagos Mainland</div>
                    <div class="text-xs text-gray-500 mt-1">Ikeja, Surulere, Yaba...</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-900">₦2,500</div>
                    <button class="text-xs text-blue-600 font-medium mt-1">Edit</button>
                </div>
            </div>

            <!-- Zone Card -->
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-900">Lagos Island</div>
                    <div class="text-xs text-gray-500 mt-1">Lekki, VI, Ikoyi...</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-900">₦4,000</div>
                    <button class="text-xs text-blue-600 font-medium mt-1">Edit</button>
                </div>
            </div>

            <!-- Zone Card -->
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-900">Outside Lagos</div>
                    <div class="text-xs text-gray-500 mt-1">All other states</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-900">₦6,000</div>
                    <button class="text-xs text-blue-600 font-medium mt-1">Edit</button>
                </div>
            </div>
        </div>

    </div>

    <!-- Floating Action Button -->
    <button x-show="autoDelivery" @click="showModal = true" class="absolute bottom-8 right-6 bg-black text-white px-6 py-4 rounded-full flex items-center justify-center shadow-lg shadow-gray-500/50 hover:bg-gray-800 transition-transform hover:scale-105 z-10 font-semibold">
        <i class="fas fa-plus mr-2"></i> Add Zone
    </button>


    <!-- Add Zone Modal -->
    <div x-show="showModal" x-cloak class="absolute inset-0 z-50 flex items-end sm:items-center justify-center">
        <!-- Backdrop -->
        <div x-show="showModal" x-transition.opacity class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

        <!-- Modal Content -->
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full sm:translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 opacity-0" class="relative w-full sm:w-11/12 bg-white rounded-t-3xl sm:rounded-3xl p-6 sm:mb-8 shadow-2xl flex flex-col">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mb-6 mx-auto sm:hidden"></div>

            <h2 class="text-xl font-bold text-gray-900 mb-6">Add Delivery Zone</h2>

            <div class="space-y-4 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Zone Name</label>
                    <input type="text" x-model="newZoneName" placeholder="e.g. Abuja Environs" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-bold">₦</span>
                        </div>
                        <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all text-lg font-semibold">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Locations (Optional)</label>
                    <select class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all text-gray-500">
                        <option>Select States or LGAs...</option>
                        <option>Abuja (FCT)</option>
                        <option>Kano</option>
                        <option>Rivers</option>
                    </select>
                </div>
            </div>

            <div class="w-full space-y-3 mt-auto">
                <button @click="showModal = false" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all flex justify-center items-center">
                    Save Zone
                </button>
                <button @click="showModal = false" class="w-full bg-white text-gray-600 font-medium py-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition-all">
                    Cancel
                </button>
            </div>
        </div>
    </div>

</div>
@endsection