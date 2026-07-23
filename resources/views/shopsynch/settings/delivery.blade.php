@extends('shopsynch.layouts.main')

@section('title', 'Delivery Settings')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Delivery Zones</h1>
    <div class="w-6"></div> <!-- Spacer -->
@endsection

@section('main_classes', 'bg-gray-50 pb-24')

@section('content')
<div x-data="{ autoCalc: true, showModal: false, newZoneName: '', newZoneFee: '' }">
    <div class="p-4 space-y-6">

        <!-- Toggle Setting -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Auto-Calculate Delivery</h3>
                <p class="text-xs text-gray-500 mt-1">Add fee to customer's total based on their location.</p>
            </div>
            <!-- Toggle Switch -->
            <button @click="autoCalc = !autoCalc"
                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2"
                :class="autoCalc ? 'bg-green-500' : 'bg-gray-200'">
                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                    :class="autoCalc ? 'translate-x-6' : 'translate-x-1'"></span>
            </button>
        </div>

        <div x-show="autoCalc" x-transition>
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 px-1">Active Zones</h3>

            <div class="space-y-3">
                <!-- Zone Item 1 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900">Lagos Mainland</h4>
                        <p class="text-xs text-gray-500">Ikeja, Surulere, Yaba...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦ 2,500</span>
                        <button class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>

                <!-- Zone Item 2 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900">Lagos Island</h4>
                        <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦ 4,000</span>
                        <button class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>

                <!-- Zone Item 3 -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                    <div>
                        <h4 class="font-bold text-gray-900">Outside Lagos</h4>
                        <p class="text-xs text-gray-500">Abuja, PH, Ibadan...</p>
                    </div>
                    <div class="flex items-center">
                        <span class="font-bold text-gray-900 mr-3">₦ 6,000</span>
                        <button class="text-gray-400 hover:text-red-500"><i class="fa-solid fa-trash-can"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div x-show="autoCalc" class="fixed bottom-6 left-0 right-0 flex justify-center z-30 px-4 pointer-events-none">
        <button @click="showModal = true" class="w-full max-w-sm pointer-events-auto bg-black text-white font-bold py-4 px-6 rounded-full shadow-xl hover:bg-gray-800 transition flex items-center justify-center text-lg active:scale-95 transform duration-100">
            <i class="fa-solid fa-plus mr-2"></i> Add New Zone
        </button>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">

            <!-- Background overlay -->
            <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showModal = false" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal panel -->
            <div x-show="showModal" x-transition class="inline-block align-bottom bg-white rounded-t-2xl sm:rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full absolute bottom-0 sm:relative">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">Add Delivery Zone</h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-500"><i class="fa-solid fa-xmark text-xl"></i></button>
                    </div>

                    <div class="mt-2 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                            <input type="text" x-model="newZoneName" placeholder="e.g. Island, Outside Lagos" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                            <input type="number" x-model="newZoneFee" placeholder="0.00" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Applicable Locations (Optional)</label>
                            <select class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black text-gray-500">
                                <option>Select States/LGAs...</option>
                                <option>Lagos - Ikeja</option>
                                <option>Lagos - Lekki</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-row-reverse">
                    <button type="button" @click="showModal = false; /* In real app, save here */" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-3 bg-black text-base font-bold text-white hover:bg-gray-800 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Save Zone
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
