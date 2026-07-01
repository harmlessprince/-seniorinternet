@extends('shopsynch.layouts.app')

@section('title', 'Create Quick Link')

@section('header_actions')
<a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
    <i class="fas fa-times text-xl"></i>
</a>
@endsection

@section('content')
<div x-data="createLinkFlow()" class="space-y-6">

    <div x-show="!showSuccess" class="space-y-5">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Create Payment Link</h1>

        <!-- Link Type Selector -->
        <div class="bg-white p-1 rounded-xl shadow-sm border border-gray-100 flex text-sm font-medium mb-6">
            <button @click="linkType = 'single'" :class="{'bg-blue-100 text-blue-700': linkType === 'single', 'text-gray-500 hover:text-gray-700': linkType !== 'single'}" class="flex-1 py-2 rounded-lg transition-colors">
                Single-Use Invoice
            </button>
            <button @click="linkType = 'reusable'" :class="{'bg-blue-100 text-blue-700': linkType === 'reusable', 'text-gray-500 hover:text-gray-700': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg transition-colors">
                Reusable Product
            </button>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 pl-8 p-3 border">
                </div>
            </div>

            <div x-show="linkType === 'reusable'" x-cloak>
                <label class="block text-sm font-medium text-gray-700 mb-1">Max Quantity Available (Optional)</label>
                <input type="number" placeholder="Leave empty for unlimited" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:bg-gray-50 transition">
                    <div class="space-y-1 text-center">
                        <i class="fas fa-image text-3xl text-gray-400 mb-2"></i>
                        <div class="text-sm text-gray-600">
                            <span class="font-medium text-blue-600 hover:text-blue-500">Tap to upload</span> or take a photo
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button @click="generateLink()" :disabled="!itemName || !price || generating" :class="{'opacity-50 cursor-not-allowed': !itemName || !price || generating}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition duration-200 hover:bg-blue-700 flex justify-center items-center mt-6">
            <span x-show="!generating">Generate Link</span>
            <span x-show="generating" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i> Generating...</span>
        </button>
    </div>

    <!-- Success Modal/View -->
    <div x-show="showSuccess" x-cloak class="flex flex-col items-center justify-center text-center space-y-6 pt-10">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-2">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-800">Link Generated!</h2>
        <p class="text-gray-500">Share this link with your customer to collect payment and delivery details.</p>

        <div class="w-full bg-white p-4 rounded-xl border border-dashed border-gray-300 flex items-center justify-between">
            <span class="text-blue-600 font-medium truncate mr-2" x-text="generatedUrl"></span>
            <button @click="copyLink()" class="text-gray-500 hover:text-blue-600 focus:outline-none p-2 rounded-lg bg-gray-50">
                <i class="fas" :class="copied ? 'fa-check text-green-500' : 'fa-copy'"></i>
            </button>
        </div>

        <div class="w-full space-y-3 pt-4">
            <a :href="'https://wa.me/?text=Hi! You can pay for ' + encodeURIComponent(itemName) + ' here: ' + encodeURIComponent(generatedUrl)" target="_blank" class="w-full bg-green-500 text-white font-bold py-3 px-4 rounded-xl shadow-sm transition duration-200 hover:bg-green-600 flex justify-center items-center">
                <i class="fab fa-whatsapp mr-2 text-xl"></i> Share directly to WhatsApp
            </a>

            <button @click="resetForm()" class="w-full bg-white border border-gray-300 text-gray-700 font-medium py-3 px-4 rounded-xl shadow-sm transition duration-200 hover:bg-gray-50">
                Create Another Link
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkFlow', () => ({
            linkType: 'single', // 'single' or 'reusable'
            itemName: '',
            price: '',
            generating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if (this.itemName && this.price) {
                    this.generating = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.generating = false;
                        const randomId = Math.random().toString(36).substring(2, 8);
                        this.generatedUrl = `${window.location.origin}/shopsynch/p/${randomId}`;
                        this.showSuccess = true;
                    }, 800);
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                });
            },

            resetForm() {
                this.itemName = '';
                this.price = '';
                this.showSuccess = false;
                this.generatedUrl = '';
            }
        }))
    })
</script>
@endsection