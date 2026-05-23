@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('header')
    <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
@endsection

@section('content')
<!-- Master Toggle -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex justify-between items-center">
    <div>
        <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
        <p class="text-xs text-gray-500">Add fees to customer checkout</p>
    </div>
    <!-- Simple Toggle Switch CSS -->
    <label for="toggle-delivery" class="flex items-center cursor-pointer">
        <div class="relative">
            <input type="checkbox" id="toggle-delivery" class="sr-only" checked>
            <div class="block bg-blue-600 w-14 h-8 rounded-full transition toggle-bg"></div>
            <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition transform translate-x-6"></div>
        </div>
    </label>
</div>

<!-- Zones List -->
<div class="mb-6">
    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3">Active Zones</h3>

    <div class="space-y-3">
        <!-- Zone Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Lagos Island</h4>
                <p class="text-xs text-gray-500">Lekki, VI, Ikoyi</p>
            </div>
            <div class="flex items-center">
                <span class="font-bold text-gray-900 mr-3">₦2,500</span>
                <button class="text-gray-400 hover:text-blue-600"><ion-icon name="create-outline" class="text-xl"></ion-icon></button>
            </div>
        </div>

        <!-- Zone Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Lagos Mainland</h4>
                <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba</p>
            </div>
            <div class="flex items-center">
                <span class="font-bold text-gray-900 mr-3">₦3,500</span>
                <button class="text-gray-400 hover:text-blue-600"><ion-icon name="create-outline" class="text-xl"></ion-icon></button>
            </div>
        </div>

        <!-- Zone Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Outside Lagos</h4>
                <p class="text-xs text-gray-500">All other states</p>
            </div>
            <div class="flex items-center">
                <span class="font-bold text-gray-900 mr-3">₦6,000</span>
                <button class="text-gray-400 hover:text-blue-600"><ion-icon name="create-outline" class="text-xl"></ion-icon></button>
            </div>
        </div>
    </div>
</div>

<button onclick="showAddZoneModal()" class="w-full flex justify-center items-center py-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-600 font-bold hover:bg-gray-50 hover:border-gray-400 transition-colors">
    <ion-icon name="add-circle-outline" class="mr-2 text-xl"></ion-icon>
    Add New Zone
</button>

<!-- Add Zone Modal (Hidden by default) -->
<div id="addZoneModal" class="hidden fixed inset-0 bg-gray-500 bg-opacity-75 z-50 flex items-end sm:items-center justify-center">
    <div class="bg-white rounded-t-xl sm:rounded-xl overflow-hidden shadow-xl transform transition-all w-full max-w-md p-6 relative">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Add Delivery Zone</h3>
            <button onclick="hideAddZoneModal()" class="text-gray-400 hover:text-gray-600">
                <ion-icon name="close-outline" class="text-2xl"></ion-icon>
            </button>
        </div>

        <form class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Zone Name</label>
                <input type="text" placeholder="e.g., Abuja" class="block w-full shadow-sm sm:text-lg focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Delivery Fee (₦)</label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" class="block w-full pl-8 pr-12 sm:text-lg border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 py-3 border" placeholder="0.00" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Locations <span class="font-normal text-gray-400 text-xs">(Optional)</span></label>
                <input type="text" placeholder="Select LGAs/States..." class="block w-full shadow-sm sm:text-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md py-3 px-3 border bg-gray-50" readonly>
            </div>

            <div class="pt-4">
                <button type="button" onclick="hideAddZoneModal()" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-blue-600 hover:bg-blue-700">
                    Save Zone
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Custom Toggle Logic */
    input:checked ~ .dot {
        transform: translateX(1.5rem);
        background-color: white;
    }
    input:checked ~ .toggle-bg {
        background-color: #2563eb; /* blue-600 */
    }
    input:not(:checked) ~ .toggle-bg {
        background-color: #d1d5db; /* gray-300 */
    }
</style>
@endsection

@section('bottom-nav')
    <a href="{{ url('/shopsynch/dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="home-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ url('/shopsynch/orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="list-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ url('/shopsynch/delivery-settings') }}" class="flex flex-col items-center text-blue-600">
        <ion-icon name="bus" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
@endsection

@push('scripts')
<script>
    function showAddZoneModal() {
        document.getElementById('addZoneModal').classList.remove('hidden');
    }
    function hideAddZoneModal() {
        document.getElementById('addZoneModal').classList.add('hidden');
    }
</script>
@endpush