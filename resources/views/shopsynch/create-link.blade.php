@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="createLinkData()">
    <!-- Header -->
    <div class="px-5 py-4 bg-white border-b border-gray-100 flex items-center sticky top-0 z-10">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </button>
        <h1 class="text-lg font-bold text-gray-800">Create Quick Link</h1>
    </div>

    <div class="p-5 flex-1 overflow-y-auto">
        <!-- Type Selector -->
        <div class="bg-gray-100 p-1 rounded-lg flex mb-6">
            <button
                @click="linkType = 'invoice'"
                :class="linkType === 'invoice' ? 'bg-white shadow-sm text-blue-600 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2 rounded-md text-sm transition-all duration-200">
                Single-Use Invoice
            </button>
            <button
                @click="linkType = 'product'"
                :class="linkType === 'product' ? 'bg-white shadow-sm text-blue-600 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                class="flex-1 py-2 rounded-md text-sm transition-all duration-200">
                Reusable Link
            </button>
        </div>

        <p class="text-xs text-gray-500 mb-6 text-center" x-text="linkType === 'invoice' ? 'Best for a specific customer in DMs (Expires after 1 payment).' : 'Best for social media bios (Can be paid multiple times).'"></p>

        <!-- Form -->
        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-800 text-base">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-medium">₦</span>
                    </div>
                    <input type="text" x-model="price" @input="formatPrice" placeholder="0.00" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-800 text-base font-medium" inputmode="numeric">
                </div>
            </div>

            <div class="flex items-center justify-between bg-white p-4 rounded-lg border border-gray-200">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Quantity</label>
                    <p class="text-xs text-gray-500" x-show="linkType === 'invoice'">How many items?</p>
                    <p class="text-xs text-gray-500" x-show="linkType === 'product'">Stock available</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button @click="quantity > 1 ? quantity-- : null" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                        <i class="fa-solid fa-minus text-sm"></i>
                    </button>
                    <span class="font-semibold w-6 text-center" x-text="quantity"></span>
                    <button @click="quantity++" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                        <i class="fa-solid fa-plus text-sm"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer">
                    <i class="fa-solid fa-cloud-arrow-up text-2xl text-gray-400 mb-2"></i>
                    <p class="text-sm text-gray-500">Tap to upload from gallery</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Action -->
    <div class="p-5 bg-white border-t border-gray-100 sticky bottom-0">
        <button
            @click="generateLink"
            :disabled="!isValid || isGenerating"
            :class="isValid ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
            class="w-full py-3.5 rounded-lg font-semibold text-base transition-colors duration-200 flex justify-center items-center">
            <span x-show="!isGenerating">Generate Link</span>
            <span x-show="isGenerating"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Creating...</span>
        </button>
    </div>

    <!-- Success Modal/Drawer Overlay -->
    <div x-show="showSuccess" style="display: none;" class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900/50 backdrop-blur-sm" x-transition.opacity>
        <!-- Drawer -->
        <div @click.away="closeSuccess" x-show="showSuccess" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="bg-white w-full rounded-t-2xl shadow-xl p-6 pb-8 flex flex-col items-center">

            <div class="w-12 h-1 bg-gray-300 rounded-full mb-6"></div>

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 text-3xl mb-4">
                <i class="fa-solid fa-check"></i>
            </div>

            <h2 class="text-xl font-bold text-gray-800 mb-1">Link Created!</h2>
            <p class="text-sm text-gray-500 text-center mb-6">Your payment link is ready to be shared with your customer.</p>

            <!-- Link Display Box -->
            <div class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
                <span class="text-blue-600 font-medium truncate mr-3 flex-1" x-text="generatedUrl"></span>
                <button @click="copyLink" class="bg-white border border-gray-300 rounded-md px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 flex items-center transition">
                    <i x-show="!copied" class="fa-regular fa-copy mr-1.5"></i>
                    <i x-show="copied" class="fa-solid fa-check text-green-500 mr-1.5"></i>
                    <span x-text="copied ? 'Copied' : 'Copy'"></span>
                </button>
            </div>

            <div class="w-full space-y-3">
                <button @click="shareToWhatsApp" class="w-full bg-[#25D366] hover:bg-[#1DA851] text-white py-3.5 rounded-lg font-semibold text-base transition-colors flex justify-center items-center shadow-md">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </button>
                <button @click="closeSuccess" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 py-3.5 rounded-lg font-semibold text-base transition-colors flex justify-center items-center">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkData', () => ({
            linkType: 'invoice',
            itemName: '',
            price: '',
            quantity: 1,
            isGenerating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isValid() {
                return this.itemName.trim().length > 0 && this.price.length > 0;
            },

            formatPrice() {
                // Remove non-digits
                let val = this.price.replace(/\D/g, '');
                if (val !== '') {
                    // Format with commas
                    this.price = parseInt(val).toLocaleString('en-US');
                } else {
                    this.price = '';
                }
            },

            generateLink() {
                if (!this.isValid) return;

                this.isGenerating = true;

                // Simulate API call
                setTimeout(() => {
                    this.isGenerating = false;
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `shopsyn.ch/p/${randomId}`;
                    this.showSuccess = true;
                    this.copied = false;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            },

            shareToWhatsApp() {
                const text = encodeURIComponent(`Hi, please pay for ${this.itemName} using this secure link: https://${this.generatedUrl}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
            },

            closeSuccess() {
                this.showSuccess = false;
                // Optionally reset form or redirect
                setTimeout(() => window.location.href = '/shopsynch/dashboard', 300);
            }
        }));
    });
</script>
@endsection
