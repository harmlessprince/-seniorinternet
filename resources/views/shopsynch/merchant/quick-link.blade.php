@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative" x-data="quickLinkData()">
    <!-- Header -->
    <div class="bg-white p-5 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="mr-4 text-gray-500 hover:text-gray-800">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form -->
    <div class="p-5 flex-grow overflow-y-auto">
        <form @submit.prevent="generateLink" class="space-y-6">

            <!-- Link Type -->
            <div class="bg-gray-50 p-1 rounded-xl flex border border-gray-200">
                <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-lg transition-colors">
                    Single-Use Invoice
                </button>
                <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm rounded-lg transition-colors">
                    Reusable Product
                </button>
            </div>

            <!-- Item Details -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full px-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-lg font-bold">₦</span>
                        </div>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full pl-10 pr-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>
                </div>

                <div x-show="linkType === 'reusable'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity (Optional)</label>
                    <input type="number" x-model="quantity" placeholder="Unlimited" class="w-full px-4 py-3 text-lg border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400">
                </div>

                <!-- Add Image Mock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer" @click="simulateUpload">
                        <template x-if="!imageAdded">
                            <div>
                                <i class="fas fa-camera text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm text-gray-500 font-medium">Tap to upload photo</p>
                            </div>
                        </template>
                        <template x-if="imageAdded">
                            <div class="flex items-center justify-center space-x-2 text-green-600">
                                <i class="fas fa-check-circle text-xl"></i>
                                <span class="font-bold">Image Added!</span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg mt-8" :disabled="isLoading">
                <template x-if="!isLoading">
                    <span>Generate Link</span>
                </template>
                <template x-if="isLoading">
                    <span><i class="fas fa-circle-notch fa-spin mr-2"></i> Generating...</span>
                </template>
            </button>
        </form>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black/40 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-3xl p-6 shadow-2xl transform transition-all" @click.away="showSuccess = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center text-3xl mx-auto mb-4">
                    <i class="fas fa-check"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Link Generated!</h2>
                <p class="text-sm text-gray-500">Your link is ready to be shared with customers.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-6 flex items-center justify-between">
                <span class="text-blue-600 font-medium truncate pr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-800 transition-colors p-2" title="Copy to clipboard">
                    <i class="fas fa-copy" :class="{'text-green-500': copied}"></i>
                </button>
            </div>

            <div class="space-y-3">
                <button @click="shareWhatsApp" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3.5 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg">
                    <i class="fab fa-whatsapp text-2xl mr-2"></i>
                    Share to WhatsApp
                </button>

                <button @click="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-white hover:bg-gray-50 text-gray-700 font-bold py-3.5 rounded-xl border border-gray-200 transition-colors">
                    Back to Dashboard
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function quickLinkData() {
    return {
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: '',
        imageAdded: false,
        isLoading: false,
        showSuccess: false,
        generatedUrl: '',
        copied: false,

        simulateUpload() {
            this.imageAdded = true;
        },

        generateLink() {
            if(!this.itemName || !this.price) return;

            this.isLoading = true;

            // Mock API delay
            setTimeout(() => {
                const mockId = Math.random().toString(36).substring(2, 8);
                // Use a proper local testing URL base for testing customer link rendering
                this.generatedUrl = window.location.origin + "/shopsynch/p/" + mockId;
                this.isLoading = false;
                this.showSuccess = true;
            }, 800);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl).then(() => {
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            });
        },

        shareWhatsApp() {
            const text = encodeURIComponent(`Hi! Please pay for your ${this.itemName} using this secure link: ${this.generatedUrl}`);
            window.open(`https://wa.me/?text=${text}`, '_blank');
        }
    }
}
</script>
@endsection
