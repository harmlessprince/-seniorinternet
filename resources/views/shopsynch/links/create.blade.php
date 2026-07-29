@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Create Link')

@section('header')
<header class="p-4 border-b border-gray-100 flex items-center bg-white sticky top-0 z-10">
    <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 rounded-full transition-colors">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-900 ml-2">Create Payment Link</h1>
</header>
@endsection

@section('content')
<div class="px-6 py-4 flex-1 flex flex-col" x-data="createLinkForm()">
    <form @submit.prevent="generateLink" class="flex flex-col flex-1">

        <!-- Link Type Toggle -->
        <div class="mb-6 bg-gray-100 p-1 rounded-xl flex text-sm font-medium">
            <button type="button"
                @click="linkType = 'single'"
                :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg transition-all">
                Single-Use Invoice
            </button>
            <button type="button"
                @click="linkType = 'reusable'"
                :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'"
                class="flex-1 py-2 rounded-lg transition-all">
                Reusable Link
            </button>
        </div>

        <!-- Item Name -->
        <div class="mb-5">
            <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">What are you selling?</label>
            <input type="text" id="item_name" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
        </div>

        <!-- Price -->
        <div class="mb-5 relative">
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pt-6 pointer-events-none text-gray-500 font-medium">
                ₦
            </div>
            <input type="text" id="price" x-model="price" @input="formatPrice" placeholder="0.00" inputmode="numeric" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-lg font-semibold rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 pl-8 transition-all">
        </div>

        <!-- Quantity -->
        <div class="mb-5" x-show="linkType === 'single'">
            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center">
                <button type="button" @click="quantity > 1 ? quantity-- : null" class="w-12 h-12 bg-gray-100 rounded-l-xl border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                    <i class="fa-solid fa-minus"></i>
                </button>
                <input type="number" id="quantity" x-model="quantity" min="1" class="h-12 w-20 text-center bg-gray-50 border-y border-gray-300 text-gray-900 font-semibold focus:ring-0 focus:outline-none">
                <button type="button" @click="quantity++" class="w-12 h-12 bg-gray-100 rounded-r-xl border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        </div>

        <!-- Add Image -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center bg-gray-50 text-gray-500 cursor-pointer hover:bg-gray-100 transition-colors">
                <i class="fa-regular fa-image text-2xl mb-2"></i>
                <span class="text-sm">Tap to upload photo</span>
            </div>
        </div>

        <!-- Spacer -->
        <div class="flex-grow"></div>

        <!-- Submit Button -->
        <div class="mt-auto pb-6">
            <button type="submit"
                :disabled="!isValid"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-xl text-lg px-5 py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-md flex items-center justify-center">
                <template x-if="isGenerating">
                    <i class="fa-solid fa-spinner fa-spin mr-2"></i>
                </template>
                <span x-text="isGenerating ? 'Generating...' : 'Generate Link'"></span>
            </button>
        </div>
    </form>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccess"
         class="absolute inset-0 z-50 flex items-end justify-center bg-black/40 backdrop-blur-sm transition-opacity"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <div class="bg-white w-full rounded-t-3xl p-6 pb-12 shadow-2xl transform transition-transform"
             @click.away="showSuccess = false"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-sm text-gray-500 mt-1">Share this with your customer to get paid.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-4" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-blue-600 font-semibold text-sm shrink-0 flex items-center">
                    <i class="fa-regular fa-copy mr-1"></i> <span x-text="copyText"></span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] text-white font-medium rounded-xl py-3.5 px-4 flex items-center justify-center gap-2 shadow-sm">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    Share directly to WhatsApp
                </button>
                <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="w-full bg-gray-100 text-gray-700 font-medium rounded-xl py-3.5 px-4 flex items-center justify-center">
                    Back to Dashboard
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkForm', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            isGenerating: false,
            showSuccess: false,
            generatedUrl: 'shopsyn.ch/p/xyz123',
            copyText: 'Copy',

            get isValid() {
                return this.itemName.trim() !== '' && this.price !== '';
            },

            formatPrice(e) {
                // Remove non-numeric characters
                let val = this.price.replace(/\D/g, '');
                // Format with commas
                this.price = val.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            },

            generateLink() {
                if (!this.isValid) return;

                this.isGenerating = true;
                // Mock API call to generate link
                setTimeout(() => {
                    this.isGenerating = false;
                    // Generate a random ID for the demo
                    const randomId = Math.random().toString(36).substring(2, 8);
                    // Use actual url based on current host for demo
                    const baseUrl = window.location.origin;
                    this.generatedUrl = `${baseUrl}/shopsynch/p/${randomId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copyText = 'Copied!';
                    setTimeout(() => {
                        this.copyText = 'Copy';
                    }, 2000);
                });
            }
        }))
    })
</script>
@endsection
