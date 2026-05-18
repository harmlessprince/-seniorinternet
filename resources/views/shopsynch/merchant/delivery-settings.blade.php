@extends('shopsynch.layout')

@section('title', 'ShopSynch - Delivery Settings')

@section('content')
<!-- Header -->
<div class="bg-white p-4 flex items-center border-b border-gray-200 shadow-sm z-10">
    <a href="/shopsynch/merchant/dashboard" class="text-gray-500 hover:text-gray-700 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
</div>

<div class="flex-grow p-4 overflow-y-auto space-y-6">
    <!-- Global Toggle -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-800">Auto-Calculate Delivery</h3>
            <p class="text-xs text-gray-500">Add delivery fees to checkout automatically</p>
        </div>
        <!-- Toggle Switch (Mock) -->
        <div class="w-12 h-6 bg-indigo-600 rounded-full relative cursor-pointer">
            <div class="w-5 h-5 bg-white rounded-full absolute right-0.5 top-0.5 shadow-sm"></div>
        </div>
    </div>

    <!-- Zones List -->
    <div>
        <h3 class="font-bold text-gray-700 mb-3 px-1">Active Delivery Zones</h3>

        <div class="space-y-3">
            <!-- Zone 1 -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center cursor-pointer hover:border-indigo-300">
                <div>
                    <p class="font-bold text-gray-800">Lagos Mainland</p>
                    <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba...</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦ 2,500</p>
                </div>
            </div>

            <!-- Zone 2 -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center cursor-pointer hover:border-indigo-300">
                <div>
                    <p class="font-bold text-gray-800">Lagos Island</p>
                    <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦ 4,000</p>
                </div>
            </div>

            <!-- Zone 3 -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center cursor-pointer hover:border-indigo-300">
                <div>
                    <p class="font-bold text-gray-800">Outside Lagos</p>
                    <p class="text-xs text-gray-500">Abuja, PH, Ibadan...</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦ 6,000</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Zone Button -->
    <button onclick="document.getElementById('add-zone-modal').classList.remove('hidden')" class="w-full bg-white border-2 border-dashed border-indigo-300 text-indigo-600 hover:bg-indigo-50 font-bold py-4 px-4 rounded-xl transition-colors flex items-center justify-center">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Add New Zone
    </button>
</div>

<!-- Add/Edit Zone Modal -->
<div id="add-zone-modal" class="hidden absolute inset-0 bg-gray-900 bg-opacity-50 z-50 flex flex-col justify-end">
    <div class="bg-white rounded-t-3xl p-6 transform transition-transform translate-y-0 flex flex-col max-h-[90vh]">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
            <button onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form class="space-y-4 overflow-y-auto pb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" placeholder="e.g. Island, Mainland, Outside Lagos" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-white border text-lg font-bold">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                <div class="border border-gray-300 rounded-lg p-3 max-h-40 overflow-y-auto bg-gray-50">
                    <!-- Checkboxes for LGAs/States -->
                    <label class="flex items-center space-x-3 mb-2 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                        <span class="text-gray-700 text-sm">Lagos - Lekki</span>
                    </label>
                    <label class="flex items-center space-x-3 mb-2 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                        <span class="text-gray-700 text-sm">Lagos - Victoria Island</span>
                    </label>
                    <label class="flex items-center space-x-3 mb-2 p-2 hover:bg-gray-100 rounded">
                        <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600 rounded border-gray-300">
                        <span class="text-gray-700 text-sm">Lagos - Ikoyi</span>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-1">Customers selecting these areas will be charged this fee.</p>
            </div>

            <div class="pt-4">
                <button type="button" onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-colors">
                    Save Zone
                </button>
            </div>
        </form>
    </div>
</div>
@endsection