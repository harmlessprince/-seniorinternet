@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div x-data="linkCreationFlow()" class="flex flex-col h-full bg-white flex-grow relative">

    <!-- Header -->
    <div class="px-6 py-6 border-b border-gray-100 flex items-center bg-white sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Main Form Content -->
    <div class="flex-grow px-6 py-6 overflow-y-auto pb-24">

        <div class="space-y-6">

            <!-- Link Type Selector -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex bg-gray-100 p-1 rounded-xl">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow-sm text-gray-900': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">
                        Single-Use Invoice
                    </button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-gray-900': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">
                        Reusable Product
                    </button>
                </div>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border" required>
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 pl-8 pr-4 border" required>
                </div>
            </div>

            <!-- Quantity -->
            <div x-show="linkType === 'reusable'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Available Quantity (Optional)</label>
                <input type="number" placeholder="Leave empty for unlimited" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-brand-500 focus:ring-brand-500 py-3 px-4 border">
            </div>

            <!-- Optional Image Upload -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-brand-600 hover:text-brand-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-brand-500">
                                <span>Upload a file</span>
                                <input id="file-upload" name="file-upload" type="file" class="sr-only">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG up to 5MB</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Action Button -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 px-6 py-4 z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button @click="generateLink()" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all flex justify-center items-center">
            Generate Link
        </button>
    </div>

    <!-- Success Modal Drawer (Overlay) -->
    <div x-show="showSuccessModal" class="absolute inset-0 z-50 flex flex-col justify-end" style="display: none;">
        <!-- Backdrop -->
        <div x-show="showSuccessModal" x-transition.opacity class="absolute inset-0 bg-gray-900 bg-opacity-50" @click="showSuccessModal = false"></div>

        <!-- Drawer Panel -->
        <div x-show="showSuccessModal" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="relative bg-white w-full rounded-t-3xl px-6 py-8 shadow-2xl flex flex-col items-center text-center">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mb-6 absolute top-3"></div>

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h2>
            <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

            <!-- The Link Box -->
            <div class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink()" class="text-brand-600 font-bold px-3 py-1 bg-brand-50 rounded-lg hover:bg-brand-100 transition-colors flex items-center whitespace-nowrap">
                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                </button>
            </div>

            <div class="w-full space-y-3">
                <button class="w-full bg-[#25D366] hover:bg-[#1DA851] text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition-all flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    Share to WhatsApp
                </button>
                <button @click="showSuccessModal = false; linkType = 'single'; itemName = ''; price = '';" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold py-3.5 px-4 rounded-xl transition-colors">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('linkCreationFlow', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            showSuccessModal: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if (this.itemName && this.price) {
                    // Mock link generation
                    const randomId = Math.random().toString(36).substring(2, 8);
                    // Use actual host for better realism, but fallback to a dummy if needed
                    const host = window.location.host || 'shopsyn.ch';
                    this.generatedUrl = `${window.location.protocol}//${host}/shopsynch/p/${randomId}`;
                    this.showSuccessModal = true;
                    this.copied = false;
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
        }))
    })
</script>
@endsection