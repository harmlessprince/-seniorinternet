@extends('shopsynch.layout')

@section('title', 'Create Link')

@section('content')
<div class="p-6 h-full flex flex-col" x-data="createLink()">
    <!-- Header -->
    <div class="flex items-center mb-6 mt-2">
        <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 text-gray-500 hover:text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900 ml-2">Create Payment Link</h1>
    </div>

    <!-- Form -->
    <div class="space-y-5 flex-grow">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-sm font-medium">
            <button
                @click="linkType = 'invoice'"
                :class="{'bg-white shadow-sm text-gray-900': linkType === 'invoice', 'text-gray-500': linkType !== 'invoice'}"
                class="flex-1 py-2 text-center rounded-md transition-colors"
                type="button"
            >
                Single-Use Invoice
            </button>
            <button
                @click="linkType = 'product'"
                :class="{'bg-white shadow-sm text-gray-900': linkType === 'product', 'text-gray-500': linkType !== 'product'}"
                class="flex-1 py-2 text-center rounded-md transition-colors"
                type="button"
            >
                Reusable Product Link
            </button>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input
                type="text"
                x-model="itemName"
                placeholder="e.g., AirForce 1 - Size 42"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg"
            >
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <div class="relative rounded-lg shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 text-lg font-bold">₦</span>
                </div>
                <input
                    type="number"
                    x-model="price"
                    class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 pl-10 pr-4 border text-lg"
                    placeholder="0.00"
                >
            </div>
        </div>

        <!-- Quantity (Only for Reusable Product Links) -->
        <div x-show="linkType === 'product'" x-transition>
            <label class="block text-sm font-medium text-gray-700 mb-1">Stock Limit (Optional)</label>
            <input
                type="number"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border text-lg"
                placeholder="Leave blank for unlimited"
            >
        </div>

        <!-- Image Upload (Optional mock) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:bg-gray-50 transition cursor-pointer">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="text-blue-600 font-medium">Upload a file</span>
                        <p class="pl-1">or tap to capture</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button fixed to bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10">
        <button
            @click="generateLink()"
            :disabled="!itemName || !price"
            class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-colors"
            :class="{ 'opacity-50 cursor-not-allowed': !itemName || !price }"
        >
            <span x-show="!isGenerating">Generate Link</span>
            <svg x-show="isGenerating" class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        </button>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900 bg-opacity-50" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <div class="bg-white w-full rounded-t-3xl p-6 pb-10 transform transition-all" @click.away="showSuccess = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900">Link Generated!</h3>
                <p class="text-sm text-gray-500 mt-2">Your payment link is ready to be shared with your customer.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <span class="text-gray-800 font-mono text-sm truncate mr-4" x-text="generatedUrl"></span>
                <button @click="copyLink()" class="text-blue-600 font-medium text-sm flex-shrink-0 focus:outline-none">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600">Copied!</span>
                </button>
            </div>

            <!-- Share Actions -->
            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Hi! Here is the payment link for ' + itemName + ': ' + generatedUrl)" target="_blank" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-green-500 hover:bg-green-600 focus:outline-none transition-colors">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                    Share directly to WhatsApp
                </a>
                <button @click="showSuccess = false; window.location.href = '{{ route('shopsynch.dashboard') }}'" class="w-full flex justify-center py-3 px-4 rounded-lg text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200">
                    Back to Dashboard
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function createLink() {
        return {
            linkType: 'invoice',
            itemName: '',
            price: '',
            isGenerating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if (!this.itemName || !this.price) return;

                this.isGenerating = true;

                // Simulate API call
                setTimeout(() => {
                    this.isGenerating = false;
                    // Generate a random ID for the mock URL
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `https://shopsyn.ch/p/${randomId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                // In a real app, use navigator.clipboard.writeText
                // For this demo, just simulate the action
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }
    }
</script>
@endsection
