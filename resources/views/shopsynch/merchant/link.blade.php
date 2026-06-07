@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div class="flex-1 flex flex-col bg-white" x-data="{
    linkType: 'single',
    itemName: '',
    price: '',
    showModal: false,
    generatedLink: 'shopsyn.ch/p/xyz123',
    copied: false,
    generateLink() {
        if(this.itemName && this.price) {
            this.showModal = true;
        }
    },
    copyToClipboard() {
        navigator.clipboard.writeText(this.generatedLink);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}">
    <!-- Header -->
    <header class="bg-white px-4 py-4 border-b border-gray-100 flex items-center z-10 sticky top-0">
        <a href="/shopsynch/dashboard" class="mr-4 p-2 -ml-2 text-gray-800 hover:bg-gray-50 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </header>

    <main class="flex-1 px-5 py-6 overflow-y-auto">
        <form @submit.prevent="generateLink" class="space-y-6">

            <!-- Link Type -->
            <div class="bg-gray-50 p-1.5 rounded-xl flex">
                <button type="button" @click="linkType = 'single'"
                    :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900 font-bold' : 'text-gray-500 font-medium'"
                    class="flex-1 py-2.5 text-sm rounded-lg transition">Single-Use Invoice</button>
                <button type="button" @click="linkType = 'reusable'"
                    :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-bold' : 'text-gray-500 font-medium'"
                    class="flex-1 py-2.5 text-sm rounded-lg transition">Reusable Product</button>
            </div>
            <p class="text-xs text-gray-500" x-text="linkType === 'single' ? 'Best for specific customer orders.' : 'Best for pasting in your social media bio.'"></p>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Item Name</label>
                <input type="text" x-model="itemName" required placeholder="e.g., AirForce 1 - Size 42"
                    class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border text-lg">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold text-lg">₦</span>
                    </div>
                    <input type="number" x-model="price" required placeholder="0.00"
                        class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 pl-10 pr-4 bg-white border text-lg font-bold">
                </div>
            </div>

            <!-- Quantity -->
            <div x-show="linkType === 'reusable'" x-transition>
                <label class="block text-sm font-bold text-gray-800 mb-2">Max Available Quantity (Optional)</label>
                <input type="number" placeholder="Leave blank for unlimited"
                    class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border">
            </div>

            <!-- Add Image -->
            <div>
                <label class="block text-sm font-bold text-gray-800 mb-2">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-sm text-gray-600">
                            <span class="text-shopsynch-600 font-medium">Upload a file</span> or drag and drop
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95 text-lg mt-8">
                Generate Link
            </button>
        </form>
    </main>

    <!-- Success Modal -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50 sm:items-center" style="display: none;">
        <div x-show="showModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-full"
            class="w-full bg-white rounded-t-3xl sm:rounded-3xl p-6 sm:max-w-sm sm:w-full sm:mx-auto relative shadow-2xl pb-safe">

            <button @click="showModal = false; itemName = ''; price = '';" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>

            <div class="text-center mt-4 mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-1">Link Generated!</h3>
                <p class="text-sm text-gray-500">Your secure payment link is ready to share.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 relative">
                <p class="text-center text-lg font-medium text-gray-800 break-all" x-text="generatedLink"></p>
            </div>

            <div class="space-y-3">
                <button @click="copyToClipboard" class="w-full bg-gray-100 text-gray-900 font-bold py-3.5 px-4 rounded-xl hover:bg-gray-200 transition flex justify-center items-center">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>
                    <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                </button>
                <a :href="'https://wa.me/?text=Here is the link to pay for ' + itemName + ': https://' + generatedLink" target="_blank"
                   class="w-full bg-[#25D366] text-white font-bold py-3.5 px-4 rounded-xl shadow-sm hover:bg-[#20bd5a] transition active:scale-95 flex justify-center items-center text-lg block text-center">
                    Share directly to WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection