@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-white relative" x-data="{
    linkType: 'single', // 'single' or 'reusable'
    itemName: '',
    price: '',
    quantity: 1,
    showSuccess: false,
    generatedLink: '',

    generateLink() {
        if (!this.itemName || !this.price) return;
        // Mock generation
        this.generatedLink = 'https://shopsyn.ch/p/x' + Math.floor(Math.random() * 100000);
        this.showSuccess = true;
    },

    copyLink() {
        navigator.clipboard.writeText(this.generatedLink);
        alert('Link copied to clipboard!');
    },

    shareWhatsApp() {
        const text = encodeURIComponent(`Click to pay for ${this.itemName}:\n${this.generatedLink}`);
        window.open(`https://wa.me/?text=${text}`, '_blank');
    }
}">
    <!-- Header -->
    <div class="px-6 py-4 flex items-center border-b border-gray-100">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Link</h1>
    </div>

    <!-- Form Content -->
    <div class="p-6 flex-1 overflow-y-auto">
        <!-- Type Selector -->
        <div class="bg-gray-100 p-1 rounded-xl flex mb-8">
            <button @click="linkType = 'single'" :class="{'bg-white shadow text-gray-900': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors">
                Single-Use
            </button>
            <button @click="linkType = 'reusable'" :class="{'bg-white shadow text-gray-900': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-medium rounded-lg transition-colors">
                Reusable
            </button>
        </div>

        <div class="space-y-6">
            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg">
            </div>

            <!-- Quantity -->
            <div x-show="linkType === 'reusable'" x-collapse>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock Limits (Optional)</label>
                <input type="number" placeholder="Leave empty for unlimited" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 py-3 px-4 border text-lg">
            </div>

            <!-- Image Upload Mock -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Photo (Optional)</label>
                <button type="button" class="w-full border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-gray-400 transition-colors">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm">Tap to upload from Gallery</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Generate Button -->
    <div class="p-6 border-t border-gray-100 bg-white">
        <button @click="generateLink" :disabled="!itemName || !price" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-green-700 disabled:opacity-50 transition-colors text-lg">
            Generate Link
        </button>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" x-cloak class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="showSuccess = false" x-show="showSuccess" x-transition.opacity></div>

        <!-- Drawer -->
        <div class="bg-white w-full rounded-t-3xl p-6 relative z-10 shadow-2xl"
             x-show="showSuccess"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full">

            <div class="w-12 h-1 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Link Ready!</h2>
                <p class="text-gray-500 mt-2">Send this link to your customer to get paid.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl mb-6 flex items-center justify-between border border-gray-200">
                <span class="text-gray-900 font-medium truncate mr-4" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-green-600 font-bold p-2 hover:bg-green-50 rounded-lg shrink-0">
                    Copy
                </button>
            </div>

            <div class="space-y-3">
                <button @click="shareWhatsApp" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow hover:bg-[#128C7E] flex items-center justify-center space-x-2 text-lg">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    <span>Share on WhatsApp</span>
                </button>
                <button @click="window.location.href = '{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-white text-gray-700 font-bold py-4 rounded-xl border border-gray-200 hover:bg-gray-50 flex items-center justify-center text-lg">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
