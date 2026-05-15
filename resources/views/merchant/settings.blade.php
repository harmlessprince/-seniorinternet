@extends('layouts.shopsynch')

@section('title', '| Settings')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24 relative">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center sticky top-0 z-10">
        <a href="/merchant/dashboard" class="mr-4 p-2 bg-gray-100 rounded-full text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Settings</h1>
    </div>

    <div class="p-6">
        <h2 class="font-bold text-lg text-gray-900 mb-4">Delivery Zones & Fees</h2>

        <!-- Toggle -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
            <div>
                <p class="font-bold text-gray-800">Auto Delivery Calculation</p>
                <p class="text-xs text-gray-500">Add fee automatically at checkout</p>
            </div>
            <!-- Toggle Switch Mockup -->
            <div class="w-12 h-6 bg-blue-600 rounded-full relative cursor-pointer">
                <div class="absolute right-1 top-1 w-4 h-4 bg-white rounded-full transition-transform"></div>
            </div>
        </div>

        <!-- Zones List -->
        <div class="space-y-3 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Mainland</p>
                    <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦2,500</p>
                    <button class="text-blue-600 text-xs font-medium mt-1">Edit</button>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Lagos Island</p>
                    <p class="text-xs text-gray-500">Lekki, VI, Ikoyi</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦4,000</p>
                    <button class="text-blue-600 text-xs font-medium mt-1">Edit</button>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-bold text-gray-900">Outside Lagos</p>
                    <p class="text-xs text-gray-500">Other States</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦6,000</p>
                    <button class="text-blue-600 text-xs font-medium mt-1">Edit</button>
                </div>
            </div>
        </div>

        <button onclick="document.getElementById('add-zone-modal').classList.remove('hidden')" class="w-full border-2 border-dashed border-gray-300 text-gray-600 font-bold py-4 rounded-xl hover:bg-gray-50 transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </button>
    </div>

    <!-- Bottom Nav -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-20">
        <a href="/merchant/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="/merchant/orders" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="/merchant/settings" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>

    <!-- Add Zone Modal -->
    <div id="add-zone-modal" class="hidden absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50">
        <div class="bg-white w-full max-w-md rounded-t-3xl p-6 transform transition-transform shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Add Delivery Zone</h3>
                <button onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" placeholder="e.g. Island, Outside Lagos" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-gray-50 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-medium">₦</span>
                        </div>
                        <input type="number" placeholder="0.00" class="w-full pl-8 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-gray-50 border">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                    <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-gray-50 border text-gray-500">
                        <option>Select specific States or LGAs...</option>
                    </select>
                </div>
            </div>

            <button onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95">
                Save Zone
            </button>
        </div>
    </div>
</div>
@endsection