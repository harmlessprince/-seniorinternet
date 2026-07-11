@extends('shopsynch.layouts.app')

@section('title', 'Create Link - ShopSynch')

@section('content')
<div x-data="createLinkForm()" class="flex flex-col h-full bg-white relative">

    <!-- Top Navigation -->
    <div class="px-6 pt-6 pb-4 flex items-center border-b border-gray-100">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-800 text-lg mr-4">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800">Create Payment Link</h1>
    </div>

    <!-- Main Form Area -->
    <div class="flex-grow overflow-y-auto p-6 space-y-6 no-scrollbar pb-32">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button
                @click="linkType = 'single'"
                :class="linkType === 'single' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all duration-200">
                Single Invoice
            </button>
            <button
                @click="linkType = 'reusable'"
                :class="linkType === 'reusable' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all duration-200">
                Reusable Product
            </button>
        </div>
        <p class="text-xs text-gray-500 text-center -mt-4">
            <span x-show="linkType === 'single'">Best for DMs. Link expires after one payment.</span>
            <span x-show="linkType === 'reusable'" style="display:none;">Best for IG Bio. Can be paid multiple times.</span>
        </p>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Item Name</label>
            <input x-model="itemName" type="text" placeholder="e.g. AirForce 1 - Size 42" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Price (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500 font-bold">₦</div>
                <input x-model="price" type="number" placeholder="0.00" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 pl-10 pr-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Quantity (Only for reusable) -->
        <div x-show="linkType === 'reusable'" style="display:none;">
            <label class="block text-sm font-bold text-gray-700 mb-2">Available Quantity <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
            <input x-model="quantity" type="number" placeholder="Leave blank for unlimited" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
        </div>

        <!-- Image Upload Mock -->
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">Product Image <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition cursor-pointer">
                <i class="fas fa-camera text-2xl text-gray-400 mb-2"></i>
                <p class="text-sm text-gray-500">Tap to upload from Gallery</p>
            </div>
        </div>
    </div>

    <!-- Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white p-6 border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button
            @click="generateLink"
            :disabled="!isValid || isGenerating"
            :class="(!isValid || isGenerating) ? 'opacity-50 bg-gray-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 shadow-md'"
            class="w-full text-white font-bold py-4 px-4 rounded-xl transition flex justify-center items-center">
            <span x-show="!isGenerating">Generate Link</span>
            <span x-show="isGenerating" style="display:none;"><i class="fas fa-spinner fa-spin mr-2"></i> Generating...</span>
        </button>
    </div>

    <!-- Success Modal Drawer -->
    <div
        x-show="showSuccess"
        style="display:none;"
        class="absolute inset-0 z-50 flex flex-col justify-end">

        <!-- Backdrop -->
        <div class="absolute inset-0 bg-gray-900 bg-opacity-50 transition-opacity" @click="showSuccess = false"></div>

        <!-- Drawer -->
        <div
            class="bg-white w-full rounded-t-3xl p-6 relative z-10 transform transition-transform duration-300 shadow-2xl pb-10"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-3xl text-green-500"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Link Ready!</h2>
                <p class="text-gray-500 text-sm mt-1">Send this link to your customer to get paid.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 p-4 rounded-xl flex items-center justify-between mb-6">
                <span class="text-blue-600 font-medium truncate mr-4 text-sm" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-800 shrink-0">
                    <i :class="copied ? 'fas fa-check text-green-500' : 'far fa-copy'"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=Pay%20for%20' + encodeURIComponent(itemName) + '%20here:%20' + generatedUrl" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 px-4 rounded-xl flex items-center justify-center transition shadow-md">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>
                <a href="{{ route('shopsynch.dashboard') }}" class="w-full bg-white text-gray-700 border border-gray-300 font-bold py-4 px-4 rounded-xl flex items-center justify-center transition hover:bg-gray-50">
                    Done
                </a>
            </div>
        </div>
    </div>

</div>

<script>
    function createLinkForm() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: '',
            isGenerating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isValid() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                if (this.isValid) {
                    this.isGenerating = true;
                    // Simulate API delay
                    setTimeout(() => {
                        this.isGenerating = false;
                        // Generate random id string
                        const randomId = Math.random().toString(36).substring(2, 8);
                        this.generatedUrl = `shopsyn.ch/p/${randomId}`;
                        this.showSuccess = true;
                    }, 800);
                }
            },

            copyLink() {
                // In a real app we use navigator.clipboard.writeText
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }
    }
</script>
@endsection