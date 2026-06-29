@extends('shopsynch.layout')

@section('content')
<div x-data="deliverySettings()" class="flex flex-col h-full bg-gray-50 min-h-screen relative pb-24">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm flex items-center border-b border-gray-100 z-10 sticky top-0">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>

    <div class="p-6 space-y-6">
        <!-- Master Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-gray-900">Automatic Calculation</h2>
                <p class="text-gray-500 text-xs mt-1">Add fees to customer checkout</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="isEnabled = !isEnabled"
                    :class="isEnabled ? 'bg-black' : 'bg-gray-200'"
                    class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors focus:outline-none">
                <span :class="isEnabled ? 'translate-x-6' : 'translate-x-1'"
                      class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <!-- Zones List -->
        <div x-show="isEnabled" x-transition class="space-y-4">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Active Zones</h3>

            <!-- Zone Card 1 -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-bold text-gray-900 text-lg">Lagos Mainland</h4>
                    <p class="font-bold text-black bg-gray-100 px-3 py-1 rounded-lg">₦2,500</p>
                </div>
                <p class="text-gray-500 text-sm mb-4">Includes: Ikeja, Yaba, Surulere</p>
                <div class="border-t border-gray-100 pt-3 flex justify-end">
                    <button class="text-blue-600 text-sm font-medium"><i class="fa-solid fa-pen mr-1"></i> Edit</button>
                </div>
            </div>

            <!-- Zone Card 2 -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-bold text-gray-900 text-lg">Lagos Island</h4>
                    <p class="font-bold text-black bg-gray-100 px-3 py-1 rounded-lg">₦4,000</p>
                </div>
                <p class="text-gray-500 text-sm mb-4">Includes: Lekki, VI, Ikoyi</p>
                <div class="border-t border-gray-100 pt-3 flex justify-end">
                    <button class="text-blue-600 text-sm font-medium"><i class="fa-solid fa-pen mr-1"></i> Edit</button>
                </div>
            </div>

            <!-- Zone Card 3 -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 relative overflow-hidden group">
                <div class="flex justify-between items-start mb-2">
                    <h4 class="font-bold text-gray-900 text-lg">Outside Lagos</h4>
                    <p class="font-bold text-black bg-gray-100 px-3 py-1 rounded-lg">₦6,000</p>
                </div>
                <p class="text-gray-500 text-sm mb-4">All other states</p>
                <div class="border-t border-gray-100 pt-3 flex justify-end">
                    <button class="text-blue-600 text-sm font-medium"><i class="fa-solid fa-pen mr-1"></i> Edit</button>
                </div>
            </div>
        </div>

        <!-- Empty State (if enabled but no zones) -->
        <div x-show="isEnabled && false" class="text-center py-10 bg-white rounded-xl border border-dashed border-gray-300">
            <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-map-location-dot text-gray-400"></i>
            </div>
            <h3 class="text-gray-900 font-bold">No delivery zones</h3>
            <p class="text-gray-500 text-sm mt-1">Add a zone to start charging for delivery.</p>
        </div>
    </div>

    <!-- Floating Action Button -->
    <a href="{{ route('shopsynch.merchant.delivery-add') }}" x-show="isEnabled" x-transition
       class="absolute bottom-8 right-6 bg-black text-white px-6 py-4 rounded-full flex items-center shadow-xl hover:bg-gray-800 transition-transform transform hover:scale-105 z-20">
        <i class="fa-solid fa-plus mr-2"></i> <span class="font-bold">Add Zone</span>
    </a>
</div>

<script>
function deliverySettings() {
    return {
        isEnabled: true
    }
}
</script>
@endsection
