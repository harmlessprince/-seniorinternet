@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
    <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="font-bold text-xl text-gray-900">Delivery Settings</h1>
</header>

<div class="flex-1 overflow-y-auto pb-24 p-4 space-y-6">

    <!-- Master Toggle -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-gray-900">Auto-Calculate Delivery</h2>
            <p class="text-xs text-gray-500 mt-1">Add fee to customer's total at checkout</p>
        </div>
        <!-- Toggle Switch -->
        <label for="auto_calc" class="flex items-center cursor-pointer">
            <div class="relative">
                <input type="checkbox" id="auto_calc" class="sr-only" checked>
                <div class="block bg-blue-600 w-14 h-8 rounded-full"></div>
                <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition transform translate-x-6"></div>
            </div>
        </label>
    </div>

    <div>
        <div class="flex justify-between items-end mb-4 px-1">
            <h3 class="font-bold text-gray-800">Active Delivery Zones</h3>
        </div>

        <!-- Zones List -->
        <div class="space-y-3">
            <div class="bg-white border border-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Mainland</p>
                    <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba, etc.</p>
                </div>
                <div class="flex items-center">
                    <span class="font-bold text-gray-900 mr-4">₦2,500</span>
                    <button class="text-gray-400 hover:text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                </div>
            </div>

            <div class="bg-white border border-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Island</p>
                    <p class="text-xs text-gray-500">Lekki, VI, Ikoyi</p>
                </div>
                <div class="flex items-center">
                    <span class="font-bold text-gray-900 mr-4">₦4,000</span>
                    <button class="text-gray-400 hover:text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                </div>
            </div>

            <div class="bg-white border border-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Outside Lagos</p>
                    <p class="text-xs text-gray-500">All other states</p>
                </div>
                <div class="flex items-center">
                    <span class="font-bold text-gray-900 mr-4">₦6,000</span>
                    <button class="text-gray-400 hover:text-blue-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-gray-50 via-gray-50 to-transparent">
    <a href="{{ route('settings.delivery_add') }}" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-md text-lg font-bold text-gray-900 bg-white border-2 border-dashed border-gray-300 hover:border-gray-400 transition-colors">
        <svg class="w-6 h-6 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        Add New Zone
    </a>
</div>

<style>
/* CSS for the toggle animation */
input:checked ~ .dot {
  transform: translateX(100%);
}
</style>
@endsection
