@extends('shopsynch.layout')

@section('content')
<div x-data="createLinkFlow()" class="p-6 h-full flex flex-col min-h-screen relative">
    <div class="flex items-center mb-6">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <div x-show="!showSuccess" class="space-y-5 flex-1">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-sm font-medium">
            <button @click="linkType = 'single'" :class="{'bg-white shadow-sm': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-md transition-colors">
                Single-Use Invoice
            </button>
            <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-md transition-colors">
                Reusable Link
            </button>
        </div>
        <p class="text-xs text-gray-500 px-1" x-text="linkType === 'single' ? 'For a specific customer (e.g. custom order).' : 'For your social bio. Multiple people can pay.'"></p>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-bold">₦</span>
                </div>
                <input type="number" x-model="price" placeholder="0.00" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-lg">
            </div>
        </div>

        <!-- Quantity (Only for Single) -->
        <div x-show="linkType === 'single'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center border border-gray-300 rounded-lg w-32">
                <button @click="if(quantity > 1) quantity--" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-l-lg"><i class="fa-solid fa-minus"></i></button>
                <input type="number" x-model="quantity" class="w-full text-center py-2 outline-none font-medium text-gray-800" readonly>
                <button @click="quantity++" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-r-lg"><i class="fa-solid fa-plus"></i></button>
            </div>
        </div>

        <!-- Add Image -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <button class="w-full border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition-colors">
                <i class="fa-solid fa-image text-2xl mb-2"></i>
                <span class="text-sm">Tap to upload from gallery</span>
            </button>
        </div>

        <!-- Spacer -->
        <div class="py-4"></div>
    </div>

    <!-- Generate Button (Fixed at bottom when not in success mode) -->
    <div x-show="!showSuccess" class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100">
        <button @click="generateLink" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}" class="w-full bg-black text-white font-bold py-4 rounded-lg text-lg hover:bg-gray-800 transition-colors flex items-center justify-center">
            <span x-show="!isGenerating">Generate Link</span>
            <i x-show="isGenerating" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>

    <!-- Success Drawer/Modal -->
    <div x-show="showSuccess" x-cloak class="absolute inset-0 bg-black/50 z-50 flex flex-col justify-end">
        <div class="bg-white rounded-t-3xl p-6 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Link Generated!</h2>
                <p class="text-gray-500 text-sm mt-1">Your payment link is ready to share.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-mono text-sm truncate pr-4" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-blue-600 font-bold text-sm whitespace-nowrap bg-blue-50 px-3 py-1.5 rounded-md hover:bg-blue-100">
                    <i class="fa-regular fa-copy mr-1"></i> <span x-text="copyText"></span>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=Hi! Please pay for your order using this secure link: ' + generatedLink" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-lg text-lg hover:bg-[#128C7E] transition-colors flex items-center justify-center block text-center">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>
                <button @click="showSuccess = false; itemName=''; price=''" class="w-full bg-white border-2 border-gray-200 text-gray-700 font-bold py-3.5 rounded-lg text-lg hover:bg-gray-50 transition-colors">
                    Create Another Link
                </button>
            </div>

            <!-- Safe area spacing for mobile bottom edge -->
            <div class="pb-4"></div>
        </div>
    </div>
</div>

<script>
function createLinkFlow() {
    return {
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        isGenerating: false,
        showSuccess: false,
        generatedLink: '',
        copyText: 'Copy',

        generateLink() {
            this.isGenerating = true;

            // Simulate API call
            setTimeout(() => {
                this.isGenerating = false;
                // Generate a fake link identifier
                const randomId = Math.random().toString(36).substring(2, 8);
                // Create absolute URL using window.location for demonstration
                const baseUrl = window.location.origin;
                this.generatedLink = `${baseUrl}/shopsynch/p/${randomId}`;
                this.showSuccess = true;
            }, 800);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedLink).then(() => {
                this.copyText = 'Copied!';
                setTimeout(() => {
                    this.copyText = 'Copy';
                }, 2000);
            });
        }
    }
}
</script>
@endsection
