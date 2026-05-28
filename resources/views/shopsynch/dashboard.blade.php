@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div x-data="dashboardFlow()" class="h-full min-h-screen relative flex flex-col bg-gray-50 pb-20">

    <!-- Top Header -->
    <div class="bg-white px-6 py-5 shadow-sm sticky top-0 z-10">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Welcome back,</p>
                <h1 class="text-xl font-bold text-gray-900">Jules Store</h1>
            </div>
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold">
                JS
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-6 flex-grow">
        <!-- Balance Card (Mock) -->
        <div class="bg-gray-900 rounded-2xl p-6 text-white mb-8 shadow-lg">
            <p class="text-gray-300 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold mb-4">₦ 45,000</h2>
            <div class="flex space-x-4 border-t border-gray-700 pt-4">
                <div>
                    <p class="text-xs text-gray-400">Orders</p>
                    <p class="font-semibold">3</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-gray-800">Recent Orders</h3>
                <a href="{{ route('shopsynch.orders') }}" class="text-blue-600 text-sm font-semibold">View All</a>
            </div>

            <div class="space-y-3">
                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">2 mins ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">₦ 25,000</p>
                        <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-medium">Pending</span>
                    </div>
                </div>

                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Gucci Bag</p>
                            <p class="text-xs text-gray-500">1 hour ago</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900">₦ 20,000</p>
                        <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Paid</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button @click="openModal = true" class="absolute bottom-24 right-6 bg-blue-600 text-white w-16 h-16 rounded-full shadow-2xl flex items-center justify-center hover:bg-blue-700 transition-colors z-20 focus:outline-none focus:ring-4 focus:ring-blue-300">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Bottom Navigation (Mock) -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-safe z-10">
        <a href="#" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>

    <!-- Quick Link Modal overlay -->
    <div x-show="openModal" class="absolute inset-0 bg-black bg-opacity-50 z-30 transition-opacity" style="display: none;" @click="openModal = false"></div>

    <!-- Quick Link Bottom Sheet -->
    <div x-show="openModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-full"
         x-transition:enter-end="transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform translate-y-0"
         x-transition:leave-end="transform translate-y-full"
         style="display: none;"
         class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl shadow-2xl z-40 max-h-[90vh] flex flex-col">

        <div class="p-6 overflow-y-auto" x-show="!linkGenerated">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Create Payment Link</h2>

            <div class="space-y-5">
                <!-- Link Type -->
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow-sm text-gray-900': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-gray-900': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Reusable Product</button>
                </div>

                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg font-bold">₦</span>
                        </div>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 border rounded-lg pl-10 px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                    </div>
                </div>

                <div x-show="linkType === 'single'" class="flex items-center justify-between">
                    <label class="text-sm font-medium text-gray-700">Quantity</label>
                    <div class="flex items-center space-x-4">
                        <button @click="quantity > 1 ? quantity-- : null" class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-600">-</button>
                        <span class="font-bold text-lg" x-text="quantity"></span>
                        <button @click="quantity++" class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center font-bold text-gray-600">+</button>
                    </div>
                </div>

                <!-- Optional Image -->
                <button class="w-full border-2 border-dashed border-gray-300 rounded-lg py-4 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-gray-400 transition-colors">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium">Add Photo (Optional)</span>
                </button>

                <button
                    @click="generateLink()"
                    :disabled="!itemName || !price"
                    class="w-full bg-blue-600 text-white rounded-xl py-4 font-bold text-lg shadow-lg disabled:opacity-50 mt-4">
                    Generate Link
                </button>
            </div>
        </div>

        <!-- Success View -->
        <div class="p-8 text-center" x-show="linkGenerated" style="display: none;">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Ready!</h2>
            <p class="text-gray-500 mb-6 text-sm">Send this to your customer to get paid.</p>

            <div class="bg-gray-100 p-4 rounded-lg mb-6 flex items-center justify-between border border-gray-200">
                <span class="text-sm font-mono text-gray-700 truncate mr-2" x-text="generatedUrl"></span>
            </div>

            <div class="space-y-3">
                <button @click="copyLink" class="w-full bg-gray-900 text-white rounded-xl py-3 font-bold flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                    <span x-text="copyText"></span>
                </button>
                <button class="w-full bg-[#25D366] text-white rounded-xl py-3 font-bold flex justify-center items-center">
                    Share to WhatsApp
                </button>
                <button @click="resetModal" class="w-full text-gray-500 font-medium py-2 mt-2">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    function dashboardFlow() {
        return {
            openModal: false,
            linkGenerated: false,
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            generatedUrl: '',
            copyText: 'Copy Link',

            generateLink() {
                // Mock link generation
                const id = Math.random().toString(36).substring(2, 8);
                this.generatedUrl = `${window.location.origin}/shopsynch/p/${id}`;
                this.linkGenerated = true;
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copyText = 'Copied!';
                    setTimeout(() => { this.copyText = 'Copy Link'; }, 2000);
                });
            },

            resetModal() {
                this.openModal = false;
                setTimeout(() => {
                    this.linkGenerated = false;
                    this.itemName = '';
                    this.price = '';
                    this.quantity = 1;
                    this.linkType = 'single';
                }, 300); // Wait for transition
            }
        }
    }
</script>
@endsection
