@extends('layouts.merchant')

@section('content')
<!-- Header -->
<div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200 sticky top-0 z-20">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

    <!-- Tabs -->
    <div class="flex space-x-1 bg-gray-100 p-1 rounded-lg">
        <button class="flex-1 bg-white shadow-sm py-2 rounded-md text-sm font-bold text-gray-900">Pending <span class="ml-1 bg-red-100 text-red-600 py-0.5 px-2 rounded-full text-xs">2</span></button>
        <button class="flex-1 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700">Shipped</button>
        <button class="flex-1 py-2 rounded-md text-sm font-medium text-gray-500 hover:text-gray-700">Completed</button>
    </div>
</div>

<!-- Order List -->
<div class="p-4 space-y-4 mb-20">

    <!-- Order Card 1 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex justify-between items-start mb-3 border-b border-gray-50 pb-3">
            <div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">
                    Awaiting Fulfillment
                </span>
                <p class="text-xs text-gray-500">Ord #1024 • Today, 10:42 AM</p>
            </div>
            <p class="text-lg font-bold text-gray-900">₦25,000</p>
        </div>

        <div class="mb-4">
            <h3 class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42 (x1)</h3>

            <div class="mt-3 bg-gray-50 rounded-lg p-3 text-sm">
                <div class="flex items-start mb-2">
                    <i class="fas fa-user text-gray-400 mt-1 w-5"></i>
                    <div>
                        <p class="font-bold text-gray-800">Chidi Okafor</p>
                        <p class="text-blue-600">0801 234 5678</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1 w-5"></i>
                    <p class="text-gray-600">15 Admiralty Way, Lekki Phase 1, Lagos</p>
                </div>
            </div>
        </div>

        <div class="flex space-x-3 mt-4 pt-3 border-t border-gray-50">
            <button class="flex-1 bg-white border border-gray-300 text-gray-700 font-medium py-2 rounded-lg text-sm hover:bg-gray-50">
                <i class="fab fa-whatsapp text-green-500 mr-1"></i> Message
            </button>
            <button class="flex-1 bg-blue-600 text-white font-medium py-2 rounded-lg text-sm shadow-sm hover:bg-blue-700">
                Mark Shipped
            </button>
        </div>
    </div>

    <!-- Order Card 2 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <div class="flex justify-between items-start mb-3 border-b border-gray-50 pb-3">
            <div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">
                    Awaiting Fulfillment
                </span>
                <p class="text-xs text-gray-500">Ord #1023 • Yesterday, 4:15 PM</p>
            </div>
            <p class="text-lg font-bold text-gray-900">₦12,500</p>
        </div>

        <div class="mb-4">
            <h3 class="font-bold text-gray-900 text-sm">Wireless Earbuds Pro (x1)</h3>

            <div class="mt-3 bg-gray-50 rounded-lg p-3 text-sm">
                <div class="flex items-start mb-2">
                    <i class="fas fa-user text-gray-400 mt-1 w-5"></i>
                    <div>
                        <p class="font-bold text-gray-800">Aisha Bello</p>
                        <p class="text-blue-600">0908 765 4321</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1 w-5"></i>
                    <p class="text-gray-600">Shop 12, Wuse Market, Abuja</p>
                </div>
            </div>
        </div>

        <div class="flex space-x-3 mt-4 pt-3 border-t border-gray-50">
            <button class="flex-1 bg-white border border-gray-300 text-gray-700 font-medium py-2 rounded-lg text-sm hover:bg-gray-50">
                <i class="fab fa-whatsapp text-green-500 mr-1"></i> Message
            </button>
            <button class="flex-1 bg-blue-600 text-white font-medium py-2 rounded-lg text-sm shadow-sm hover:bg-blue-700">
                Mark Shipped
            </button>
        </div>
    </div>

</div>
@endsection