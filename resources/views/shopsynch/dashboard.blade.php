@extends('shopsynch.layout')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div x-data="dashboard()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-indigo-600 text-white p-6 rounded-b-2xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-sm text-indigo-200">Welcome back,</p>
                <h1 class="text-xl font-bold">John Doe</h1>
            </div>
            <div class="h-10 w-10 bg-indigo-500 rounded-full flex items-center justify-center border-2 border-indigo-300">
                <i class="fas fa-store"></i>
            </div>
        </div>

        <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
            <p class="text-sm text-indigo-100 mb-1">Today's Revenue</p>
            <h2 class="text-3xl font-bold">₦45,500</h2>
        </div>
    </div>

    <!-- Main Content -->
    <div class="p-6 flex-grow overflow-y-auto no-scrollbar">
        <!-- Quick Actions -->
        <div class="grid grid-cols-2 gap-4 mb-8">
            <a href="/shopsynch/orders" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center space-y-2 hover:bg-gray-50 transition">
                <div class="h-10 w-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-box"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Orders</span>
            </a>
            <a href="/shopsynch/settings/delivery" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center space-y-2 hover:bg-gray-50 transition">
                <div class="h-10 w-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center">
                    <i class="fas fa-truck"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Delivery</span>
            </a>
        </div>

        <!-- Recent Orders Summary -->
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Recent Transactions</h3>
                <a href="/shopsynch/orders" class="text-sm text-indigo-600 font-medium">See all</a>
            </div>

            <div class="space-y-3">
                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Just now • Oluwaseun</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">₦25,000</p>
                    </div>
                </div>

                <!-- Order Item -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Nike Shorts</p>
                            <p class="text-xs text-gray-500">2 hrs ago • Chinedu</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-gray-900">₦12,500</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button @click="openModal = true; step = 1" class="absolute bottom-6 right-6 h-16 w-16 bg-indigo-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-indigo-700 transition transform hover:scale-105 z-10">
        <i class="fas fa-plus text-2xl"></i>
    </button>

    <!-- Create Link Modal (Bottom Sheet style on mobile) -->
    <div x-show="openModal"
         style="display: none;"
         class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900 bg-opacity-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white w-full max-h-[90%] rounded-t-3xl shadow-xl overflow-hidden flex flex-col transform transition-transform"
             @click.away="openModal = false"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <!-- Handle indicator for bottom sheet -->
            <div class="w-full flex justify-center py-3" @click="openModal = false">
                <div class="h-1.5 w-12 bg-gray-300 rounded-full"></div>
            </div>

            <!-- Modal Content Area -->
            <div class="px-6 pb-8 overflow-y-auto no-scrollbar flex-grow">

                <!-- Step 1: Form -->
                <div x-show="step === 1" x-transition.opacity>
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Create Payment Link</h2>

                    <div class="space-y-4">
                        <!-- Link Type -->
                        <div class="bg-gray-100 p-1 rounded-lg flex">
                            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-indigo-700' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">
                                Single-Use Invoice
                            </button>
                            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-indigo-700' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">
                                Reusable Link
                            </button>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                            <input type="number" x-model="price" placeholder="0.00" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                        </div>

                        <div x-show="linkType === 'single'">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" x-model="quantity" min="1" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                        </div>

                        <!-- Optional Image Upload Mock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md cursor-pointer hover:bg-gray-50 transition">
                                <div class="space-y-1 text-center">
                                    <i class="fas fa-image text-gray-400 text-3xl mb-2"></i>
                                    <div class="flex text-sm text-gray-600 justify-center">
                                        <span class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none">
                                            <span>Upload a file</span>
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button @click="generateLink" :disabled="!isFormValid" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition-colors">
                                Generate Link
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Success -->
                <div x-show="step === 2" x-transition.opacity class="text-center py-6">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6">
                        <i class="fas fa-check text-2xl text-green-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Created!</h2>
                    <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

                    <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-8">
                        <span class="text-gray-800 font-medium truncate mr-4" x-text="generatedUrl"></span>
                        <button @click="copyLink" class="text-indigo-600 hover:text-indigo-800 focus:outline-none font-bold text-sm flex-shrink-0">
                            <span x-show="!copied"><i class="fas fa-copy mr-1"></i> Copy</span>
                            <span x-show="copied" class="text-green-600"><i class="fas fa-check mr-1"></i> Copied!</span>
                        </button>
                    </div>

                    <div class="space-y-3">
                        <button class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none transition-colors">
                            <i class="fab fa-whatsapp text-lg mr-2"></i> Share directly to WhatsApp
                        </button>
                        <button @click="openModal = false" class="w-full flex justify-center py-3 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-colors">
                            Done
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            openModal: false,
            step: 1,
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.price !== '' && Number(this.price) > 0;
            },

            generateLink() {
                if (this.isFormValid) {
                    // Generate a random ID for the mock
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `${window.location.origin}/shopsynch/p/${randomId}`;
                    this.step = 2;
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2000);
                });
            }
        }));
    });
</script>
@endsection