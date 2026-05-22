@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Header -->
    <div class="bg-white p-6 sticky top-0 z-10 border-b border-gray-100 shadow-sm">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-gray-500 text-sm mt-1">Manage where you deliver and how much it costs.</p>
    </div>

    <div class="p-4 space-y-6">
        <!-- Master Toggle -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">Auto-Calculate Delivery</h3>
                <p class="text-gray-500 text-sm">Add fee to total at checkout based on zone.</p>
            </div>
            <!-- Toggle Switch (Mock) -->
            <label class="flex items-center cursor-pointer">
                <div class="relative">
                    <input type="checkbox" class="sr-only" checked>
                    <div class="block bg-blue-600 w-14 h-8 rounded-full"></div>
                    <div class="dot absolute right-1 top-1 bg-white w-6 h-6 rounded-full transition transform translate-x-0"></div>
                </div>
            </label>
        </div>

        <!-- Active Zones -->
        <div>
            <h2 class="text-lg font-bold text-gray-800 mb-4 px-1">Active Zones</h2>

            <div class="space-y-3">
                <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900 text-lg">Lagos Mainland</h4>
                        <p class="text-gray-500 text-sm">Yaba, Ikeja, Surulere...</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 text-lg">₦2,500</p>
                        <button class="text-blue-600 text-sm font-semibold mt-1">Edit</button>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900 text-lg">Lagos Island</h4>
                        <p class="text-gray-500 text-sm">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 text-lg">₦4,000</p>
                        <button class="text-blue-600 text-sm font-semibold mt-1">Edit</button>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900 text-lg">Outside Lagos</h4>
                        <p class="text-gray-500 text-sm">All other states</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 text-lg">₦6,000</p>
                        <button class="text-blue-600 text-sm font-semibold mt-1">Edit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button onclick="document.getElementById('zoneModal').classList.remove('hidden')" class="fixed bottom-24 right-4 bg-blue-600 text-white rounded-full p-4 shadow-lg hover:bg-blue-700 hover:scale-105 transition-transform">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>
</div>

<!-- Add/Edit Zone Modal -->
<div id="zoneModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex flex-col justify-end">
    <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 shadow-2xl relative">
        <button onclick="document.getElementById('zoneModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Add Delivery Zone</h2>

        <form>
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Zone Name</label>
                <input type="text" placeholder="e.g., Abuja Central" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Delivery Fee</label>
                <div class="relative">
                    <span class="absolute left-3 top-3.5 text-gray-500 text-lg font-bold">₦</span>
                    <input type="number" placeholder="0.00" class="w-full pl-8 text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Locations (Advanced)</label>
                <select class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                    <option>Select States/LGAs...</option>
                </select>
                <p class="text-xs text-gray-500 mt-1">Leave blank to apply to all unassigned areas.</p>
            </div>

            <button type="button" onclick="document.getElementById('zoneModal').classList.add('hidden')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg py-4 rounded-xl shadow-md">
                Save Zone
            </button>
        </form>
    </div>
</div>

<!-- Bottom Navigation Bar -->
<div class="fixed bottom-0 max-w-md w-full bg-white border-t border-gray-200 flex justify-around items-center p-3 pb-6 rounded-b-3xl">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-semibold">Home</span>
    </a>
    <a href="{{ route('shopsynch.merchant.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        <span class="text-xs font-semibold">Orders</span>
    </a>
    <a href="{{ route('shopsynch.merchant.settings') }}" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-semibold">Settings</span>
    </a>
</div>
@endsection
