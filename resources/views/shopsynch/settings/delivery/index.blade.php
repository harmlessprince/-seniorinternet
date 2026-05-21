@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<div class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/dashboard" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
    </header>

    <main class="flex-1 p-6 overflow-y-auto">

        <!-- Main Toggle -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center mb-8">
            <div>
                <h2 class="font-bold text-gray-900">Auto-Calculate Fees</h2>
                <p class="text-sm text-gray-500">Add delivery cost at checkout</p>
            </div>
            <!-- Toggle Switch Mock -->
            <div class="w-14 h-8 bg-blue-600 rounded-full flex items-center p-1 cursor-pointer">
                <div class="w-6 h-6 bg-white rounded-full shadow-md transform translate-x-6 transition-transform"></div>
            </div>
        </div>

        <h2 class="text-lg font-bold text-gray-800 mb-4">Active Zones</h2>

        <!-- Zones List -->
        <div class="space-y-4 mb-8">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900">Lagos Mainland</h3>
                    <p class="text-sm text-gray-500">Ikeja, Yaba, Surulere...</p>
                </div>
                <span class="font-bold text-lg text-gray-800">₦2,500</span>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900">Lagos Island</h3>
                    <p class="text-sm text-gray-500">Lekki, VI, Ikoyi...</p>
                </div>
                <span class="font-bold text-lg text-gray-800">₦4,000</span>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-gray-900">Outside Lagos</h3>
                    <p class="text-sm text-gray-500">All other states</p>
                </div>
                <span class="font-bold text-lg text-gray-800">₦6,000</span>
            </div>
        </div>

        <!-- Add Button -->
        <a href="/shopsynch/settings/delivery/create" class="flex items-center justify-center w-full bg-white border-2 border-dashed border-gray-300 hover:border-blue-500 hover:bg-blue-50 text-blue-600 font-bold py-4 rounded-xl transition duration-150">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Add New Zone
        </a>

    </main>
</div>
@endsection
