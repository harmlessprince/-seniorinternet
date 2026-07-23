@extends('shopsynch.layouts.main')

@section('title', 'Create Link')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900">
        <i class="fa-solid fa-xmark text-xl"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">New Payment Link</h1>
    <div class="w-6"></div> <!-- Spacer for centering -->
@endsection

@section('main_classes', 'bg-white')

@section('content')
<div class="p-4" x-data="{ linkType: 'single', hasImage: false }">
    <form action="{{ route('shopsynch.link.success') }}" method="GET">

        <!-- Type Selector -->
        <div class="flex p-1 bg-gray-100 rounded-xl mb-6">
            <button type="button" @click="linkType = 'single'"
                class="flex-1 py-2 text-sm font-semibold rounded-lg transition"
                :class="linkType === 'single' ? 'bg-white shadow-sm text-black' : 'text-gray-500'">
                Single Invoice
            </button>
            <button type="button" @click="linkType = 'reusable'"
                class="flex-1 py-2 text-sm font-semibold rounded-lg transition"
                :class="linkType === 'reusable' ? 'bg-white shadow-sm text-black' : 'text-gray-500'">
                Reusable Product
            </button>
        </div>

        <div class="mb-4">
            <p class="text-xs text-gray-500 mb-2" x-text="linkType === 'single' ? 'Ideal for sending to a specific customer in DM.' : 'Ideal for putting in your bio or sharing broadly.'"></p>
        </div>

        <!-- Image Upload (Visual Mockup) -->
        <div class="mb-6 flex justify-center">
            <button type="button" @click="hasImage = !hasImage" class="relative w-24 h-24 bg-gray-50 border-2 border-dashed border-gray-300 rounded-2xl flex flex-col items-center justify-center text-gray-400 hover:text-blue-500 hover:border-blue-500 transition overflow-hidden">
                <template x-if="!hasImage">
                    <div class="flex flex-col items-center">
                        <i class="fa-solid fa-camera mb-1 text-xl"></i>
                        <span class="text-[10px] font-semibold uppercase">Add Photo</span>
                    </div>
                </template>
                <template x-if="hasImage">
                    <div class="absolute inset-0 bg-gray-200">
                        <img src="https://via.placeholder.com/150/e2e8f0/64748b?text=Sneakers" class="w-full h-full object-cover">
                        <div class="absolute top-1 right-1 bg-black/50 rounded-full p-1 text-white text-[10px]">
                            <i class="fa-solid fa-pen"></i>
                        </div>
                    </div>
                </template>
            </button>
        </div>

        <!-- Form Fields -->
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Item Name</label>
                <input type="text" placeholder="e.g. AirForce 1 - Size 42" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black focus:bg-white text-lg">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 text-lg font-bold">₦</span>
                    </div>
                    <input type="number" placeholder="0.00" required class="w-full pl-9 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black focus:bg-white text-lg">
                </div>
            </div>

            <div x-show="linkType === 'single'">
                <label class="block text-sm font-bold text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center space-x-4">
                    <input type="number" value="1" min="1" class="w-24 px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black focus:bg-white text-center text-lg">
                    <span class="text-sm text-gray-500">Fixed for this invoice</span>
                </div>
            </div>

            <div x-show="linkType === 'reusable'">
                <label class="block text-sm font-bold text-gray-700 mb-1">Stock Limit (Optional)</label>
                <input type="number" placeholder="Leave blank for unlimited" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-black focus:bg-white">
            </div>
        </div>

        <div class="mt-8">
            <button type="submit" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition text-lg flex justify-center items-center">
                Generate Link <i class="fa-solid fa-arrow-right ml-2"></i>
            </button>
        </div>
    </form>
</div>
@endsection
