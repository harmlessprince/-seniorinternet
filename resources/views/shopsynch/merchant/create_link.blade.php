@extends('shopsynch.layouts.main')

@section('title', 'Create Link')

@section('header')
    <div class="flex items-center space-x-3 w-full">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800 tracking-tight flex-1 text-center pr-10">New Payment Link</h1>
    </div>
@endsection

@section('content')
<div x-data="createLinkFlow()" class="h-full flex flex-col relative">

    <!-- Form Area -->
    <div class="space-y-6 flex-grow">

        <!-- Type Selector -->
        <div class="bg-gray-100 p-1 rounded-xl flex space-x-1">
            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">
                Single-Use (Invoice)
            </button>
            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500 hover:text-gray-700'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-all">
                Reusable (Product)
            </button>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-5">

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">What are you selling?</label>
                <input x-model="itemName" type="text" placeholder="e.g. Nike Air Force 1 - Size 42" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors placeholder-gray-400">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                        <span class="text-gray-500 font-bold">₦</span>
                    </div>
                    <input x-model="price" type="number" placeholder="0.00" class="w-full pl-10 bg-gray-50 border border-gray-200 text-gray-900 text-xl font-bold rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors placeholder-gray-300">
                </div>
            </div>

            <!-- Image Upload (Mock) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Product Image <span class="text-gray-400 font-normal">(Optional)</span></label>

                <div x-show="!imageAdded" @click="imageAdded = true" class="w-full border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-indigo-300 transition-colors cursor-pointer group">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-camera text-xl"></i>
                    </div>
                    <p class="text-sm font-medium text-indigo-600">Tap to upload photo</p>
                    <p class="text-xs text-gray-400 mt-1">From gallery or camera</p>
                </div>

                <div x-show="imageAdded" style="display: none;" class="relative w-24 h-24 rounded-xl border border-gray-200 overflow-hidden group">
                    <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-full object-cover">
                    <button @click="imageAdded = false" class="absolute top-1 right-1 w-6 h-6 bg-black/50 text-white rounded-full flex items-center justify-center backdrop-blur-sm">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Quantity Options (Reusable only) -->
             <div x-show="linkType === 'reusable'" x-transition class="pt-2 border-t border-gray-100">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Stock Available</label>
                <div class="flex items-center space-x-3">
                    <input type="number" placeholder="Unlimited" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
                </div>
             </div>

        </div>
    </div>

    <!-- Generate Button (Sticky at bottom of form area) -->
    <div class="mt-8 mb-4">
        <button @click="generateLink()" :disabled="!isFormValid || generating" :class="{'opacity-50 cursor-not-allowed': !isFormValid, 'opacity-90': generating}" class="w-full text-white bg-indigo-600 hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95 flex items-center justify-center space-x-2">
            <span x-show="!generating">Generate Link</span>
            <span x-show="generating" style="display:none;"><i class="fa-solid fa-circle-notch fa-spin"></i> Generating...</span>
        </button>
    </div>

    <!-- Success Drawer/Modal overlay -->
    <div x-show="showSuccess" style="display: none;" class="absolute inset-0 z-40 bg-gray-900/40 backdrop-blur-sm flex flex-col justify-end">
        <div x-show="showSuccess"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             @click.away="showSuccess = false"
             class="bg-white w-full rounded-t-3xl p-6 shadow-2xl relative">

            <!-- Drag handle -->
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 border-4 border-white shadow-sm">
                    <i class="fa-solid fa-check text-3xl text-green-600"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-900">Link Ready!</h2>
                <p class="text-sm text-gray-500 mt-1">Share this with your customer to get paid.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <div class="truncate pr-4">
                    <p class="text-xs text-gray-500 font-medium mb-1">Your secure link</p>
                    <p class="font-mono text-gray-900 font-semibold truncate" x-text="generatedUrl"></p>
                </div>
                <button @click="copyLink()" class="w-10 h-10 bg-white border border-gray-200 rounded-lg flex items-center justify-center text-gray-600 hover:text-indigo-600 hover:border-indigo-200 transition-colors shrink-0 shadow-sm relative">
                    <i x-show="!copied" class="fa-regular fa-copy"></i>
                    <i x-show="copied" style="display:none;" class="fa-solid fa-check text-green-500"></i>

                    <!-- Tooltip -->
                    <div x-show="copied" style="display:none;" x-transition.opacity class="absolute -top-8 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-[10px] py-1 px-2 rounded whitespace-nowrap">
                        Copied!
                    </div>
                </button>
            </div>

            <div class="space-y-3">
                <a href="#" class="w-full flex items-center justify-center space-x-2 text-white bg-[#25D366] hover:bg-[#20bd5a] focus:ring-4 focus:ring-green-300 font-bold rounded-xl text-lg px-5 py-3.5 text-center transition-all shadow-md">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span>Share to WhatsApp</span>
                </a>
                <button @click="showSuccess = false; itemName=''; price='';" class="w-full text-gray-600 bg-gray-100 hover:bg-gray-200 font-bold rounded-xl text-base px-5 py-3.5 text-center transition-all">
                    Create Another Link
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkFlow', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            imageAdded: false,
            generating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim().length > 0 && this.price > 0;
            },

            generateLink() {
                if (!this.isFormValid) return;

                this.generating = true;

                // Simulate API call
                setTimeout(() => {
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `shopsyn.ch/p/${randomId}`;
                    this.generating = false;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                // In a real app, use navigator.clipboard.writeText(this.generatedUrl)
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }))
    })
</script>
@endsection
