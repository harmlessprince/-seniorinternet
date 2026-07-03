@extends('shopsynch.layouts.mobile')

@section('header_title', 'Delivery Settings')

@section('header_actions')
<a href="{{ route('shopsynch.dashboard') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-arrow-left text-xl"></i>
</a>
@endsection

@section('content')
<div class="pb-24" x-data="{ autoCalc: true }">
    <div class="mb-6">
        <p class="text-gray-600 text-sm">Define delivery zones so your customers' totals are calculated automatically at checkout.</p>
    </div>

    <!-- Toggle Auto-Calculation -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
        <div>
            <div class="font-bold text-gray-800">Auto Delivery Calculation</div>
            <div class="text-xs text-gray-500">Enable location-based fees</div>
        </div>
        <button @click="autoCalc = !autoCalc" :class="autoCalc ? 'bg-blue-600' : 'bg-gray-300'" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
            <span :class="autoCalc ? 'translate-x-6' : 'translate-x-1'" class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"></span>
        </button>
    </div>

    <div x-show="autoCalc" x-transition>
        <h3 class="font-bold text-gray-800 mb-3">Active Zones</h3>

        <div class="space-y-3">
            <!-- Zone 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-800">Lagos Mainland</div>
                    <div class="text-xs text-gray-500">Includes: Ikeja, Yaba, Surulere...</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-blue-600">₦2,500</div>
                    <button class="text-xs text-gray-400 mt-1 hover:text-gray-600"><i class="fas fa-edit"></i> Edit</button>
                </div>
            </div>

            <!-- Zone 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-800">Lagos Island</div>
                    <div class="text-xs text-gray-500">Includes: Lekki, VI, Ikoyi...</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-blue-600">₦4,000</div>
                    <button class="text-xs text-gray-400 mt-1 hover:text-gray-600"><i class="fas fa-edit"></i> Edit</button>
                </div>
            </div>

            <!-- Zone 3 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <div class="font-bold text-gray-800">Outside Lagos</div>
                    <div class="text-xs text-gray-500">All other states</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-blue-600">₦6,000</div>
                    <button class="text-xs text-gray-400 mt-1 hover:text-gray-600"><i class="fas fa-edit"></i> Edit</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<a href="{{ route('shopsynch.add_zone') }}" class="absolute bottom-6 right-6 bg-blue-600 text-white rounded-full h-16 w-16 flex items-center justify-center shadow-2xl hover:bg-blue-700 transition-colors z-20">
    <i class="fas fa-plus text-2xl"></i>
</a>
@endsection
