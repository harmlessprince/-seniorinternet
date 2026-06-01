@extends('shopsynch.layouts.app')

@section('title', 'Create Link - ShopSynch')

@section('header_actions')
<a href="/shopsynch/dashboard" class="text-gray-500 hover:text-gray-900 transition-colors text-sm font-medium">Cancel</a>
@endsection

@section('content')
<div x-data="{
    linkType: 'single', // 'single' or 'reusable'
    itemName: '',
    price: '',
    showSuccess: false,
    generatedLink: 'shopsyn.ch/p/x' + Math.random().toString(36).substring(2, 7),
    copied: false,

    generateLink() {
        if(this.itemName && this.price) {
            this.showSuccess = true;
        }
    },

    copyToClipboard() {
        navigator.clipboard.writeText(this.generatedLink);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}" class="relative h-full flex flex-col">

    <div class="mb-4">
        <h2 class="text-2xl font-bold text-gray-900">New Payment Link</h2>
        <p class="text-sm text-gray-500">Enter details to generate a link for your customer.</p>
    </div>

    <!-- Form -->
    <div class="space-y-5 bg-white p-5 rounded-2xl shadow-soft border border-gray-100 flex-grow">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 rounded-lg text-sm transition-all">Single-Use Invoice</button>
            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 rounded-lg text-sm transition-all">Reusable Link</button>
        </div>
        <p class="text-[11px] text-gray-500 text-center" x-text="linkType === 'single' ? 'Best for specific DMs (expires after one payment)' : 'Best for social media bios (multiple customers)'"></p>

        <!-- Item Details -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-semibold">₦</span>
                </div>
                <input type="number" x-model="price" placeholder="0.00" class="w-full pl-10 border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border text-lg font-medium">
            </div>
        </div>

        <div x-show="linkType === 'single'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" value="1" min="1" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
        </div>

        <!-- Optional Image Upload -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors cursor-pointer">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="text-shopsynch font-medium hover:text-shopsynch-dark focus-within:outline-none">Upload a file</span>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG up to 5MB</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 mb-4">
        <button @click="generateLink" :disabled="!itemName || !price" :class="(itemName && price) ? 'bg-shopsynch hover:bg-shopsynch-dark text-white shadow-lg shadow-shopsynch/30' : 'bg-gray-200 text-gray-400 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200">
            Generate Link
        </button>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" style="display: none;" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-gray-900/60 backdrop-blur-sm">
        <div @click.away="showSuccess = false" x-show="showSuccess" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4" class="w-full bg-white rounded-t-3xl sm:rounded-2xl p-6 shadow-2xl">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-sm text-gray-500 mt-1">Your payment link is ready to be shared.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyToClipboard" class="shrink-0 bg-white border border-gray-200 p-2 rounded-lg text-shopsynch hover:bg-gray-50 transition-colors focus:outline-none focus:ring-2 focus:ring-shopsynch flex items-center">
                    <svg x-show="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <svg x-show="copied" class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span x-show="copied" class="ml-1 text-xs font-bold text-green-500">Copied!</span>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=Hi! Pay for ' + itemName + ' securely here: https://' + generatedLink" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white py-3.5 rounded-xl font-bold text-lg flex items-center justify-center space-x-2 transition-colors shadow-lg shadow-[#25D366]/30">
                    <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    <span>Share to WhatsApp</span>
                </a>
                <button @click="window.location.href = '/shopsynch/dashboard'" class="w-full py-3 text-gray-500 font-medium hover:text-gray-700 transition-colors">
                    Back to Dashboard
                </button>
            </div>
        </div>
    </div>
</div>
@endsection