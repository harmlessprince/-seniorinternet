@extends('shopsynch.layout')

@section('content')
<!-- Navigation -->
<div class="bg-white px-4 py-3 border-b border-gray-200 flex items-center">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="font-bold text-lg text-gray-800">Create Payment Link</h1>
</div>

<div x-data="createLinkFlow()" class="flex-grow p-4">

    <!-- Form View -->
    <div x-show="!linkGenerated" x-transition>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">

            <!-- Link Type -->
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex rounded-lg shadow-sm">
                    <button @click="linkType = 'single'" :class="{'bg-indigo-50 border-indigo-500 text-indigo-700': linkType === 'single', 'bg-white border-gray-300 text-gray-700': linkType !== 'single'}" class="flex-1 py-2 px-4 border rounded-l-lg text-sm font-medium focus:outline-none transition">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-indigo-50 border-indigo-500 text-indigo-700': linkType === 'reusable', 'bg-white border-gray-300 text-gray-700': linkType !== 'reusable'}" class="flex-1 py-2 px-4 border-t border-b border-r rounded-r-lg text-sm font-medium focus:outline-none transition">Reusable Link</button>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border text-lg font-bold">
            </div>

            <div class="mb-5" x-show="linkType === 'single'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input type="number" x-model="quantity" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-3 bg-gray-50 border">
            </div>

            <div class="mb-5 border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:bg-gray-50 transition">
                <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <p class="text-sm text-gray-600">Add Product Image (Optional)</p>
            </div>

            <button
                @click="generateLink"
                :disabled="!itemName || !price"
                class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
            >
                Generate Link
            </button>
        </div>
    </div>

    <!-- Success / Generated View -->
    <div x-show="linkGenerated" x-cloak x-transition class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 text-center mt-8">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
            <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Link Ready!</h3>
        <p class="text-sm text-gray-500 mb-6">Your payment link has been created successfully.</p>

        <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6 break-all">
            <span class="text-indigo-700 font-medium font-mono text-sm" x-text="generatedUrl"></span>
        </div>

        <div class="space-y-3">
            <button @click="copyLink" class="w-full bg-gray-800 text-white font-bold py-3 rounded-xl shadow-md hover:bg-gray-900 transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                <span x-text="copyText"></span>
            </button>
            <button class="w-full bg-green-500 text-white font-bold py-3 rounded-xl shadow-md hover:bg-green-600 transition flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                Share on WhatsApp
            </button>
            <a href="{{ route('shopsynch.dashboard') }}" class="block w-full bg-white text-gray-700 border border-gray-300 font-bold py-3 rounded-xl shadow-sm hover:bg-gray-50 transition mt-4">
                Done
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('createLinkFlow', () => ({
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        linkGenerated: false,
        generatedUrl: '',
        copyText: 'Copy Link',

        generateLink() {
            // Mock API Call
            setTimeout(() => {
                const randomId = Math.random().toString(36).substring(2, 8);
                // For preview/verification purposes, generating a link based on the current domain
                this.generatedUrl = `${window.location.origin}/shopsynch/p/${randomId}`;
                this.linkGenerated = true;
            }, 500);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl).then(() => {
                this.copyText = 'Copied!';
                setTimeout(() => {
                    this.copyText = 'Copy Link';
                }, 2000);
            });
        }
    }))
})
</script>
@endsection
