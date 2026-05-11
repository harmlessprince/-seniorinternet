@extends('layouts.app')

@section('title', 'Delivery Settings - ShopSynch')

@section('content')
<!-- Header -->
<div class="bg-white px-4 py-4 border-b border-gray-200 sticky top-0 z-10 flex items-center">
    <a href="{{ route('merchant.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
</div>

<div class="px-6 py-6 pb-24">
    <!-- Main Toggle -->
    <div class="flex items-center justify-between mb-8 bg-white border border-gray-200 p-4 rounded-xl shadow-sm">
        <div>
            <h3 class="font-bold text-gray-900">Auto Delivery Calculation</h3>
            <p class="text-sm text-gray-500">Add fees to customer checkout</p>
        </div>
        <!-- Toggle Switch (Checked) -->
        <button type="button" class="bg-blue-600 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" role="switch" aria-checked="true">
            <span aria-hidden="true" class="translate-x-5 pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
        </button>
    </div>

    <!-- Active Zones List -->
    <h3 class="text-lg font-bold text-gray-900 mb-4">Active Zones</h3>

    <div class="space-y-4">
        <!-- Zone Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Lagos Mainland</h4>
                <p class="text-sm text-gray-500">Ikeja, Surulere, Yaba, etc.</p>
            </div>
            <div class="text-right flex items-center space-x-3">
                <span class="font-bold text-gray-900">₦2,500</span>
                <button class="text-gray-400 hover:text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Zone Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Lagos Island</h4>
                <p class="text-sm text-gray-500">Lekki, VI, Ikoyi</p>
            </div>
            <div class="text-right flex items-center space-x-3">
                <span class="font-bold text-gray-900">₦4,000</span>
                <button class="text-gray-400 hover:text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Zone Card -->
        <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
            <div>
                <h4 class="font-bold text-gray-900">Outside Lagos</h4>
                <p class="text-sm text-gray-500">Ogun, Oyo, Abuja, etc.</p>
            </div>
            <div class="text-right flex items-center space-x-3">
                <span class="font-bold text-gray-900">₦6,000</span>
                <button class="text-gray-400 hover:text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Add New Zone Button -->
    <button type="button" onclick="showAddZoneModal()" class="mt-6 w-full flex justify-center py-4 px-4 border-2 border-dashed border-gray-300 rounded-xl text-lg font-medium text-gray-600 bg-gray-50 hover:bg-gray-100 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 items-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add New Zone
    </button>
</div>

<!-- Add Zone Modal / Drawer -->
<div id="add-zone-modal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-0 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="hideAddZoneModal()"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white rounded-t-2xl px-4 pt-5 pb-8 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-sm sm:w-full sm:p-6 w-full absolute bottom-0 max-w-[430px] left-1/2 -translate-x-1/2">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Add Delivery Zone</h3>
                <button type="button" class="text-gray-400 hover:text-gray-500" onclick="hideAddZoneModal()">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form class="space-y-4">
                <div>
                    <label for="zone_name" class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" id="zone_name" placeholder="e.g. Island, Outside Lagos" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>

                <div>
                    <label for="delivery_fee" class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative rounded-lg shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm text-lg font-bold">₦</span>
                        </div>
                        <input type="number" id="delivery_fee" placeholder="0.00" class="block w-full pl-8 text-lg border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional Advanced)</label>
                    <select class="block w-full text-base border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border text-gray-500">
                        <option>Select States or LGAs...</option>
                        <option>Lagos - All LGAs</option>
                        <option>Ogun - All LGAs</option>
                        <option>FCT Abuja</option>
                    </select>
                </div>

                <div class="pt-4">
                    <button type="button" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" onclick="hideAddZoneModal()">
                        Save Zone
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function showAddZoneModal() {
        document.getElementById('add-zone-modal').classList.remove('hidden');
    }

    function hideAddZoneModal() {
        document.getElementById('add-zone-modal').classList.add('hidden');
    }
</script>
@endsection
