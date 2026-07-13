@extends('shopsynch.layouts.app')

@section('content')
<div x-data="deliverySettings()" class="flex-grow flex flex-col relative pb-20 bg-gray-50">
    <div class="bg-black text-white p-6 pt-10 rounded-b-3xl shadow-md mb-6">
        <h1 class="text-2xl font-bold">Delivery Settings</h1>
        <p class="text-gray-300 text-sm mt-1">Manage where and how you ship</p>
    </div>

    <div class="px-6 flex-grow overflow-y-auto hide-scrollbar space-y-6">
        <!-- Master Toggle -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">Auto-Calculate Fees</p>
                <p class="text-xs text-gray-500 mt-1">Add fees to customer checkout</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="enabled = !enabled" :class="enabled ? 'bg-green-500' : 'bg-gray-200'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none">
                <span :class="enabled ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
            </button>
        </div>

        <div x-show="enabled" x-collapse>
            <h3 class="font-bold text-gray-800 mb-4">Active Zones</h3>

            <div class="space-y-3">
                <!-- Zone 1 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-900">Lagos Mainland</p>
                        <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba...</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <p class="font-bold text-gray-900">₦2,500</p>
                        <button class="text-gray-400 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button>
                    </div>
                </div>

                <!-- Zone 2 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-900">Lagos Island</p>
                        <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <p class="font-bold text-gray-900">₦4,000</p>
                        <button class="text-gray-400 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button>
                    </div>
                </div>

                <!-- Zone 3 -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-900">Outside Lagos</p>
                        <p class="text-xs text-gray-500">All other states</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <p class="font-bold text-gray-900">₦6,000</p>
                        <button class="text-gray-400 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB: Add Zone -->
    <div x-show="enabled" class="absolute bottom-24 right-6">
        <button @click="showModal = true" class="w-14 h-14 bg-black text-white rounded-full shadow-lg flex items-center justify-center hover:bg-gray-800 active:scale-95 transition-transform">
            <i class="fa-solid fa-plus text-xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-4 pb-6 px-2 shadow-[0_-5px_15px_-10px_rgba(0,0,0,0.1)]">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-clipboard-list mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-truck mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-end sm:items-center justify-center" style="display: none;">
        <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-6 transform transition-all" @click.away="showModal = false">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Add Delivery Zone</h2>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Zone Name</label>
                    <input type="text" placeholder="e.g. Abuja Hub" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Fee (₦)</label>
                    <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border font-mono">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Locations (Optional)</label>
                    <select multiple class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border h-24">
                        <option>Lagos</option>
                        <option>Abuja</option>
                        <option>Port Harcourt</option>
                        <option>Kano</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple.</p>
                </div>
            </div>

            <button @click="showModal = false" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform">
                Save Zone
            </button>
        </div>
    </div>
</div>

<script>
    function deliverySettings() {
        return {
            enabled: true,
            showModal: false
        }
    }
</script>
@endsection
