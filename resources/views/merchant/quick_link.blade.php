@extends('layouts.shopsynch')

@section('title', '| Create Link')

@section('content')
<div class="px-6 py-6 bg-white min-h-screen relative">
    <!-- Header -->
    <div class="flex items-center mb-6">
        <a href="/merchant/dashboard" class="mr-4 p-2 bg-gray-100 rounded-full text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Link</h1>
    </div>

    <!-- Form -->
    <div class="space-y-5">
        <!-- Type Toggle -->
        <div class="flex p-1 bg-gray-100 rounded-xl">
            <button class="flex-1 bg-white shadow-sm py-2 rounded-lg text-sm font-medium text-gray-900">Single-Use Invoice</button>
            <button class="flex-1 py-2 rounded-lg text-sm font-medium text-gray-500">Reusable Link</button>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">What are you selling?</label>
            <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-gray-50 border text-lg">
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-medium text-lg">₦</span>
                </div>
                <input type="number" placeholder="0.00" class="w-full pl-8 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 p-3 bg-gray-50 border text-lg font-bold">
            </div>
        </div>

        <!-- Quantity -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center">
                <button class="w-10 h-10 rounded-l-lg bg-gray-200 text-gray-600 font-bold border border-gray-300">-</button>
                <input type="number" value="1" class="w-16 h-10 text-center border-t border-b border-gray-300 bg-gray-50 font-bold">
                <button class="w-10 h-10 rounded-r-lg bg-gray-200 text-gray-600 font-bold border border-gray-300">+</button>
            </div>
        </div>

        <!-- Image Upload Mock -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Add Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:bg-gray-50">
                <svg class="mx-auto h-8 w-8 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <p class="mt-1 text-sm text-gray-500">Tap to select photo</p>
            </div>
        </div>

        <!-- Action -->
        <button onclick="document.getElementById('success-modal').classList.remove('hidden')" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition active:scale-95 mt-4">
            Generate Link
        </button>
    </div>

    <!-- Success Modal Drawer (Hidden by default) -->
    <div id="success-modal" class="hidden absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50">
        <div class="bg-white w-full max-w-md rounded-t-3xl p-6 transform transition-transform shadow-2xl">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-gray-500 text-sm mt-1">Ready to share with your customer</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-800 truncate mr-2">shopsyn.ch/p/xyz123</span>
                <button class="text-blue-600 font-bold text-sm bg-blue-50 px-3 py-1.5 rounded-lg active:bg-blue-100">Copy</button>
            </div>

            <button onclick="window.location.href='/merchant/dashboard'" class="w-full flex items-center justify-center bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg mb-3">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.463 1.065 2.876 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                Share on WhatsApp
            </button>
            <button onclick="document.getElementById('success-modal').classList.add('hidden')" class="w-full text-gray-500 font-medium py-3 rounded-xl">
                Close
            </button>
        </div>
    </div>
</div>
@endsection