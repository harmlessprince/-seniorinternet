@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center space-x-3">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Create Link</h1>
    </div>
@endsection

@section('content')
<div x-data="{
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        showSuccessModal: false,
        generatedLink: '',
        loading: false,
        copied: false,

        formatPrice() {
            // Very basic formatter for demo
            let val = this.price.replace(/\D/g, '');
            if(val) {
                this.price = parseInt(val).toLocaleString('en-NG');
            }
        },

        generateLink() {
            this.loading = true;
            setTimeout(() => {
                this.generatedLink = 'shopsyn.ch/p/xyz' + Math.floor(Math.random() * 1000);
                this.loading = false;
                this.showSuccessModal = true;
            }, 800);
        },

        copyLink() {
            navigator.clipboard.writeText('https://' + this.generatedLink);
            this.copied = true;
            setTimeout(() => { this.copied = false; }, 2000);
        }
    }" class="space-y-6">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <form @submit.prevent="generateLink" class="space-y-5">

            <!-- Link Type Selector -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">What kind of link is this?</label>
                <div class="flex p-1 bg-gray-100 rounded-lg">
                    <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm font-semibold text-gray-900': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-md text-sm transition flex flex-col items-center justify-center">
                        <i class="fa-solid fa-file-invoice mb-1"></i> Single Invoice
                    </button>
                    <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-semibold text-gray-900': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-md text-sm transition flex flex-col items-center justify-center">
                        <i class="fa-solid fa-link mb-1"></i> Reusable Link
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2" x-text="linkType === 'single' ? 'Best for a specific customer in your DMs.' : 'Best for putting in your social media bio.'"></p>
            </div>

            <!-- Item Details -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50" required>
            </div>

            <!-- Price & Qty -->
            <div class="flex space-x-4">
                <div class="flex-grow">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 font-bold">₦</span>
                        <input type="text" x-model="price" @input="formatPrice" placeholder="0" class="w-full pl-8 border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50 font-bold" required>
                    </div>
                </div>
                <div class="w-24">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                    <input type="number" x-model="quantity" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 p-3 text-lg border bg-gray-50 text-center">
                </div>
            </div>

            <!-- Optional Image Upload (Visual only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Add Image <span class="text-gray-400 font-normal">(Optional)</span></label>
                <button type="button" class="w-full border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                    <i class="fa-regular fa-image text-2xl mb-2 text-gray-400"></i>
                    <span class="text-sm font-medium">Tap to upload photo</span>
                </button>
            </div>

            <button type="submit" :disabled="!itemName || !price || loading" :class="{'opacity-50 cursor-not-allowed': !itemName || !price || loading}" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 mt-4 text-lg flex items-center justify-center">
                <span x-show="!loading">Generate Link</span>
                <span x-show="loading"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Generating...</span>
            </button>
        </form>
    </div>

    <!-- Success Drawer (Simulated via Alpine) -->
    <div x-show="showSuccessModal" style="display: none;" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center p-4">
        <!-- Backdrop -->
        <div x-show="showSuccessModal" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>

        <!-- Drawer Panel -->
        <div x-show="showSuccessModal"
             x-transition:enter="transform transition ease-in-out duration-300 sm:duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transform transition ease-in-out duration-300 sm:duration-300"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-md mx-auto p-6 shadow-xl relative z-10">

            <button @click="showSuccessModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>

            <div class="text-center mt-2">
                <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-check text-2xl text-primary"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Link Generated!</h3>
                <p class="text-sm text-gray-500 mb-6">Send this link to your customer to get paid.</p>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                    <span class="font-mono text-sm text-gray-800 truncate mr-3" x-text="generatedLink"></span>
                    <button @click="copyLink" class="text-primary font-bold text-sm bg-emerald-50 px-3 py-1.5 rounded-md hover:bg-emerald-100 transition min-w-[70px]">
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied"><i class="fa-solid fa-check"></i></span>
                    </button>
                </div>

                <div class="space-y-3">
                    <a :href="'https://wa.me/?text=Hi! Here is the payment link for your order: https://' + generatedLink" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3.5 px-4 rounded-xl shadow-sm transition duration-200 flex items-center justify-center">
                        <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                    </a>
                    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3.5 px-4 rounded-xl transition duration-200 text-center">
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
