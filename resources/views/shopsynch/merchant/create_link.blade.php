@extends('shopsynch.layout')

@section('title', 'Create Link')

@section('content')
<!-- Header -->
<div class="bg-white p-4 shadow-sm flex items-center z-10 sticky top-0">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 mr-4 text-xl"><i class="fas fa-arrow-left"></i></a>
    <h1 class="font-bold text-xl text-gray-900">New Payment Link</h1>
</div>

<div class="p-4 flex-grow overflow-y-auto pb-8" x-data="createLinkData()">
    <form @submit.prevent="generateLink" class="space-y-6">

        <!-- Link Type -->
        <div class="bg-white p-1 rounded-lg border border-gray-200 flex">
            <button type="button" @click="linkType = 'single'" :class="{'bg-gray-100 shadow-sm text-gray-900 font-medium': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-md text-sm transition-colors">
                Single Invoice
            </button>
            <button type="button" @click="linkType = 'reusable'" :class="{'bg-gray-100 shadow-sm text-gray-900 font-medium': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-md text-sm transition-colors">
                Reusable Link
            </button>
        </div>
        <p class="text-xs text-gray-500 px-1" x-text="linkType === 'single' ? 'For a specific customer. One-time payment.' : 'Put in your bio. Multiple customers can pay.'"></p>

        <!-- Item Details -->
        <div class="space-y-4 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" required placeholder="e.g. AirForce 1 - Size 42" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm font-medium">₦</span>
                    </div>
                    <input type="number" x-model="price" required placeholder="0.00" class="block w-full pl-8 p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
                </div>
            </div>

            <div x-show="linkType === 'single'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <input type="number" x-model="quantity" min="1" class="block w-full p-3 border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-gray-50">
            </div>
        </div>

        <!-- Optional Image -->
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <label class="block text-sm font-medium text-gray-700 mb-2">Add Image (Optional)</label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg bg-gray-50 active:bg-gray-100 transition-colors" @click="$refs.fileInput.click()">
                <div class="space-y-1 text-center">
                    <i class="fas fa-image text-3xl text-gray-400"></i>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="relative cursor-pointer rounded-md font-medium text-primary hover:text-primary_dark focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-primary">
                            Upload a photo
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG up to 2MB</p>
                </div>
                <input x-ref="fileInput" type="file" class="sr-only" accept="image/*">
            </div>
        </div>

        <!-- Action Button -->
        <button type="submit" :disabled="!itemName || !price" :class="(!itemName || !price) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-primary_dark'" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-lg font-bold text-white bg-primary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
            <span x-show="!generating">Generate Link</span>
            <span x-show="generating"><i class="fas fa-circle-notch fa-spin"></i></span>
        </button>
    </form>

    <!-- Success Drawer (Bottom Sheet) -->
    <div x-show="showSuccess" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center p-0 max-w-md mx-auto" style="display: none;">
        <!-- Backdrop -->
        <div x-show="showSuccess" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity max-w-md mx-auto" @click="showSuccess = false"></div>

        <!-- Drawer Content -->
        <div x-show="showSuccess"
             x-transition:enter="transform transition ease-in-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transform transition ease-in-out duration-300"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="relative bg-white rounded-t-3xl w-full p-6 shadow-2xl z-50 flex flex-col items-center">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mb-6"></div>

            <div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center mb-4">
                <i class="fas fa-check text-3xl text-primary"></i>
            </div>

            <h3 class="text-xl font-bold text-gray-900 mb-1">Link Generated!</h3>
            <p class="text-sm text-gray-500 mb-6 text-center">Share this link with your customer. They don't need an app to pay.</p>

            <!-- Link Display -->
            <div class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-primary p-2 rounded-md hover:bg-green-50 transition-colors focus:outline-none focus:ring-2 focus:ring-primary">
                    <i class="fas" :class="copied ? 'fa-check-double text-green-600' : 'fa-copy'"></i>
                </button>
            </div>

            <div class="w-full space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Please pay for ' + itemName + ' here: ' + generatedUrl)" target="_blank" class="w-full flex items-center justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-medium text-white bg-[#25D366] hover:bg-[#20bd5a] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share on WhatsApp
                </a>
                <button @click="resetForm" class="w-full flex items-center justify-center py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-base font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    Create Another
                </button>
                <a href="{{ route('shopsynch.dashboard') }}" class="block text-center text-sm text-gray-500 mt-4 underline">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script>
    function createLinkData() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            generating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if (!this.itemName || !this.price) return;

                this.generating = true;

                // Simulate API call
                setTimeout(() => {
                    this.generating = false;
                    // Generate a fake hash
                    const hash = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = 'shopsyn.ch/p/' + hash;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            },

            resetForm() {
                this.showSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
                this.linkType = 'single';
            }
        }
    }
</script>
@endsection
