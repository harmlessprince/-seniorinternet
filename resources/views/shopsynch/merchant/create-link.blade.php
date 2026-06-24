@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div x-data="createLink()" class="flex flex-col h-full bg-white p-6 relative">

    <!-- Header -->
    <div class="flex items-center mb-8 mt-4">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-500 hover:text-black">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form -->
    <div class="flex flex-col flex-grow space-y-5">

        <!-- Link Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
            <div class="flex p-1 bg-gray-100 rounded-lg">
                <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-semibold': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-md transition-all">Single Invoice</button>
                <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-semibold': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm rounded-md transition-all">Reusable Link</button>
            </div>
            <p class="text-xs text-gray-500 mt-2" x-text="linkType === 'single' ? 'Best for sending a direct bill to one specific customer in DMs.' : 'Best for pasting in your Instagram bio for multiple customers.'"></p>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input x-model="itemName" type="text" placeholder="e.g. AirForce 1 - Size 42"
                class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-bold">₦</span>
                </div>
                <input x-model="price" type="number" placeholder="0.00"
                    class="w-full border border-gray-300 rounded-lg pl-8 p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none text-lg font-medium">
            </div>
        </div>

        <!-- Quantity (Only for Single) -->
        <div x-show="linkType === 'single'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center border border-gray-300 rounded-lg w-32">
                <button @click="if(quantity > 1) quantity--" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-l-lg">-</button>
                <input x-model="quantity" type="number" class="w-full text-center focus:outline-none font-medium" readonly>
                <button @click="quantity++" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-r-lg">+</button>
            </div>
        </div>

        <!-- Add Image -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <button class="w-full border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition-colors">
                <i class="fas fa-camera text-2xl mb-2 text-gray-400"></i>
                <span class="text-sm">Tap to upload from gallery</span>
            </button>
        </div>

    </div>

    <!-- Action Button -->
    <div class="mt-auto pt-6">
        <button @click="generateLink" :disabled="!itemName || !price"
            class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition-all flex justify-center items-center">
            <span x-show="!isLoading">Generate Link</span>
            <i x-show="isLoading" class="fas fa-spinner fa-spin"></i>
        </button>
    </div>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccess" x-transition.opacity class="absolute inset-0 bg-black bg-opacity-50 z-20 flex flex-col justify-end">
        <div @click.outside="showSuccess = false" class="bg-white rounded-t-3xl p-6 pb-12 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500 text-2xl">
                    <i class="fas fa-check"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Link Generated!</h2>
                <p class="text-sm text-gray-500 mt-1">Ready to share with your customer.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <span class="text-blue-600 font-medium truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-black focus:outline-none p-2">
                    <i :class="copied ? 'fas fa-check text-green-500' : 'far fa-copy'"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=Hi, please click this link to complete your payment for ' + itemName + ': ' + generatedLink" target="_blank"
                    class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow flex items-center justify-center">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>
                <button @click="showSuccess = false; window.location.href='{{ route('shopsynch.dashboard') }}'"
                    class="w-full bg-gray-100 text-gray-800 font-bold py-4 rounded-xl">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('createLink', () => ({
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        isLoading: false,
        showSuccess: false,
        generatedLink: '',
        copied: false,

        generateLink() {
            if(!this.itemName || !this.price) return;

            this.isLoading = true;
            // Mock API call
            setTimeout(() => {
                this.isLoading = false;
                const randomId = Math.random().toString(36).substring(2, 8);
                this.generatedLink = `https://shopsyn.ch/p/${randomId}`;
                this.showSuccess = true;
            }, 800);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedLink);
            this.copied = true;
            setTimeout(() => {
                this.copied = false;
            }, 2000);
        }
    }))
})
</script>
<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
