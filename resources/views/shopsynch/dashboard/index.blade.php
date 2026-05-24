@extends('shopsynch.layout')

@section('title', 'Merchant Dashboard - ShopSynch')

@section('content')
<div x-data="{
    activeTab: 'home',
    showKYCModal: true,
    bankName: '',
    accountNumber: '',
    accountName: '',
    bvn: '',

    // Simulate auto-resolution
    resolveAccount() {
        if (this.accountNumber.length === 10 && this.bankName !== '') {
            this.accountName = 'JOHN DOE (Verified via Paystack)';
        } else {
            this.accountName = '';
        }
    },

    // Quick link state
    showLinkModal: false,
    showSuccessModal: false,
    generatedLink: '',
    generateLink() {
        this.showLinkModal = false;
        this.generatedLink = 'shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
        this.showSuccessModal = true;
    },
    copyLink() {
        navigator.clipboard.writeText(this.generatedLink);
        alert('Link copied to clipboard!');
    }
}">

    <!-- Header -->
    <header class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
        <h1 class="text-xl font-bold">ShopSynch</h1>
        <div class="w-8 h-8 rounded-full bg-white text-blue-600 flex items-center justify-center font-bold">
            JD
        </div>
    </header>

    <!-- Content Area -->
    <div class="p-4">
        <!-- Home Tab -->
        <div x-show="activeTab === 'home'" class="space-y-6">

            <!-- Quick Link Action -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
                <h2 class="text-lg font-semibold text-gray-800 mb-2">Sell on WhatsApp easily</h2>
                <p class="text-sm text-gray-500 mb-4">Generate a secure payment link in seconds.</p>
                <button @click="showLinkModal = true" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition duration-150 flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Payment Link
                </button>
            </div>

            <!-- Recent Orders Summary -->
            <div>
                <h3 class="text-md font-bold text-gray-700 mb-3">Recent Incoming</h3>
                <div class="space-y-3">
                    <!-- Sample Order 1 -->
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-gray-800">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Today, 2:30 PM • Adewale M.</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-green-600">₦25,000</p>
                            <span class="inline-block bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full mt-1">Pending</span>
                        </div>
                    </div>
                    <!-- Sample Order 2 -->
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-gray-800">Samsung S21 Case</p>
                            <p class="text-xs text-gray-500">Yesterday • Chika O.</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-green-600">₦5,000</p>
                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full mt-1">Shipped</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Tab -->
        <div x-show="activeTab === 'orders'" style="display: none;" x-data="{ orderTab: 'new' }">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Orders</h2>

            <!-- Sub Tabs -->
            <div class="flex space-x-2 mb-4 bg-gray-100 p-1 rounded-lg">
                <button @click="orderTab = 'new'" :class="{'bg-white shadow text-blue-600': orderTab === 'new', 'text-gray-500': orderTab !== 'new'}" class="flex-1 py-1.5 text-sm font-medium rounded-md transition">New</button>
                <button @click="orderTab = 'shipped'" :class="{'bg-white shadow text-blue-600': orderTab === 'shipped', 'text-gray-500': orderTab !== 'shipped'}" class="flex-1 py-1.5 text-sm font-medium rounded-md transition">Shipped</button>
                <button @click="orderTab = 'completed'" :class="{'bg-white shadow text-blue-600': orderTab === 'completed', 'text-gray-500': orderTab !== 'completed'}" class="flex-1 py-1.5 text-sm font-medium rounded-md transition">Completed</button>
            </div>

            <!-- New Orders List -->
            <div x-show="orderTab === 'new'" class="space-y-3">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-bold text-gray-800">AirForce 1 - Size 42</h3>
                            <p class="text-sm text-gray-500">Adewale M. • 08012345678</p>
                        </div>
                        <p class="font-bold text-green-600">₦25,000</p>
                    </div>
                    <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded mb-3">
                        <span class="font-semibold">Delivery:</span> 12, Allen Avenue, Ikeja, Lagos
                    </div>
                    <button class="w-full bg-blue-100 text-blue-700 font-semibold py-2 rounded-lg hover:bg-blue-200 transition text-sm">
                        Mark as Shipped
                    </button>
                </div>
            </div>

            <!-- Shipped Orders List -->
            <div x-show="orderTab === 'shipped'" class="space-y-3" style="display: none;">
                 <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-bold text-gray-800">Samsung S21 Case</h3>
                            <p class="text-sm text-gray-500">Chika O. • 08098765432</p>
                        </div>
                        <p class="font-bold text-green-600">₦5,000</p>
                    </div>
                    <div class="text-sm text-gray-600 bg-gray-50 p-2 rounded">
                        <span class="font-semibold">Delivery:</span> 4B Admiralty Way, Lekki, Lagos
                    </div>
                </div>
            </div>

            <!-- Completed Orders List -->
            <div x-show="orderTab === 'completed'" class="text-center py-8" style="display: none;">
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </div>

        <!-- Settings Tab -->
        <div x-show="activeTab === 'settings'" style="display: none;" x-data="{
            showAddZoneModal: false,
            autoDelivery: true
        }">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Settings</h2>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-800">Auto Delivery Calculation</h3>
                        <p class="text-xs text-gray-500">Add fees dynamically at checkout</p>
                    </div>
                    <!-- Toggle Switch -->
                    <button @click="autoDelivery = !autoDelivery" :class="{'bg-green-500': autoDelivery, 'bg-gray-300': !autoDelivery}" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out">
                        <span :class="{'translate-x-5': autoDelivery, 'translate-x-0': !autoDelivery}" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"></span>
                    </button>
                </div>
            </div>

            <div class="mb-4 flex justify-between items-end">
                <h3 class="font-bold text-gray-700">Delivery Zones</h3>
                <button @click="showAddZoneModal = true" class="text-sm text-blue-600 font-semibold">+ Add Zone</button>
            </div>

            <div class="space-y-3">
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-800">Lagos Mainland</p>
                        <p class="text-xs text-gray-500">Ikeja, Yaba, Surulere...</p>
                    </div>
                    <p class="font-bold text-gray-700">₦2,500</p>
                </div>
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-800">Lagos Island</p>
                        <p class="text-xs text-gray-500">Lekki, VI, Ikoyi...</p>
                    </div>
                    <p class="font-bold text-gray-700">₦4,000</p>
                </div>
            </div>

            <!-- Add Zone Modal -->
            <div x-show="showAddZoneModal" class="absolute inset-0 bg-gray-900 bg-opacity-75 z-50 flex items-center justify-center p-4" style="display: none;">
                <div @click.away="showAddZoneModal = false" class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6">
                    <h3 class="text-lg font-bold mb-4">Add Delivery Zone</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Zone Name</label>
                            <input type="text" placeholder="e.g. Outside Lagos" class="w-full border border-gray-300 rounded-lg p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Fee (₦)</label>
                            <input type="number" placeholder="6000" class="w-full border border-gray-300 rounded-lg p-3">
                        </div>
                        <button @click="showAddZoneModal = false" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg mt-2">
                            Save Zone
                        </button>
                        <button @click="showAddZoneModal = false" class="w-full bg-white text-gray-600 font-semibold py-2 px-4 rounded-lg">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <nav class="bg-white border-t border-gray-200 absolute bottom-12 w-full flex justify-around p-3 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <button @click="activeTab = 'home'" :class="{'text-blue-600': activeTab === 'home', 'text-gray-500': activeTab !== 'home'}" class="flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs mt-1 font-medium">Home</span>
        </button>
        <button @click="activeTab = 'orders'" :class="{'text-blue-600': activeTab === 'orders', 'text-gray-500': activeTab !== 'orders'}" class="flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span class="text-xs mt-1 font-medium">Orders</span>
        </button>
        <button @click="activeTab = 'settings'" :class="{'text-blue-600': activeTab === 'settings', 'text-gray-500': activeTab !== 'settings'}" class="flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="text-xs mt-1 font-medium">Settings</span>
        </button>
    </nav>

    <!-- Flow 0: KYC Modal -->
    <div x-show="showKYCModal" class="absolute inset-0 bg-gray-900 bg-opacity-75 z-50 flex flex-col items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6 relative">
            <h2 class="text-xl font-bold text-gray-800 mb-2">Where should we send your money?</h2>
            <p class="text-sm text-gray-600 mb-6">Setup your payout account before creating links.</p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                    <select x-model="bankName" @change="resolveAccount" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                        <option value="">Select Bank</option>
                        <option value="GTBank">GTBank</option>
                        <option value="Access">Access Bank</option>
                        <option value="Opay">Opay</option>
                        <option value="Moniepoint">Moniepoint</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                    <input type="text" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="0123456789" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg tracking-widest">
                </div>

                <div x-show="accountName" class="p-3 bg-green-50 border border-green-200 rounded-lg flex items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 mt-0.5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <p class="text-sm text-green-800 font-medium" x-text="accountName"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN (Optional for verification)</label>
                    <input type="text" x-model="bvn" placeholder="11 digits" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>

                <div class="text-xs text-gray-500 mt-2 bg-gray-50 p-2 rounded">
                    <strong>Note:</strong> For compliance, payouts will be sent precisely to <span x-text="accountName || 'the resolved account name'"></span>.
                </div>

                <button @click="showKYCModal = false" :disabled="!accountName" :class="{'opacity-50 cursor-not-allowed': !accountName}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg mt-4 shadow-md transition duration-150">
                    Connect Bank Account
                </button>
            </div>
        </div>
    </div>

    <!-- Flow 1: Create Quick Link Modal -->
    <div x-show="showLinkModal" class="absolute inset-0 bg-gray-900 bg-opacity-75 z-50 flex flex-col justify-end" style="display: none;">
        <!-- Drawer sliding up from bottom -->
        <div @click.away="showLinkModal = false" class="bg-white rounded-t-2xl shadow-2xl w-full h-5/6 flex flex-col transform transition-transform duration-300">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50 rounded-t-2xl">
                <h2 class="text-lg font-bold text-gray-800">New Payment Link</h2>
                <button @click="showLinkModal = false" class="text-gray-500 hover:text-gray-700 bg-gray-200 rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto flex-grow space-y-5">
                <!-- Link Type -->
                <div class="bg-gray-50 p-1 rounded-lg flex border border-gray-200">
                    <button class="flex-1 py-2 text-sm font-medium rounded-md shadow bg-white text-gray-800">Single-Use Invoice</button>
                    <button class="flex-1 py-2 text-sm font-medium rounded-md text-gray-500">Reusable Link</button>
                </div>

                <!-- Product Image -->
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer hover:bg-gray-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm text-blue-600 font-medium">Add Product Photo</span>
                </div>

                <!-- Item Details -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>

                <div class="flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                    </div>
                    <div class="w-24">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                        <input type="number" value="1" min="1" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg text-center">
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-gray-100 bg-white">
                <button @click="generateLink" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-150 text-lg">
                    Generate Link
                </button>
            </div>
        </div>
    </div>

    <!-- Flow 1: Success Modal (Link Generated) -->
    <div x-show="showSuccessModal" class="absolute inset-0 bg-gray-900 bg-opacity-75 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 text-center transform transition-all">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-xl leading-6 font-bold text-gray-900 mb-2">Link Ready!</h3>
            <p class="text-sm text-gray-500 mb-6">Share this directly with your customer on WhatsApp.</p>

            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 mb-6 flex items-center justify-between">
                <span class="text-blue-600 font-mono text-sm truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3 px-4 rounded-xl shadow transition flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    Share to WhatsApp
                </button>
                <button @click="showSuccessModal = false" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-3 px-4 rounded-xl shadow-sm hover:bg-gray-50 transition">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
