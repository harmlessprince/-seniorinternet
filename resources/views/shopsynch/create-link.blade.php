@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div x-data="createLinkForm()" class="flex-1 flex flex-col bg-gray-50 h-full relative">

    <!-- Header -->
    <div class="bg-white px-6 py-4 flex items-center gap-4 shadow-sm z-10 relative border-b border-gray-100">
        <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="p-2 -ml-2 rounded-full hover:bg-gray-100">
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </button>
        <h1 class="text-xl font-bold text-gray-900">New Payment Link</h1>
    </div>

    <!-- Form Area -->
    <div class="flex-1 overflow-y-auto px-6 py-6 pb-24">

        <!-- Link Type Toggle -->
        <div class="bg-gray-200 p-1 rounded-xl flex mb-8">
            <button
                @click="linkType = 'single'"
                :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900 font-bold' : 'text-gray-500 font-medium hover:text-gray-700'"
                class="flex-1 py-2 text-sm rounded-lg transition-all">
                Single-Use Invoice
            </button>
            <button
                @click="linkType = 'reusable'"
                :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-bold' : 'text-gray-500 font-medium hover:text-gray-700'"
                class="flex-1 py-2 text-sm rounded-lg transition-all">
                Reusable Product
            </button>
        </div>

        <!-- Inputs -->
        <div class="space-y-6">
            <!-- Item Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Item Name</label>
                <input
                    type="text"
                    x-model="itemName"
                    placeholder="e.g. AirForce 1 - Size 42"
                    class="block w-full border border-gray-300 rounded-xl px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent text-lg">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 text-lg font-bold">₦</span>
                    </div>
                    <input
                        type="number"
                        x-model="price"
                        placeholder="0.00"
                        class="block w-full border border-gray-300 rounded-xl pl-10 pr-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent text-lg">
                </div>
            </div>

            <!-- Optional Image Upload (Mock) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer">
                    <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span class="text-sm text-gray-500 font-medium">Tap to upload from gallery</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bottom Bar -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10">
        <button
            @click="generateLink"
            :disabled="!itemName || !price"
            :class="(!itemName || !price) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-gray-900 text-white shadow-lg hover:bg-gray-800 hover:-translate-y-1 transform transition-all duration-200'"
            class="w-full py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2">
            Generate Link
        </button>
    </div>

    <!-- Success Drawer (Absolute positioned within the relative container) -->
    <div
        x-show="showSuccess"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform translate-y-full opacity-0"
        x-transition:enter-end="transform translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="transform translate-y-0 opacity-100"
        x-transition:leave-end="transform translate-y-full opacity-0"
        class="absolute inset-x-0 bottom-0 z-50 bg-white rounded-t-3xl shadow-[0_-10px_40px_rgba(0,0,0,0.1)] px-6 py-8 border-t border-gray-100"
        style="display: none;">

        <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h2>
            <p class="text-gray-500 text-sm">Your payment link is ready to be shared.</p>
        </div>

        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 flex items-center justify-between">
            <p class="text-gray-800 font-mono text-sm truncate mr-4" x-text="generatedUrl"></p>
            <button @click="copyLink" class="text-gray-900 font-bold text-sm bg-white border border-gray-300 px-3 py-1.5 rounded-lg shadow-sm hover:bg-gray-50">
                <span x-show="!copied">Copy</span>
                <span x-show="copied" class="text-green-600">Copied!</span>
            </button>
        </div>

        <div class="space-y-3">
            <button class="w-full bg-[#25D366] text-white py-3.5 rounded-xl font-bold text-lg flex items-center justify-center gap-2 shadow-sm hover:bg-[#128C7E]">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                Share to WhatsApp
            </button>
            <button @click="resetForm" class="w-full bg-white text-gray-900 border border-gray-300 py-3.5 rounded-xl font-bold text-lg hover:bg-gray-50">
                Create Another Link
            </button>
        </div>
    </div>

    <!-- Backdrop for drawer -->
    <div x-show="showSuccess" class="absolute inset-0 bg-gray-900/50 z-40" style="display: none;"></div>
</div>

<script>
    function createLinkForm() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if(this.itemName && this.price) {
                    // Mock link generation
                    const randomId = Math.random().toString(36).substring(2, 8);
                    // Use actual url formatting for the demo if possible, or relative
                    const baseUrl = window.location.origin + '/shopsynch/p/';
                    this.generatedUrl = baseUrl + randomId;
                    this.showSuccess = true;
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            },

            resetForm() {
                this.itemName = '';
                this.price = '';
                this.showSuccess = false;
                this.copied = false;
            }
        }
    }
</script>
@endsection
