@extends('shopsynch.layout')

@section('title', 'ShopSynch - Settings')

@section('header')
    <a href="/merchant/dashboard" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-arrow-left"></i></a>
    <h1 class="text-lg font-bold text-gray-800">Settings</h1>
    <div class="w-6"></div>
@endsection

@section('content')
<div class="p-4 space-y-6">

    <!-- Profile Summary -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
        <div class="w-14 h-14 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-xl font-bold">
            S
        </div>
        <div>
            <h2 class="font-bold text-gray-800">SneakerHead NG</h2>
            <p class="text-xs text-gray-500">GTBank ••••••7890</p>
        </div>
        <button class="ml-auto text-sm text-green-600 font-medium">Edit</button>
    </div>

    <!-- Delivery Settings -->
    <div>
        <h3 class="font-bold text-gray-800 text-lg mb-3">Delivery Rules</h3>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Toggle -->
            <div class="p-4 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-800 text-sm">Auto-Calculate Delivery</p>
                    <p class="text-xs text-gray-500 mt-0.5">Add fees at checkout based on location</p>
                </div>
                <!-- Toggle switch (visual only) -->
                <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                    <input type="checkbox" name="toggle" id="toggle" checked class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-green-500 translate-x-full transition-transform" style="top: 1px; left: 1px;"/>
                    <label for="toggle" class="toggle-label block overflow-hidden h-7 rounded-full bg-green-500 cursor-pointer"></label>
                </div>
            </div>

            <!-- Zones List -->
            <div class="p-0">
                <!-- Zone Item -->
                <div class="p-4 border-b border-gray-50 flex justify-between items-center hover:bg-gray-50 cursor-pointer">
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Lagos Mainland</p>
                        <p class="text-xs text-gray-500 mt-0.5">Ikeja, Surulere, Yaba...</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">₦2,500</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Edit <i class="fa-solid fa-chevron-right ml-1"></i></p>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="p-4 border-b border-gray-50 flex justify-between items-center hover:bg-gray-50 cursor-pointer">
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Lagos Island</p>
                        <p class="text-xs text-gray-500 mt-0.5">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">₦4,000</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Edit <i class="fa-solid fa-chevron-right ml-1"></i></p>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="p-4 flex justify-between items-center hover:bg-gray-50 cursor-pointer">
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Outside Lagos</p>
                        <p class="text-xs text-gray-500 mt-0.5">Abuja, PH, Ibadan...</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600 text-sm">₦6,000</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Edit <i class="fa-solid fa-chevron-right ml-1"></i></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="absolute bottom-6 left-0 right-0 flex justify-center pointer-events-none">
    <button onclick="openZoneModal()" class="pointer-events-auto bg-black hover:bg-gray-800 text-white font-bold py-4 px-8 rounded-full shadow-xl shadow-black/20 flex items-center gap-2 transform transition hover:scale-105 active:scale-95">
        <i class="fa-solid fa-plus"></i> Add Delivery Zone
    </button>
</div>

<!-- Add Zone Modal -->
<div id="zone-modal" class="fixed inset-0 z-50 hidden flex flex-col justify-end">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeZoneModal()"></div>

    <!-- Modal Content -->
    <div class="relative bg-white rounded-t-3xl p-6 pb-10 transform transition-transform duration-300 translate-y-full" id="zone-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
            <button onclick="closeZoneModal()" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-gray-200">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" placeholder="e.g., Eastern States" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Target Locations</label>
                <div class="border border-gray-300 rounded-lg bg-gray-50 p-3 text-sm text-gray-500 flex justify-between items-center cursor-pointer">
                    Select States or LGAs... <i class="fa-solid fa-chevron-down"></i>
                </div>
                <p class="text-[10px] text-gray-400 mt-1">Leave empty to apply to "Everywhere Else"</p>
            </div>
        </div>

        <button onclick="closeZoneModal()" class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition-colors text-lg">
            Save Zone
        </button>
    </div>
</div>

<style>
    /* Add basic toggle switch styling */
    .toggle-checkbox:checked {
        right: 0;
        border-color: #22c55e;
    }
    .toggle-checkbox:checked + .toggle-label {
        background-color: #22c55e;
    }
</style>
@endsection

@section('scripts')
<script>
    function openZoneModal() {
        const modal = document.getElementById('zone-modal');
        const content = document.getElementById('zone-content');

        modal.classList.remove('hidden');
        setTimeout(() => {
            content.classList.remove('translate-y-full');
        }, 10);
    }

    function closeZoneModal() {
        const content = document.getElementById('zone-content');
        content.classList.add('translate-y-full');

        setTimeout(() => {
            document.getElementById('zone-modal').classList.add('hidden');
        }, 300);
    }
</script>
@endsection