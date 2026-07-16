@extends('shopsynch.layouts.app')

@section('header')
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-gray-900 px-2 py-1">
        <i class="fas fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-lg font-bold text-gray-800">Create Link</h1>
    <div class="w-8"></div> <!-- Spacer for centering -->
@endsection

@section('content')
<div class="px-4 py-6 pb-24" x-data="linkForm()">

    <form @submit.prevent="generateLink" class="space-y-6">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button
                type="button"
                @click="linkType = 'single'"
                class="flex-1 py-2 text-sm font-medium rounded-lg transition"
                :class="linkType === 'single' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
            >
                Single Invoice
            </button>
            <button
                type="button"
                @click="linkType = 'reusable'"
                class="flex-1 py-2 text-sm font-medium rounded-lg transition"
                :class="linkType === 'reusable' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
            >
                Reusable Link
            </button>
        </div>
        <p class="text-xs text-gray-500 px-1" x-text="linkType === 'single' ? 'Best for sending a specific bill to one customer in DMs.' : 'Best for pasting in your Instagram bio or broadcasting.'"></p>

        <!-- Product Image (Mock Upload) -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-gray-50 transition" @click="imageAdded = !imageAdded" :class="imageAdded ? 'bg-blue-50 border-blue-300' : 'bg-white'">
                <div x-show="!imageAdded">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mx-auto mb-2">
                        <i class="fas fa-camera text-xl"></i>
                    </div>
                    <p class="text-sm text-blue-600 font-medium">Tap to upload</p>
                </div>
                <div x-show="imageAdded" style="display: none;">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center text-blue-500 mx-auto mb-2">
                        <i class="fas fa-image text-2xl"></i>
                    </div>
                    <p class="text-sm text-green-600 font-medium"><i class="fas fa-check-circle mr-1"></i> Image Selected</p>
                </div>
            </div>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
            <input
                type="text"
                x-model="itemName"
                placeholder="e.g. AirForce 1 - Size 42"
                class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 shadow-sm"
                required
            >
        </div>

        <!-- Price -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 font-semibold">₦</span>
                </div>
                <input
                    type="number"
                    x-model="price"
                    placeholder="0.00"
                    class="w-full bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 pl-8 shadow-sm"
                    required
                >
            </div>
        </div>

        <!-- Quantity (Only for Single Invoice) -->
        <div x-show="linkType === 'single'" x-transition>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center space-x-3">
                <button type="button" @click="if(qty > 1) qty--" class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                    <i class="fas fa-minus"></i>
                </button>
                <input type="number" x-model="qty" class="w-20 text-center bg-white border border-gray-300 text-gray-900 text-base rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2 shadow-sm font-semibold" readonly>
                <button type="button" @click="qty++" class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-600 hover:bg-gray-200">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>

        <!-- Submit -->
        <div class="pt-4">
            <button
                type="submit"
                class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-xl text-lg px-5 py-4 text-center shadow-md transition flex justify-center items-center"
                :class="{ 'opacity-50 cursor-not-allowed': !isFormValid }"
                :disabled="!isFormValid || loading"
            >
                <span x-show="!loading">Generate Link</span>
                <span x-show="loading" style="display: none;">
                    <i class="fas fa-circle-notch fa-spin mr-2"></i> Generating...
                </span>
            </button>
        </div>
    </form>

    <!-- Success Drawer/Modal (Absolute to container) -->
    <div
        x-show="showSuccess"
        class="absolute inset-0 bg-gray-900 bg-opacity-50 z-40 flex items-end justify-center"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;"
    >
        <div
            class="bg-white w-full rounded-t-3xl p-6 pb-safe shadow-2xl relative"
            @click.away="showSuccess = false"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="transform translate-y-full"
            x-transition:enter-end="transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="transform translate-y-0"
            x-transition:leave-end="transform translate-y-full"
        >
            <button @click="showSuccess = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 w-8 h-8 flex items-center justify-center rounded-full bg-gray-100">
                <i class="fas fa-times"></i>
            </button>

            <div class="text-center mb-6 mt-2">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mx-auto mb-3 shadow-sm">
                    <i class="fas fa-check text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Link Ready!</h3>
                <p class="text-sm text-gray-500 mt-1">Send this to your customer to get paid.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex justify-between items-center mb-6">
                <span class="text-gray-800 font-medium truncate mr-3" x-text="generatedLink"></span>
                <button
                    @click="copyLink"
                    class="text-blue-600 font-bold text-sm bg-blue-50 px-3 py-2 rounded-lg hover:bg-blue-100 transition whitespace-nowrap"
                >
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600"><i class="fas fa-check"></i></span>
                </button>
            </div>

            <!-- Share Buttons -->
            <div class="space-y-3">
                <a
                    :href="'https://wa.me/?text=Here is the payment link for your order: ' + generatedLink"
                    target="_blank"
                    class="w-full bg-[#25D366] text-white font-medium rounded-xl text-lg px-5 py-3.5 text-center flex justify-center items-center shadow-sm"
                >
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>

                <a
                    href="{{ route('shopsynch.merchant.dashboard') }}"
                    class="w-full bg-white text-gray-700 border border-gray-300 font-medium rounded-xl text-base px-5 py-3.5 text-center block"
                >
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('linkForm', () => ({
            linkType: 'single', // 'single' or 'reusable'
            itemName: '',
            price: '',
            qty: 1,
            imageAdded: false,
            loading: false,
            showSuccess: false,
            generatedLink: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                if (!this.isFormValid) return;

                this.loading = true;

                // Simulate API call
                setTimeout(() => {
                    this.loading = false;
                    // Generate a fake mock link ID
                    const mockId = Math.random().toString(36).substring(2, 8);
                    this.generatedLink = `shopsyn.ch/p/${mockId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            }
        }))
    })
</script>
@endsection
