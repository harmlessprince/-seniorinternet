@extends('layouts.shopsynch')

@section('content')
<!-- Header -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center sticky top-0 z-10 shadow-sm">
    <a href="{{ route('settings.delivery') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </a>
    <h1 class="font-bold text-xl text-gray-900">Add New Zone</h1>
</header>

<div class="flex-1 overflow-y-auto pb-24 p-6">
    <form action="{{ route('settings.delivery') }}" method="GET" class="space-y-6">

        <div>
            <label for="zone_name" class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
            <input type="text" id="zone_name" name="zone_name" placeholder="e.g., Abuja Central" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-lg shadow-sm">
            <p class="text-xs text-gray-500 mt-1">Make it descriptive for yourself.</p>
        </div>

        <div>
            <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee</label>
            <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 text-lg font-bold">₦</span>
                </div>
                <input type="number" id="fee" name="fee" placeholder="0.00" class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-lg font-bold">
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <label class="block text-sm font-medium text-gray-900 mb-2">Select Locations (Optional Advanced)</label>
            <p class="text-xs text-gray-500 mb-4">Choose which states/LGAs fall under this price. We use this to auto-calculate at checkout.</p>

            <!-- Mock Multi-select Area -->
            <div class="border border-gray-300 rounded-xl p-4 bg-white space-y-3 max-h-48 overflow-y-auto">
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-gray-700 font-medium">Abuja (FCT)</span>
                </label>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-gray-700 font-medium">Kano</span>
                </label>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-gray-700 font-medium">Kaduna</span>
                </label>
                <label class="flex items-center space-x-3">
                    <input type="checkbox" class="h-5 w-5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                    <span class="text-gray-700 font-medium">Plateau</span>
                </label>
            </div>
        </div>

        <!-- Floating Action Button -->
        <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-gray-50 via-gray-50 to-transparent">
            <button type="submit" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-gray-900 hover:bg-black transition-colors">
                Save Zone
            </button>
        </div>
    </form>
</div>
@endsection
