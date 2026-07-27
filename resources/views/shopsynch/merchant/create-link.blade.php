@extends('shopsynch.layouts.app')

@section('title', 'Create Link - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col h-full bg-gray-50 relative" x-data="createLinkData()">

    <!-- Header -->
    <div class="bg-white border-b border-gray-100 p-4 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/dashboard" class="w-10 h-10 flex items-center justify-center text-gray-500 rounded-full hover:bg-gray-100">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800 ml-2">Create Payment Link</h1>
    </div>

    <!-- Form Area -->
    <div class="flex-grow p-6 overflow-y-auto pb-32">

        <!-- Link Type Toggle -->
        <div class="bg-white p-1 rounded-xl flex border border-gray-200 mb-6 shadow-sm">
            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-blue-600 text-white shadow' : 'text-gray-500'" class="flex-1 py-2.5 rounded-lg text-sm font-medium transition">
                Single-Use Invoice
            </button>
            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-blue-600 text-white shadow' : 'text-gray-500'" class="flex-1 py-2.5 rounded-lg text-sm font-medium transition">
                Reusable Link
            </button>
        </div>

        <div class="space-y-5 bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <!-- Item Name -->
            <div>
                <label for="item_name" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" id="item_name" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
            </div>

            <!-- Price -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-gray-500">
                        ₦
                    </div>
                    <input type="number" id="price" x-model="price" placeholder="0.00" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 pl-8">
                </div>
            </div>

            <!-- Quantity Options -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <span x-show="linkType === 'single'">Quantity</span>
                    <span x-show="linkType === 'reusable'" style="display: none;">Max Available (Optional)</span>
                </label>
                <input type="number" x-model="quantity" :placeholder="linkType === 'single' ? '1' : 'Unlimited'" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
            </div>

            <!-- Add Image -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer hover:bg-gray-50 transition flex flex-col items-center justify-center h-24">
                    <i class="fa-solid fa-camera text-gray-400 text-xl mb-2"></i>
                    <span class="text-xs text-gray-500 font-medium">Tap to upload from gallery</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Footer Action -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-100 p-4 pb-8 z-10">
        <button
            @click="generateLink"
            :disabled="!isValid || isLoading"
            :class="(!isValid || isLoading) ? 'bg-blue-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-md'"
            class="w-full text-white font-bold rounded-xl text-lg px-5 py-4 text-center transition flex items-center justify-center">

            <i x-show="isLoading" class="fa-solid fa-circle-notch fa-spin mr-2" style="display: none;"></i>
            <span x-text="isLoading ? 'Generating...' : 'Generate Link'"></span>
        </button>
    </div>

    <!-- Success Modal Overlay -->
    <div x-show="showSuccess" class="absolute inset-0 bg-gray-900/60 z-50 flex items-end justify-center backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <!-- Modal Content -->
        <div class="bg-white w-full rounded-t-3xl p-6 pb-10 transform transition-all" @click.away="showSuccess = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mx-auto mb-4">
                    <i class="fa-solid fa-check text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-1">Link Generated!</h2>
                <p class="text-sm text-gray-500">Your secure payment link is ready to share.</p>
            </div>

            <!-- Link Display Box -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex justify-between items-center mb-6">
                <span class="text-gray-800 font-medium truncate mr-3" x-text="generatedUrl"></span>
                <button @click="copyLink" class="w-10 h-10 bg-white rounded-lg border border-gray-200 flex items-center justify-center text-blue-600 hover:bg-blue-50 transition flex-shrink-0">
                    <i :class="copied ? 'fa-solid fa-check text-green-500' : 'fa-regular fa-copy'"></i>
                </button>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <button class="w-full bg-[#25D366] text-white font-bold rounded-xl text-lg px-5 py-4 text-center shadow-md flex items-center justify-center">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i>
                    Share directly to WhatsApp
                </button>
                <button @click="showSuccess = false" class="w-full bg-white text-gray-700 border border-gray-200 font-bold rounded-xl text-lg px-5 py-4 text-center">
                    Done
                </button>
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
        quantity: '',

        isLoading: false,
        showSuccess: false,
        generatedUrl: '',
        copied: false,

        get isValid() {
            return this.itemName.length > 2 && this.price > 0;
        },

        generateLink() {
            if (!this.isValid) return;

            this.isLoading = true;

            // Mock generation
            setTimeout(() => {
                this.isLoading = false;

                // Generate a random ID for the mockup URL
                const id = Math.random().toString(36).substring(2, 8);
                // Use a realistic base URL for testing that matches the route structure we'll setup
                const host = window.location.host;
                this.generatedUrl = `http://${host}/shopsynch/p/${id}`;

                this.showSuccess = true;
                this.copied = false;
            }, 1000);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl).then(() => {
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            });
        }
    }
}
</script>
@endsection