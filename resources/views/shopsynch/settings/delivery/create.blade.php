@extends('shopsynch.layout')

@section('title', 'Add Delivery Zone')

@section('content')
<div class="h-full bg-white flex flex-col">
    <!-- Header -->
    <header class="p-6 border-b border-gray-100 flex items-center">
        <a href="/shopsynch/settings/delivery" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Add New Zone</h1>
    </header>

    <main class="flex-1 p-6 overflow-y-auto">
        <form action="/shopsynch/settings/delivery" method="GET" class="space-y-6">

            <!-- Zone Name -->
            <div>
                <label for="zone_name" class="block text-lg font-medium text-gray-700 mb-2">Zone Name</label>
                <input type="text" id="zone_name" name="zone_name" placeholder="e.g., Abuja" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
            </div>

            <!-- Delivery Fee -->
            <div>
                <label for="fee" class="block text-lg font-medium text-gray-700 mb-2">Delivery Fee (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 text-lg font-bold">₦</span>
                    </div>
                    <input type="number" id="fee" name="fee" placeholder="0.00" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 pl-10 pr-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Select Locations (Advanced) -->
            <div>
                <label class="block text-lg font-medium text-gray-700 mb-2">Covered Locations (Optional)</label>
                <p class="text-sm text-gray-500 mb-3">Select the States/LGAs this fee applies to.</p>
                <div class="border border-gray-200 rounded-lg bg-gray-50 p-4 max-h-48 overflow-y-auto space-y-2">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-800 font-medium">Abuja (FCT)</span>
                    </label>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-800 font-medium">Kano State</span>
                    </label>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-800 font-medium">Rivers State</span>
                    </label>
                    <!-- More mock states... -->
                </div>
            </div>

            <div class="pt-8">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg text-xl transition duration-150">
                    Save Zone
                </button>
            </div>
        </form>
    </main>
</div>
@endsection
