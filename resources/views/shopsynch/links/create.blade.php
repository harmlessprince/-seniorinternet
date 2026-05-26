@extends('shopsynch.layouts.app')

@section('title', 'Create Link - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-white" x-data="createLinkForm()">
    <!-- Header -->
    <div class="p-6 border-b border-gray-100 flex items-center">
        <a href="/shopsynch/dashboard" class="mr-4 text-gray-500 hover:text-black transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Create Payment Link</h1>
    </div>

    <!-- Form Content -->
    <div class="p-6 flex-1 overflow-y-auto">
        <form @submit.prevent="generateLink">

            <!-- Link Type Selector -->
            <div class="mb-6 bg-gray-50 p-1 rounded-xl flex">
                <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm text-black': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-semibold rounded-lg transition">
                    Single-Use Invoice
                </button>
                <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-black': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-semibold rounded-lg transition">
                    Reusable Link
                </button>
            </div>

            <!-- Item Name -->
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
            </div>

            <!-- Price -->
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price (₦)</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-bold">₦</span>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 pl-8 border">
                </div>
            </div>

            <!-- Quantity Options (Visible if reusable) -->
            <div class="mb-5" x-show="linkType === 'reusable'" x-collapse>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Allow Multiple Quantities?</label>
                <select x-model="allowMultiple" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
                    <option value="yes">Yes, customer can choose quantity</option>
                    <option value="no">No, limit to 1 per order</option>
                </select>
            </div>

            <!-- Image Upload (Mock) -->
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-green-400 transition cursor-pointer">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium">Tap to upload from gallery</span>
                </div>
            </div>

            <button type="submit" :disabled="!isFormValid" class="w-full bg-black text-white font-bold py-4 px-4 rounded-lg shadow disabled:opacity-50 disabled:cursor-not-allowed transition-colors hover:bg-gray-800 flex items-center justify-center">
                <span x-show="!generating">Generate Link</span>
                <svg x-show="generating" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </form>
    </div>

    <!-- Success Drawer/Modal (Alpine JS x-show) -->
    <div x-show="showSuccess"
         class="absolute inset-0 bg-black bg-opacity-50 z-50 flex items-end justify-center"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform"
             x-show="showSuccess"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Link Ready!</h2>
                <p class="text-gray-500 text-sm mt-1">Share this with your customer to get paid.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg flex items-center justify-between mb-6 border border-gray-100">
                <span class="text-gray-800 font-medium truncate mr-4" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-green-600 font-bold text-sm bg-green-50 px-3 py-1.5 rounded-md hover:bg-green-100 transition">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied">Copied!</span>
                </button>
            </div>

            <a :href="'https://wa.me/?text=Hi! You can pay for ' + itemName + ' using this secure link: ' + generatedUrl" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 px-4 rounded-lg shadow mb-3 flex items-center justify-center hover:bg-[#1ebe57] transition">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                Share directly to WhatsApp
            </a>

            <button @click="showSuccess = false; itemName = ''; price = ''" class="w-full bg-white text-gray-800 border border-gray-300 font-bold py-4 px-4 rounded-lg shadow-sm hover:bg-gray-50 transition">
                Create Another Link
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkForm', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            allowMultiple: 'yes',
            generating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                if (this.isFormValid) {
                    this.generating = true;
                    // Mock API delay
                    setTimeout(() => {
                        this.generating = false;
                        this.generatedUrl = 'shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                        this.showSuccess = true;
                    }, 800);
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
