@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50" x-data="{
    showSuccess: false,
    linkType: 'single',
    itemName: '',
    price: '',
    quantity: 1,
    generatedLink: 'shopsyn.ch/p/xyz123',
    copyToClipboard() {
        navigator.clipboard.writeText(this.generatedLink);
        alert('Link copied to clipboard!');
    }
}">

    <!-- Header -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center z-10 relative">
        <a href="/shopsynch/merchant/dashboard" class="mr-4 text-gray-500 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form Area -->
    <div class="flex-1 p-6 overflow-y-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-6">

            <!-- Link Type Toggle -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button type="button"
                            @click="linkType = 'single'"
                            :class="{'bg-white shadow-sm text-black': linkType === 'single', 'text-gray-500': linkType !== 'single'}"
                            class="flex-1 py-2 text-sm font-medium rounded-md transition-all">
                        Single-Use Invoice
                    </button>
                    <button type="button"
                            @click="linkType = 'reusable'"
                            :class="{'bg-white shadow-sm text-black': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}"
                            class="flex-1 py-2 text-sm font-medium rounded-md transition-all">
                        Reusable Product Link
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-2" x-text="linkType === 'single' ? 'Best for sending a specific bill to one customer.' : 'Best for putting in your social media bio for multiple sales.'"></p>
            </div>

            <!-- Item Details -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" x-model="quantity" min="1" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <!-- Optional Image Upload (Mock UI) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <button type="button" class="w-full border-2 border-dashed border-gray-300 rounded-xl p-6 text-center text-gray-500 hover:bg-gray-50 transition-all flex flex-col items-center justify-center">
                    <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium">Tap to upload from gallery</span>
                </button>
            </div>

            <!-- Generate Button -->
            <button
                @click="showSuccess = true"
                class="w-full bg-black text-white font-semibold text-lg py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all"
                x-bind:disabled="!itemName || !price"
                :class="{'opacity-50 cursor-not-allowed': !itemName || !price}"
            >
                Generate Link
            </button>
        </div>
    </div>

    <!-- Success Modal/Drawer Overlay -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end bg-black bg-opacity-50" style="display: none;" x-transition.opacity>
        <!-- Drawer -->
        <div class="w-full bg-white rounded-t-3xl p-6 pb-10 shadow-2xl transform transition-transform"
             x-show="showSuccess"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="showSuccess = false"
        >
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Link Ready!
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">Your payment link has been generated.</p>
                </div>
                <button @click="showSuccess = false" class="text-gray-400 hover:text-gray-900 bg-gray-100 rounded-full p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex justify-between items-center">
                <span class="text-blue-600 font-medium truncate mr-4" x-text="'https://' + generatedLink"></span>
                <button @click="copyToClipboard()" class="text-gray-600 hover:text-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                </button>
            </div>

            <div class="space-y-3">
                <button @click="copyToClipboard()" class="w-full bg-white border-2 border-black text-black font-semibold text-lg py-3 rounded-xl hover:bg-gray-50 transition-all flex justify-center items-center">
                    Copy Link
                </button>
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Hi! You can securely pay for ' + itemName + ' using this link: https://' + generatedLink)" target="_blank" class="w-full bg-green-500 text-white font-semibold text-lg py-3 rounded-xl shadow-md hover:bg-green-600 transition-all flex justify-center items-center">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                    Share directly to WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
