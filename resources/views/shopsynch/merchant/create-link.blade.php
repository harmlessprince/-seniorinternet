@extends('shopsynch.layouts.app')

@section('title', 'Create Quick Link - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-white" x-data="createLinkForm()">
    <!-- Header -->
    <div class="p-4 border-b border-gray-100 flex items-center">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600 mr-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Create Quick Link</h1>
    </div>

    <!-- Form -->
    <div class="flex-1 overflow-y-auto p-6" x-show="!showSuccess" x-transition>

        <!-- Link Type Toggle -->
        <div class="flex bg-gray-100 p-1 rounded-xl mb-6">
            <button @click="linkType = 'single'" class="flex-1 py-2 text-sm font-medium rounded-lg transition" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'">Single-Use Invoice</button>
            <button @click="linkType = 'multi'" class="flex-1 py-2 text-sm font-medium rounded-lg transition" :class="linkType === 'multi' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'">Reusable Link</button>
        </div>

        <!-- Product Image (Optional) -->
        <div class="mb-6 flex justify-center">
            <div class="w-24 h-24 bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-gray-400 cursor-pointer hover:bg-gray-100 transition">
                <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="text-[10px] font-medium">Add Photo</span>
            </div>
        </div>

        <!-- Details -->
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg font-medium text-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold sm:text-sm">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 pl-8 border text-xl font-bold text-gray-900">
                </div>
            </div>

            <div x-show="linkType === 'single'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-32">
                    <button @click="if(quantity > 1) quantity--" class="px-3 py-2 bg-gray-50 text-gray-600 hover:bg-gray-100 border-r border-gray-300 font-bold">-</button>
                    <input type="number" x-model="quantity" class="w-full text-center border-none p-2 font-bold text-gray-900 focus:ring-0" readonly>
                    <button @click="quantity++" class="px-3 py-2 bg-gray-50 text-gray-600 hover:bg-gray-100 border-l border-gray-300 font-bold">+</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate Button -->
    <div class="p-6 bg-white border-t border-gray-100 z-10" x-show="!showSuccess">
        <button @click="generateLink" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-md transition disabled:opacity-50" :disabled="!itemName || !price">
            Generate Link
        </button>
    </div>

    <!-- Success Modal/Drawer overlay -->
    <div x-show="showSuccess" class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm z-50 flex items-end" x-transition.opacity style="display: none;">
        <div class="bg-white w-full rounded-t-3xl p-6 transform transition-transform" x-show="showSuccess" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Link Ready!</h2>
                <p class="text-gray-500 text-sm mt-1">Share this with your customer to get paid instantly.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 flex items-center justify-between">
                <span class="text-gray-800 font-medium truncate mr-3" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-green-600 font-bold text-sm px-3 py-1.5 bg-green-50 rounded-lg hover:bg-green-100 transition whitespace-nowrap" x-text="copied ? 'Copied!' : 'Copy'">
                    Copy
                </button>
            </div>

            <div class="space-y-3">
                <a href="#" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl shadow-md flex items-center justify-center transition">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.347-.272.271-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    Share to WhatsApp
                </a>
                <button @click="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-white text-gray-600 font-medium py-3 rounded-xl hover:bg-gray-50 transition border border-gray-200">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('createLinkForm', () => ({
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        showSuccess: false,
        generatedUrl: '',
        copied: false,

        generateLink() {
            if (this.itemName && this.price) {
                // Mock link generation
                this.generatedUrl = 'shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                this.showSuccess = true;
            }
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl).then(() => {
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            });
        }
    }));
});
</script>
@endsection
