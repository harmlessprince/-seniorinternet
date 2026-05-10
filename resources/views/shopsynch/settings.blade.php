@extends('layouts.shopsynch')

@section('content')
<!-- Navigation Bar (Mobile) -->
<nav class="bg-white border-b border-gray-200 fixed top-0 w-full max-w-[430px] z-10">
    <div class="px-4 py-3 flex items-center">
        <h1 class="text-xl font-bold text-gray-900">Settings</h1>
    </div>
</nav>

<div class="pt-16 pb-24 px-4 h-full min-h-screen bg-gray-50">

    <!-- Delivery Settings Hub -->
    <div class="mb-6 mt-4">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Delivery Automation</h2>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-900">Auto-Calculate Delivery</p>
                <p class="text-xs text-gray-500">Add fee based on customer location</p>
            </div>
            <!-- Toggle Switch -->
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" value="" class="sr-only peer" checked>
                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
            </label>
        </div>
    </div>

    <!-- Active Zones -->
    <div class="mb-6">
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Active Delivery Zones</h2>

        <div class="space-y-3">
            <!-- Zone 1 -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 mr-3">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">Lagos Mainland</p>
                        <p class="text-xs text-gray-500">15 LGAs covered</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦2,500</p>
            </div>

            <!-- Zone 2 -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 mr-3">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">Lagos Island</p>
                        <p class="text-xs text-gray-500">5 LGAs covered</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦4,000</p>
            </div>

            <!-- Zone 3 -->
            <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-200 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-500 mr-3">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">Outside Lagos</p>
                        <p class="text-xs text-gray-500">Default national fee</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦6,000</p>
            </div>
        </div>

        <button onclick="showZoneModal()" class="mt-4 w-full flex justify-center items-center py-3 px-4 border-2 border-dashed border-gray-300 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-400 transition-colors">
            <i class="fa-solid fa-plus mr-2"></i> Add New Zone
        </button>
    </div>

</div>

<!-- Bottom Navigation -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 flex justify-around items-center pb-safe pt-2 px-2 z-10" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('orders.index') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('settings') }}" class="flex flex-col items-center p-2 text-green-600">
        <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</div>

<!-- Add Zone Modal Overlay -->
<div id="zone-modal" class="fixed inset-0 z-50 hidden max-w-[430px] mx-auto">
    <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="hideZoneModal()"></div>

    <div class="absolute bottom-0 w-full bg-white rounded-t-3xl shadow-xl p-6 flex flex-col">
        <div class="w-12 h-1 bg-gray-300 rounded-full mb-6 mx-auto"></div>

        <h3 class="text-xl font-bold text-gray-900 mb-4">Add Delivery Zone</h3>

        <form class="space-y-4" onsubmit="event.preventDefault(); hideZoneModal();">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" required placeholder="e.g. Abuja" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" required placeholder="0.00" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                <div class="relative">
                    <select class="w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm rounded-lg border appearance-none bg-white text-gray-500">
                        <option value="" disabled selected>Tap to select states/LGAs</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-sm"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-black focus:outline-none mt-4">
                Save Zone
            </button>
        </form>
    </div>
</div>

<script>
    function showZoneModal() {
        document.getElementById('zone-modal').classList.remove('hidden');
    }

    function hideZoneModal() {
        document.getElementById('zone-modal').classList.add('hidden');
    }
</script>
@endsection
