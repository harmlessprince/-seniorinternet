@extends('layouts.merchant')

@section('content')
<!-- Header -->
<div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200">
    <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
</div>

<div class="px-4 py-6 space-y-6 mb-20">

    <!-- Delivery Settings Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h2 class="font-bold text-gray-800 flex items-center">
                <i class="fas fa-truck text-blue-500 w-6"></i> Delivery Fees
            </h2>
            <!-- Toggle Switch -->
            <button type="button" class="bg-blue-600 relative inline-flex flex-shrink-0 h-6 w-11 border-2 border-transparent rounded-full cursor-pointer transition-colors ease-in-out duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500" role="switch" aria-checked="true">
                <span class="translate-x-5 pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow transform ring-0 transition ease-in-out duration-200"></span>
            </button>
        </div>

        <div class="p-4">
            <p class="text-xs text-gray-500 mb-4">Automatically add delivery fees to your customer's total at checkout based on their location.</p>

            <div class="space-y-3">
                <!-- Zone Item -->
                <div class="flex justify-between items-center p-3 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <div>
                        <h4 class="font-bold text-sm text-gray-800">Lagos Mainland</h4>
                        <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦2,500</span>
                        <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="flex justify-between items-center p-3 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <div>
                        <h4 class="font-bold text-sm text-gray-800">Lagos Island</h4>
                        <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦4,000</span>
                        <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
                    </div>
                </div>

                <!-- Zone Item -->
                <div class="flex justify-between items-center p-3 border border-gray-100 rounded-lg hover:bg-gray-50 cursor-pointer">
                    <div>
                        <h4 class="font-bold text-sm text-gray-800">Outside Lagos</h4>
                        <p class="text-xs text-gray-500">Abuja, PH, Kano...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦6,000</span>
                        <i class="fas fa-chevron-right text-gray-300 text-sm"></i>
                    </div>
                </div>
            </div>

            <button onclick="document.getElementById('add-zone-modal').classList.remove('hidden')" class="w-full mt-4 flex items-center justify-center py-3 px-4 border-2 border-dashed border-gray-300 rounded-lg text-sm font-medium text-blue-600 hover:bg-blue-50 hover:border-blue-300 transition">
                <i class="fas fa-plus mr-2"></i> Add Delivery Zone
            </button>
        </div>
    </div>

    <!-- Account Details Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50">
            <h2 class="font-bold text-gray-800 flex items-center">
                <i class="fas fa-university text-blue-500 w-6"></i> Payout Bank Account
            </h2>
        </div>
        <div class="p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="h-10 w-10 bg-orange-100 text-orange-600 rounded flex items-center justify-center font-bold text-xl mr-3">
                        G
                    </div>
                    <div>
                        <p class="font-bold text-sm text-gray-900">GTBank</p>
                        <p class="text-xs text-gray-500">0123456789</p>
                    </div>
                </div>
                <button class="text-blue-600 text-sm font-medium hover:underline">Edit</button>
            </div>
            <div class="mt-3 bg-green-50 text-green-700 text-xs p-2 rounded flex items-center">
                <i class="fas fa-shield-alt mr-1.5"></i> KYC Verified: ADEBAYO KICKS
            </div>
        </div>
    </div>
</div>

<!-- Add Zone Modal -->
<div id="add-zone-modal" class="hidden fixed inset-0 z-[60] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity max-w-md mx-auto" aria-hidden="true" onclick="document.getElementById('add-zone-modal').classList.add('hidden')"></div>

    <div class="flex items-end sm:items-center justify-center min-h-full p-0 sm:p-4 text-center max-w-md mx-auto">
        <div class="relative bg-white rounded-t-2xl sm:rounded-2xl text-left overflow-hidden shadow-xl transform transition-all w-full mt-24">

            <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">New Delivery Zone</h3>
                <button onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-500 p-2">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="px-4 pt-5 pb-6 bg-white space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" placeholder="e.g. Island" class="block w-full px-3 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm font-medium">₦</span>
                        </div>
                        <input type="number" placeholder="0.00" class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-8 pr-3 py-3 sm:text-sm border-gray-300 rounded-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select States/LGAs (Optional)</label>
                    <select class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border appearance-none bg-white">
                        <option>All of Lagos</option>
                        <option>Abuja (FCT)</option>
                        <option>Rivers State</option>
                    </select>
                </div>

                <div class="mt-6 pt-2">
                    <button type="button" onclick="document.getElementById('add-zone-modal').classList.add('hidden')" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-3 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection