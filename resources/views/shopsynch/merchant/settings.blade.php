@extends('shopsynch.layout')

@section('title', 'Delivery Settings')

@section('content')
<!-- Bottom Navigation Mockup -->
<div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around py-3 z-50">
    <a href="/shopsynch/dashboard" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium mt-1">Home</span>
    </a>
    <a href="/shopsynch/orders" class="flex flex-col items-center text-gray-500 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium mt-1">Orders</span>
    </a>
    <a href="/shopsynch/settings" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium mt-1">Settings</span>
    </a>
</div>

<div class="p-6 pb-24">
    <div class="mb-6 mt-2">
        <h1 class="text-2xl font-bold text-gray-900">Delivery Settings</h1>
        <p class="text-sm text-gray-500 mt-1">Manage where you deliver and how much it costs.</p>
    </div>

    <!-- Toggle Auto Calculation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6 flex justify-between items-center">
        <div>
            <h3 class="font-bold text-gray-900">Auto Calculate Delivery</h3>
            <p class="text-xs text-gray-500">Add fee automatically at checkout</p>
        </div>
        <!-- Toggle Switch -->
        <label class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" value="" class="sr-only peer" checked>
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
        </label>
    </div>

    <h2 class="text-lg font-bold text-gray-800 mb-4">Active Zones</h2>

    <!-- Zones List -->
    <div class="space-y-3 mb-6" id="zonesList">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Lagos Mainland</h3>
                <p class="text-xs text-gray-500">Includes: Ikeja, Yaba, Surulere</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-blue-600">₦2,500</p>
                <button class="text-xs text-gray-400 hover:text-red-500 mt-1">Remove</button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Lagos Island</h3>
                <p class="text-xs text-gray-500">Includes: Lekki, VI, Ikoyi</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-blue-600">₦4,000</p>
                <button class="text-xs text-gray-400 hover:text-red-500 mt-1">Remove</button>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-gray-900">Outside Lagos</h3>
                <p class="text-xs text-gray-500">All other states</p>
            </div>
            <div class="text-right">
                <p class="font-bold text-blue-600">₦6,000</p>
                <button class="text-xs text-gray-400 hover:text-red-500 mt-1">Remove</button>
            </div>
        </div>
    </div>

    <!-- FAB for adding zone -->
    <button onclick="toggleZoneModal()" class="w-full bg-blue-50 border-2 border-dashed border-blue-300 rounded-xl p-4 flex items-center justify-center text-blue-600 hover:bg-blue-100 transition-colors shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        <span class="font-bold">Add New Zone</span>
    </button>
</div>

<!-- Add Zone Modal -->
<div id="zoneModal" class="fixed inset-0 bg-black bg-opacity-50 z-[100] hidden flex-col justify-end transition-opacity duration-300">
    <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl shadow-2xl relative transform translate-y-full transition-transform duration-300" id="zoneModalContent">

        <!-- Drag Handle -->
        <div class="w-full flex justify-center pt-3 pb-1" onclick="toggleZoneModal()">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
        </div>

        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Add Delivery Zone</h2>
                <button onclick="toggleZoneModal()" class="p-2 bg-gray-100 rounded-full text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form id="zoneForm" onsubmit="event.preventDefault(); saveZone();">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                    <input type="text" id="zoneName" placeholder="e.g. Abuja Central" class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-3.5 text-gray-500 font-bold">₦</span>
                        <input type="number" id="zoneFee" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Select Locations (Optional)</label>
                    <p class="text-xs text-gray-500 mb-2">Select which States/LGAs this applies to.</p>
                    <select class="w-full border border-gray-300 rounded-lg p-3 text-gray-700 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50">
                        <option>All States</option>
                        <option>Abuja (FCT)</option>
                        <option>Rivers</option>
                        <!-- Mock options -->
                    </select>
                </div>

                <button type="submit" id="saveZoneBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl transition duration-150 shadow-md">
                    Save Zone
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleZoneModal() {
        const modal = document.getElementById('zoneModal');
        const content = document.getElementById('zoneModalContent');

        if (modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                content.classList.remove('translate-y-full');
            }, 10);
        } else {
            content.classList.add('translate-y-full');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 300);
        }
    }

    function saveZone() {
        const btn = document.getElementById('saveZoneBtn');
        const name = document.getElementById('zoneName').value;
        const fee = document.getElementById('zoneFee').value;
        const originalText = btn.innerHTML;

        btn.innerHTML = `<svg class="animate-spin h-5 w-5 mx-auto text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

        setTimeout(() => {
            // Add to list (Mock)
            const list = document.getElementById('zonesList');
            const newZone = `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-gray-900">${name}</h3>
                        <p class="text-xs text-gray-500">Custom selection</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-blue-600">₦${parseInt(fee).toLocaleString()}</p>
                        <button class="text-xs text-gray-400 hover:text-red-500 mt-1">Remove</button>
                    </div>
                </div>
            `;
            list.insertAdjacentHTML('beforeend', newZone);

            btn.innerHTML = originalText;
            document.getElementById('zoneForm').reset();
            toggleZoneModal();
        }, 800);
    }
</script>
@endsection