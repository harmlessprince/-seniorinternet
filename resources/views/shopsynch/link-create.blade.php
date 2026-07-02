@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Payment Link')

@section('content')
<div x-data="createLinkFlow()" class="h-full flex flex-col bg-gray-50 relative pb-20">
    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center border-b border-gray-200 sticky top-0 z-20">
        <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors mr-2">
            <i class="fa-solid fa-arrow-left text-gray-700"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form Container -->
    <div class="p-6 flex-grow overflow-y-auto">
        <div class="space-y-6">

            <!-- Link Type Toggle -->
            <div class="bg-white p-1 rounded-xl flex shadow-sm border border-gray-100">
                <button @click="linkType = 'single'" :class="{'bg-blue-100 text-blue-700 font-bold': linkType === 'single', 'text-gray-500 hover:text-gray-700': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm transition-all duration-200">
                    Single-Use Invoice
                </button>
                <button @click="linkType = 'reusable'" :class="{'bg-blue-100 text-blue-700 font-bold': linkType === 'reusable', 'text-gray-500 hover:text-gray-700': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm transition-all duration-200">
                    Reusable Product
                </button>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-5">
                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 font-medium">₦</span>
                        </div>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full pl-10 border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium">
                    </div>
                </div>

                <!-- Quantity -->
                <div x-show="linkType === 'reusable'" x-transition>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Available Quantity (Optional)</label>
                    <input type="number" x-model="quantity" placeholder="Leave blank for unlimited" class="w-full border-gray-300 border rounded-lg py-3 px-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition-colors text-base text-gray-900 font-medium">
                </div>

                <!-- Image Upload Mock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-gray-400 mb-2"></i>
                        <p class="text-sm text-gray-600">Tap to upload from gallery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate Button -->
    <div class="p-6 bg-white border-t border-gray-200 mt-auto">
        <button @click="generateLink" :disabled="!isValid()" :class="{'opacity-50 cursor-not-allowed': !isValid()}" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
            <span x-show="!isGenerating">Generate Link</span>
            <i x-show="isGenerating" class="fa-solid fa-spinner fa-spin text-xl"></i>
        </button>
    </div>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900/60 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl p-6 pb-safe relative" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" @click.away="showSuccess = false">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h2>
                <p class="text-gray-600 text-sm">Your payment link is ready to be shared with your customer.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-blue-600 font-medium truncate mr-4" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-800 transition-colors p-2">
                    <i class="fa-regular fa-copy text-xl" :class="{'text-green-500': copied}"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Hi! Here is the payment link for ' + itemName + ': ' + generatedUrl)" target="_blank" class="w-full bg-[#25D366] hover:bg-[#1da851] text-white font-bold py-4 px-6 rounded-xl shadow-md transition-all flex items-center justify-center text-lg">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i>
                    Share on WhatsApp
                </a>
                <button @click="showSuccess = false; itemName = ''; price = '';" class="w-full bg-white border-2 border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-3.5 px-6 rounded-xl transition-all">
                    Create Another Link
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkFlow', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: '',
            isGenerating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            isValid() {
                return this.itemName.trim() !== '' && this.price !== '';
            },

            generateLink() {
                if (this.isValid()) {
                    this.isGenerating = true;
                    // Mock API generation
                    setTimeout(() => {
                        const randomId = Math.random().toString(36).substring(2, 8);
                        this.generatedUrl = `https://shopsyn.ch/p/${randomId}`;
                        this.isGenerating = false;
                        this.showSuccess = true;
                    }, 800);
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl);
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }));
    });
</script>
@endsection
