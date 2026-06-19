@extends('shopsynch.layouts.app')

@section('title', 'Create Quick Link')

@section('content')
<div x-data="createLink()" class="p-6 h-full relative">

    <!-- Header -->
    <div class="flex items-center space-x-3 mb-6">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="text-xl font-bold text-gray-800">Create Quick Link</h1>
    </div>

    <!-- Form -->
    <form @submit.prevent="generateLink" class="space-y-5 pb-24">

        <!-- Link Type Selector -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm font-bold text-gray-900': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Single-Use Invoice</button>
            <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-bold text-gray-900': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Reusable Product</button>
        </div>
        <p class="text-xs text-gray-500 px-1" x-show="linkType === 'single'">Best for sending to a specific customer in DMs.</p>
        <p class="text-xs text-gray-500 px-1" x-show="linkType === 'reusable'" style="display:none;">Best for your Instagram bio or broadcasting to groups.</p>

        <!-- Image Upload (Mock) -->
        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-gray-50">
            <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-2">
                <i class="fas fa-camera text-xl"></i>
            </div>
            <p class="text-sm font-medium text-gray-700">Add Product Image (Optional)</p>
            <p class="text-xs text-gray-400 mt-1">Tap to upload from gallery</p>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" required placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-lg">
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">₦</span>
                </div>
                <input type="number" x-model="price" required placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm p-3 pl-8 border focus:ring-blue-500 focus:border-blue-500 text-lg">
            </div>
        </div>

        <!-- Quantity (Optional max limit for reusable) -->
        <div x-show="linkType === 'reusable'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Available Quantity (Optional)</label>
            <input type="number" x-model="quantity" placeholder="Leave blank for unlimited" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Fixed Bottom Button -->
        <div class="absolute bottom-6 left-0 right-0 px-6 bg-white pt-2">
            <button type="submit" :disabled="!isReady" :class="{'opacity-50 cursor-not-allowed': !isReady}" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-md hover:bg-blue-700 transition duration-200 text-lg">
                Generate Link
            </button>
        </div>
    </form>

    <!-- Success Modal Drawer -->
    <div x-show="showSuccessModal" class="absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50" style="display: none;">
        <div @click.away="showSuccessModal = false" x-show="showSuccessModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full" x-transition:enter-end="transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-y-0" x-transition:leave-end="transform translate-y-full" class="bg-white w-full rounded-t-3xl p-6 pb-12 shadow-2xl">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Link Generated!</h2>
                <p class="text-sm text-gray-500 mt-1">Your payment link is ready to share.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 flex items-center justify-between">
                <p class="text-gray-800 font-mono text-sm truncate mr-2" x-text="generatedLink"></p>
                <button @click="copyLink" class="text-blue-600 font-bold text-sm px-3 py-1 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600"><i class="fas fa-check"></i></span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-green-500 text-white font-bold rounded-xl py-3 shadow-md hover:bg-green-600 transition flex items-center justify-center space-x-2">
                    <i class="fab fa-whatsapp text-xl"></i>
                    <span>Share directly to WhatsApp</span>
                </button>
                <button @click="showSuccessModal = false; window.location.href='/shopsynch/dashboard'" class="w-full bg-gray-100 text-gray-700 font-bold rounded-xl py-3 hover:bg-gray-200 transition">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLink', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: '',
            showSuccessModal: false,
            generatedLink: '',
            copied: false,

            get isReady() {
                return this.itemName.length > 0 && this.price > 0;
            },

            generateLink() {
                if (this.isReady) {
                    // Mock link generation
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedLink = `shopsyn.ch/p/${randomId}`;
                    this.showSuccessModal = true;
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                });
            }
        }))
    })
</script>
@endpush
