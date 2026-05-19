@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('header')
    <div class="flex items-center">
        <a href="#" class="text-gray-500 hover:text-gray-700 mr-3">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Delivery Settings</h1>
    </div>
@endsection

@section('content')
<div class="space-y-6 mt-2 pb-20">

    <!-- Enable Auto Calculation -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
        <div class="pr-4">
            <h3 class="text-base font-bold text-gray-800">Auto-Calculate Delivery</h3>
            <p class="text-sm text-gray-500 mt-1">Automatically add delivery fees at checkout based on customer location.</p>
        </div>
        <!-- Toggle Switch -->
        <button type="button" class="bg-blue-600 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" role="switch" aria-checked="true">
            <span aria-hidden="true" class="translate-x-5 pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
        </button>
    </div>

    <!-- Active Zones List -->
    <div>
        <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 px-1">Active Delivery Zones</h3>

        <div class="space-y-3">
            <!-- Zone Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-800">Lagos Mainland</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Ikeja, Surulere, Yaba, Maryland</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 2,500</p>
                    <button class="text-xs text-blue-600 mt-1 font-medium">Edit</button>
                </div>
            </div>

            <!-- Zone Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-800">Lagos Island</h4>
                    <p class="text-xs text-gray-500 mt-0.5">Lekki, VI, Ikoyi, Ajah</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 4,000</p>
                    <button class="text-xs text-blue-600 mt-1 font-medium">Edit</button>
                </div>
            </div>

            <!-- Zone Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h4 class="font-bold text-gray-800">Outside Lagos</h4>
                    <p class="text-xs text-gray-500 mt-0.5">All other states</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦ 6,500</p>
                    <button class="text-xs text-blue-600 mt-1 font-medium">Edit</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Zone Button -->
    <div class="pt-2">
        <button type="button" class="w-full flex items-center justify-center py-4 px-4 border-2 border-dashed border-gray-300 rounded-xl text-sm font-bold text-gray-600 bg-gray-50 hover:bg-gray-100 transition-colors">
            <i class="fa-solid fa-plus mr-2"></i> Add New Zone
        </button>
    </div>
</div>

<!-- Add/Edit Zone Modal (Hidden by default) -->
<div class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" aria-hidden="true"></div>

    <div class="bg-white rounded-t-2xl sm:rounded-xl shadow-xl transform transition-all max-w-md w-full p-6 text-left relative z-10 animate-slide-up sm:animate-fade-in">
        <div class="flex justify-between items-center mb-5">
            <h3 class="text-lg leading-6 font-bold text-gray-900">Add Delivery Zone</h3>
            <button class="text-gray-400 hover:text-gray-500">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <form action="#" class="space-y-4">
            <div>
                <label for="zone_name" class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                <input type="text" id="zone_name" placeholder="e.g. Lagos Island" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
            </div>

            <div>
                <label for="zone_fee" class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" id="zone_fee" placeholder="0.00" class="block w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Locations Covered (Optional)</label>
                <textarea rows="2" placeholder="e.g. Lekki, VI, Ikoyi" class="block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"></textarea>
                <p class="mt-1 text-xs text-gray-500">List specific areas to help you remember.</p>
            </div>

            <div class="pt-4">
                <button type="button" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-3.5 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Save Zone
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
