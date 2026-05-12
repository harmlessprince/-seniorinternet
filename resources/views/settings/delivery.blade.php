@extends('layouts.app')

@section('header')
    <div class="flex items-center">
        <h1 class="text-xl font-bold text-gray-900">Delivery Settings</h1>
    </div>
@endsection

@section('content')
<div class="p-4 relative min-h-screen">
    <!-- Auto Calculate Toggle -->
    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm mb-6 flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
            <p class="text-sm text-gray-500 mt-1">Add fee to customer checkout based on location.</p>
        </div>
        <!-- Toggle Switch -->
        <label for="toggle" class="flex items-center cursor-pointer">
            <div class="relative">
                <input type="checkbox" id="toggle" class="sr-only" checked>
                <div class="block bg-blue-600 w-14 h-8 rounded-full"></div>
                <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition transform translate-x-6"></div>
            </div>
        </label>
    </div>

    <!-- Active Zones -->
    <div class="mb-4">
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3 px-1">Active Delivery Zones</h3>

        <div class="space-y-3">
            <!-- Zone 1 -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Mainland</p>
                    <p class="text-sm text-gray-500 mt-1">12 Areas Selected</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦2,500</p>
                    <button class="text-sm text-blue-600 mt-1 hover:underline">Edit</button>
                </div>
            </div>

            <!-- Zone 2 -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Island</p>
                    <p class="text-sm text-gray-500 mt-1">5 Areas Selected</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦4,000</p>
                    <button class="text-sm text-blue-600 mt-1 hover:underline">Edit</button>
                </div>
            </div>

            <!-- Zone 3 -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Outside Lagos</p>
                    <p class="text-sm text-gray-500 mt-1">All other states</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦6,000</p>
                    <button class="text-sm text-blue-600 mt-1 hover:underline">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Zone FAB -->
    <button onclick="document.getElementById('addZoneModal').classList.remove('hidden')" class="fixed bottom-20 right-4 sm:right-auto sm:ml-80 bg-blue-600 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition-colors z-20">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>
</div>

<!-- Add Zone Modal -->
<div id="addZoneModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-50 hidden flex items-end sm:items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-t-2xl sm:rounded-2xl p-6 relative">
        <button onclick="document.getElementById('addZoneModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <h3 class="text-xl font-bold text-gray-900 mb-6">Add Delivery Zone</h3>

        <form class="space-y-4" onsubmit="event.preventDefault(); document.getElementById('addZoneModal').classList.add('hidden');">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" placeholder="e.g. Abuja Environs" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 pl-8 pr-4 border text-gray-900" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Advanced)</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-gray-900 bg-white">
                    <option>Select states or LGAs...</option>
                    <option>Abuja (FCT)</option>
                    <option>Rivers State</option>
                </select>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                    Save Zone
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Toggle CSS */
    input:checked ~ .dot {
        transform: translateX(1.5rem);
    }
    input:checked ~ .block {
        background-color: #2563eb; /* bg-blue-600 */
    }
    input:not(:checked) ~ .block {
        background-color: #d1d5db; /* bg-gray-300 */
    }
</style>
@endsection

@section('nav')
    <a href="/" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="/orders" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
    <a href="/settings/delivery" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium">Settings</span>
    </a>
@endsection
