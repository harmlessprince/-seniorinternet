@extends('layouts.app')

@section('header')
    <div class="flex items-center">
        <a href="/orders" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order Details</h1>
    </div>
@endsection

@section('content')
<div class="p-4 space-y-6">
    <!-- Status Badge & Date -->
    <div class="flex justify-between items-center">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
            <span class="h-2 w-2 bg-yellow-400 rounded-full mr-2"></span>
            Pending Fulfillment
        </span>
        <span class="text-sm text-gray-500">Oct 24, 2:30 PM</span>
    </div>

    <!-- Product Summary -->
    <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-sm text-gray-500 mb-1">Item</p>
                <p class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</p>
                <p class="text-sm text-gray-600 mt-1">Qty: 1</p>
            </div>
        </div>
        <div class="border-t border-gray-100 pt-4 flex justify-between items-center">
            <span class="text-gray-600">Total Paid</span>
            <span class="font-bold text-xl text-green-600">₦35,000</span>
        </div>
    </div>

    <!-- Customer Information -->
    <div>
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3 px-1">Customer Info</h3>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium text-gray-900">Ngozi Adeleke</p>
                </div>
            </div>

            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-medium text-gray-900">0801 234 5678</p>
                    <a href="tel:08012345678" class="text-blue-600 text-sm font-medium mt-1 inline-block">Call Customer</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Logistics / Delivery -->
    <div>
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3 px-1">Delivery Address</h3>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <div>
                    <p class="font-medium text-gray-900">14B Admiralty Way</p>
                    <p class="text-gray-600 mt-1">Lekki Phase 1</p>
                    <p class="text-gray-600">Lagos State</p>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-sm text-gray-500">Delivery Fee Paid</p>
                <p class="font-medium text-gray-900 mt-1">₦2,500 (Lagos Island Zone)</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="pt-4 pb-8 space-y-3">
        <button onclick="markAsShipped()" id="shipBtn" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            Mark as Shipped
        </button>
        <button class="w-full flex justify-center py-4 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            Contact on WhatsApp
        </button>
    </div>
</div>

<script>
    function markAsShipped() {
        const btn = document.getElementById('shipBtn');
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Updating...';

        setTimeout(() => {
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btn.classList.add('bg-green-500', 'hover:bg-green-600');
            btn.innerHTML = '<svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Order Marked as Shipped';
            btn.disabled = true;
        }, 1500);
    }
</script>
@endsection
