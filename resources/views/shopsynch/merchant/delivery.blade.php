@extends('shopsynch.layouts.app')

@section('title', 'Delivery Settings - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col h-full bg-gray-50 relative" x-data="deliverySettingsData()">

    <!-- Header -->
    <div class="bg-white border-b border-gray-100 p-4 sticky top-0 z-10">
        <h1 class="text-xl font-bold text-gray-900 text-center">Delivery Settings</h1>
    </div>

    <!-- Content Area -->
    <div class="flex-grow p-4 overflow-y-auto pb-32">

        <!-- Toggle Setting -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-6 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
                <p class="text-xs text-gray-500 mt-1">Charge customers based on their location.</p>
            </div>
            <!-- Custom Toggle -->
            <button @click="autoCalcEnabled = !autoCalcEnabled"
                    class="w-12 h-6 rounded-full relative transition-colors duration-200 focus:outline-none"
                    :class="autoCalcEnabled ? 'bg-blue-600' : 'bg-gray-300'">
                <span class="absolute top-0.5 left-0.5 bg-white w-5 h-5 rounded-full shadow transition-transform duration-200"
                      :class="autoCalcEnabled ? 'transform translate-x-6' : ''"></span>
            </button>
        </div>

        <div x-show="autoCalcEnabled">
            <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wider mb-3 px-1">Active Zones</h3>

            <!-- Zone List -->
            <div class="space-y-3 mb-6">

                <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-800">Lagos Mainland</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Ikeja, Surulere, Yaba...</p>
                    </div>
                    <div class="text-right flex items-center space-x-3">
                        <span class="font-bold text-gray-900">₦2,500</span>
                        <button class="text-gray-400 hover:text-blue-600">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-800">Lagos Island</h4>
                        <p class="text-xs text-gray-500 mt-0.5">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="text-right flex items-center space-x-3">
                        <span class="font-bold text-gray-900">₦4,000</span>
                        <button class="text-gray-400 hover:text-blue-600">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </div>

                 <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-800">Outside Lagos</h4>
                        <p class="text-xs text-gray-500 mt-0.5">All other states</p>
                    </div>
                    <div class="text-right flex items-center space-x-3">
                        <span class="font-bold text-gray-900">₦6,000</span>
                        <button class="text-gray-400 hover:text-blue-600">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button @click="showModal = true" class="w-full bg-blue-50 text-blue-600 border border-blue-100 font-bold rounded-xl py-4 shadow-sm hover:bg-blue-100 transition flex items-center justify-center">
                <i class="fa-solid fa-plus mr-2"></i>
                Add New Zone
            </button>
        </div>

    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="absolute inset-0 bg-gray-900/60 z-50 flex items-end justify-center backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl p-6 pb-10 transform transition-all" @click.away="showModal = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add New Zone</h2>
                <button @click="showModal = false" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" placeholder="e.g., Abuja Central" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-500">
                            ₦
                        </div>
                        <input type="number" placeholder="0.00" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 pl-8">
                    </div>
                </div>
            </div>

            <button @click="showModal = false" class="w-full bg-blue-600 text-white font-bold rounded-xl text-lg px-5 py-4 text-center shadow-md">
                Save Zone
            </button>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 flex justify-around items-center p-4 pb-6 z-10">
        <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-box mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="/shopsynch/delivery" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-truck-fast mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-gear mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

</div>

<script>
function deliverySettingsData() {
    return {
        autoCalcEnabled: true,
        showModal: false
    }
}
</script>
@endsection