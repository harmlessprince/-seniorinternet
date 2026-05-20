@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<!-- Bottom Navigation Mockup -->
<div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around py-3 z-50">
    <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium mt-1">Home</span>
    </a>
    <a href="/shopsynch/orders" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium mt-1">Orders</span>
    </a>
    <a href="/shopsynch/settings" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium mt-1">Settings</span>
    </a>
</div>

<div class="p-6 pb-24">
    <div class="mb-6 mt-2">
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 mb-6">
        <button class="flex-1 pb-3 text-sm font-bold text-blue-600 border-b-2 border-blue-600">Pending (2)</button>
        <button class="flex-1 pb-3 text-sm font-medium text-gray-500 hover:text-gray-700">Shipped</button>
        <button class="flex-1 pb-3 text-sm font-medium text-gray-500 hover:text-gray-700">Completed</button>
    </div>

    <!-- Order List -->
    <div class="space-y-4">
        <!-- Order Card 1 -->
        <div onclick="openOrderDetails('ORD-9823')" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 cursor-pointer hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-xs font-bold text-gray-400">#ORD-9823</span>
                    <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                </div>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-[10px] font-bold uppercase tracking-wider">Pending</span>
            </div>

            <div class="flex justify-between items-end">
                <div class="text-sm text-gray-600">
                    <p class="mb-1"><span class="text-gray-400">Buyer:</span> Sarah Johnson</p>
                    <p class="text-xs text-gray-400">Today, 2:30 PM</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-lg text-gray-900">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Order Card 2 -->
        <div onclick="openOrderDetails('ORD-9822')" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 cursor-pointer hover:border-blue-300 transition-colors">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <span class="text-xs font-bold text-gray-400">#ORD-9822</span>
                    <h3 class="font-bold text-gray-900">G-Shock Watch</h3>
                </div>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-[10px] font-bold uppercase tracking-wider">Pending</span>
            </div>

            <div class="flex justify-between items-end">
                <div class="text-sm text-gray-600">
                    <p class="mb-1"><span class="text-gray-400">Buyer:</span> Michael Okorie</p>
                    <p class="text-xs text-gray-400">Yesterday, 4:15 PM</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-lg text-gray-900">₦20,000</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div id="orderDetailsModal" class="fixed inset-0 bg-gray-50 z-[100] hidden flex-col overflow-y-auto pb-24 transition-transform duration-300 transform translate-x-full">
    <!-- Header -->
    <div class="bg-white p-4 flex items-center border-b border-gray-200 sticky top-0 z-10">
        <button onclick="closeOrderDetails()" class="mr-4 p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </button>
        <h2 class="text-lg font-bold text-gray-900">Order Details</h2>
    </div>

    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900" id="detailOrderId">#ORD-9823</h1>
                <p class="text-sm text-gray-500">Paid on Oct 24, 2:30 PM</p>
            </div>
            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-lg text-xs font-bold uppercase tracking-wider">Pending Fulfillment</span>
        </div>

        <!-- Product Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Item Details</h3>
            <div class="flex justify-between items-center mb-2">
                <p class="font-semibold text-gray-800">AirForce 1 - Size 42</p>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
            <p class="text-sm text-gray-500 mb-4">Qty: 1</p>

            <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                <p class="text-sm text-gray-500">Delivery Fee</p>
                <p class="font-semibold text-gray-800">₦2,500</p>
            </div>
            <div class="mt-2 flex justify-between items-center">
                <p class="text-base font-bold text-gray-800">Total Paid</p>
                <p class="text-xl font-bold text-blue-600">₦27,500</p>
            </div>
        </div>

        <!-- Customer Info - HIGHLIGHTED -->
        <div class="bg-blue-50 rounded-xl border border-blue-100 p-5 mb-6">
            <h3 class="text-sm font-bold text-blue-400 uppercase tracking-wider mb-3">Delivery Information</h3>

            <div class="mb-4">
                <p class="text-xs text-blue-500 mb-1">Customer Name</p>
                <p class="font-bold text-gray-900">Sarah Johnson</p>
            </div>

            <div class="mb-4">
                <p class="text-xs text-blue-500 mb-1">Phone Number</p>
                <div class="flex justify-between items-center">
                    <p class="font-bold text-gray-900 font-mono">0801 234 5678</p>
                    <a href="tel:08012345678" class="text-blue-600 bg-white p-2 rounded-full shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </a>
                </div>
            </div>

            <div>
                <p class="text-xs text-blue-500 mb-1">Full Address</p>
                <p class="font-semibold text-gray-900 leading-snug">
                    14 Admiralty Way, Lekki Phase 1<br>
                    Eti-Osa LGA<br>
                    Lagos State
                </p>
            </div>
        </div>

        <button onclick="markAsShipped()" id="shipBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl transition duration-150 shadow-md flex justify-center items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            Mark as Shipped
        </button>
    </div>
</div>

<script>
    function openOrderDetails(orderId) {
        document.getElementById('detailOrderId').innerText = '#' + orderId;
        const modal = document.getElementById('orderDetailsModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        // Slight delay for animation
        setTimeout(() => {
            modal.classList.remove('translate-x-full');
        }, 10);
    }

    function closeOrderDetails() {
        const modal = document.getElementById('orderDetailsModal');
        modal.classList.add('translate-x-full');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    function markAsShipped() {
        const btn = document.getElementById('shipBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = `<svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

        setTimeout(() => {
            btn.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Marked as Shipped`;
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btn.classList.add('bg-green-600', 'hover:bg-green-700');

            setTimeout(() => {
                closeOrderDetails();
                // Reset button for next time
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
                    btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                }, 300);
            }, 1000);
        }, 800);
    }
</script>
@endsection