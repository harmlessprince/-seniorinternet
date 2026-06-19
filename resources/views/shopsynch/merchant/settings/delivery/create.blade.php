@extends('shopsynch.layouts.app')

@section('title', 'Add Delivery Zone')

@section('content')
<div class="p-6 h-full bg-gray-50 relative pb-24" x-data="{ zoneName: '', fee: '', state: '' }">

    <!-- Header -->
    <div class="flex items-center space-x-3 mb-6">
        <button onclick="window.location.href='/shopsynch/settings/delivery'" class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-600 shadow-sm border border-gray-200">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800">Add New Zone</h1>
    </div>

    <!-- Form -->
    <form @submit.prevent="window.location.href='/shopsynch/settings/delivery'" class="space-y-6">

        <!-- Zone Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
            <input type="text" x-model="zoneName" required placeholder="e.g. Lagos Island" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-lg">
            <p class="text-xs text-gray-500 mt-1">A name to help you identify this delivery area.</p>
        </div>

        <!-- Delivery Fee -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">₦</span>
                </div>
                <input type="number" x-model="fee" required placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm p-3 pl-8 border focus:ring-blue-500 focus:border-blue-500 text-lg">
            </div>
            <p class="text-xs text-gray-500 mt-1">Amount to charge customers in this zone.</p>
        </div>

        <!-- Location Targeting (Simplified Advanced Option) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <h3 class="font-bold text-gray-800 mb-3">Target Locations</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="state" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Ogun">Ogun</option>
                        <option value="Oyo">Oyo</option>
                        <option value="Rivers">Rivers</option>
                    </select>
                </div>

                <!-- Show LGAs if Lagos is selected (Mock implementation) -->
                <div x-show="state === 'Lagos'" x-transition>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specific LGAs (Optional)</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2 border border-gray-200 rounded-lg bg-gray-50">
                        <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded text-sm cursor-pointer hover:border-blue-500">
                            <input type="checkbox" class="text-blue-600 focus:ring-blue-500 rounded border-gray-300">
                            <span>Eti-Osa</span>
                        </label>
                        <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded text-sm cursor-pointer hover:border-blue-500">
                            <input type="checkbox" class="text-blue-600 focus:ring-blue-500 rounded border-gray-300">
                            <span>Ikeja</span>
                        </label>
                        <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded text-sm cursor-pointer hover:border-blue-500">
                            <input type="checkbox" class="text-blue-600 focus:ring-blue-500 rounded border-gray-300">
                            <span>Surulere</span>
                        </label>
                        <label class="flex items-center space-x-2 bg-white p-2 border border-gray-200 rounded text-sm cursor-pointer hover:border-blue-500">
                            <input type="checkbox" class="text-blue-600 focus:ring-blue-500 rounded border-gray-300">
                            <span>Yaba</span>
                        </label>
                    </div>
                    <p class="text-[10px] text-gray-500 mt-1">Leave empty to apply to the entire state.</p>
                </div>
            </div>
        </div>

        <!-- Fixed Bottom Button -->
        <div class="absolute bottom-6 left-0 right-0 px-6 z-10">
            <button type="submit" :disabled="!zoneName || !fee" :class="{'opacity-50 cursor-not-allowed': !zoneName || !fee}" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-blue-700 transition duration-200 text-lg">
                Save Zone
            </button>
        </div>
    </form>

</div>
@endsection
