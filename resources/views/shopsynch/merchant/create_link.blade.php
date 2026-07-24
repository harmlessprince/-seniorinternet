@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative" x-data="{
    linkType: 'single',
    showSuccess: false,
    generatedLink: 'shopsyn.ch/p/xyz123',
    copied: false,
    generateLink() {
        this.showSuccess = true;
    },
    copyLink() {
        navigator.clipboard.writeText(this.generatedLink);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}">
    <!-- Top Nav -->
    <div class="px-6 py-4 flex items-center border-b border-gray-100 bg-white sticky top-0 z-10">
        <button onclick="window.history.back()" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition-colors">
            <i class="fas fa-arrow-left"></i>
        </button>
        <h1 class="ml-4 text-lg font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form Area -->
    <div class="px-6 py-6 space-y-6 overflow-y-auto flex-grow pb-32">

        <!-- Link Type Toggle -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Link Type</label>
            <div class="grid grid-cols-2 gap-3">
                <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="py-3 px-4 rounded-xl border text-sm font-medium transition-colors flex flex-col items-center justify-center text-center">
                    <i class="fas fa-file-invoice mb-1" :class="linkType === 'single' ? 'text-white' : 'text-gray-400'"></i>
                    Single-Use Invoice
                </button>
                <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-black text-white border-black' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50'" class="py-3 px-4 rounded-xl border text-sm font-medium transition-colors flex flex-col items-center justify-center text-center">
                    <i class="fas fa-link mb-1" :class="linkType === 'reusable' ? 'text-white' : 'text-gray-400'"></i>
                    Reusable Product
                </button>
            </div>
        </div>

        <!-- Product Image (Optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Product Image (Optional)</label>
            <div class="w-full h-32 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-100 cursor-pointer transition-colors">
                <i class="fas fa-image text-2xl mb-2 text-gray-400"></i>
                <span class="text-sm">Tap to upload</span>
            </div>
        </div>

        <!-- Item Details -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Item Name</label>
            <input type="text" placeholder="e.g. AirForce 1 - Size 42" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-bold">₦</span>
                </div>
                <input type="number" placeholder="0.00" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all text-lg font-semibold">
            </div>
        </div>

        <div x-show="linkType === 'reusable'" x-cloak>
            <label class="block text-sm font-medium text-gray-700 mb-2">Stock / Max Uses (Optional)</label>
            <input type="number" placeholder="Leave empty for unlimited" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:outline-none transition-all">
        </div>

    </div>

    <!-- Fixed Bottom Button -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 z-10">
        <button @click="generateLink()" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all flex justify-center items-center">
            Generate Link <i class="fas fa-magic ml-2"></i>
        </button>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" x-cloak class="absolute inset-0 z-50 flex items-end sm:items-center justify-center">
        <!-- Backdrop -->
        <div x-show="showSuccess" x-transition.opacity class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showSuccess = false"></div>

        <!-- Modal Content -->
        <div x-show="showSuccess" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full sm:translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full sm:translate-y-4 opacity-0" class="relative w-full sm:w-11/12 bg-white rounded-t-3xl sm:rounded-3xl p-6 sm:mb-8 shadow-2xl flex flex-col items-center">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mb-6 sm:hidden"></div>

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-4">
                <i class="fas fa-check text-3xl"></i>
            </div>

            <h2 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h2>
            <p class="text-sm text-gray-500 text-center mb-6">Your link is ready to share with your customer.</p>

            <div class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium font-mono text-sm" x-text="generatedLink"></span>
                <button @click="copyLink()" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center transition-colors">
                    <template x-if="!copied">
                        <span><i class="far fa-copy mr-1"></i> Copy</span>
                    </template>
                    <template x-if="copied">
                        <span class="text-green-600"><i class="fas fa-check mr-1"></i> Copied</span>
                    </template>
                </button>
            </div>

            <div class="w-full space-y-3">
                <a :href="'https://wa.me/?text=Pay+for+your+order+here:+https://' + generatedLink" target="_blank" class="w-full bg-[#25D366] text-white font-semibold py-4 rounded-xl shadow-md hover:bg-[#1EBE5D] transition-all flex justify-center items-center">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>
                <button @click="showSuccess = false; window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-white text-gray-600 font-medium py-4 rounded-xl border border-gray-200 hover:bg-gray-50 transition-all">
                    Back to Dashboard
                </button>
            </div>
        </div>
    </div>

</div>
@endsection