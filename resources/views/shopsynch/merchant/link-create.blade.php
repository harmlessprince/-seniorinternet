@extends('shopsynch.layouts.app')

@section('title', 'Create Link')

@section('content')
<div class="flex-grow overflow-y-auto p-6" x-data="{
    showModal: false,
    linkType: 'single',
    itemName: '',
    price: '',
    quantity: 1,
    generatedLink: '',
    copied: false,
    generateLink() {
        if(this.itemName && this.price) {
            this.generatedLink = 'shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
            this.showModal = true;
        }
    },
    copyLink() {
        navigator.clipboard.writeText(this.generatedLink);
        this.copied = true;
        setTimeout(() => this.copied = false, 2000);
    }
}">
    <!-- Top Nav -->
    <div class="flex items-center mb-6">
        <button onclick="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </button>
        <h1 class="text-2xl font-bold">Create Quick Link</h1>
    </div>

    <div class="space-y-5">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex">
            <button @click="linkType = 'single'" :class="{'bg-white shadow': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-bold rounded-md transition">Single Invoice</button>
            <button @click="linkType = 'reusable'" :class="{'bg-white shadow': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-bold rounded-md transition">Reusable Link</button>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div x-show="linkType === 'single'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center border border-gray-300 rounded-lg w-32">
                <button @click="if(quantity > 1) quantity--" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-l-lg">-</button>
                <input type="text" x-model="quantity" readonly class="w-full text-center bg-transparent focus:outline-none font-bold">
                <button @click="quantity++" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-r-lg">+</button>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center text-gray-500 cursor-pointer hover:bg-gray-50">
                <i class="fa-solid fa-image text-2xl mb-2"></i>
                <p class="text-sm">Tap to upload from gallery</p>
            </div>
        </div>

        <button @click="generateLink()" class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-lg mt-4 shadow-md hover:bg-blue-700 transition" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}">
            Generate Link
        </button>
    </div>

    <!-- Success Modal Drawer -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex items-end bg-black bg-opacity-50" style="display: none;">
        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-600 mb-4">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold">Link Generated!</h2>
                <p class="text-gray-500 text-sm mt-1">Your payment link is ready to share.</p>
            </div>

            <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6">
                <span class="font-mono text-gray-800 truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-blue-600 font-bold px-3 py-1 bg-blue-50 rounded hover:bg-blue-100">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied"><i class="fa-solid fa-check"></i> Copied</span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] text-white font-bold text-lg py-3 rounded-lg shadow hover:bg-green-600 flex items-center justify-center">
                    <i class="fa-brands fa-whatsapp mr-2 text-xl"></i> Share to WhatsApp
                </button>
                <button @click="showModal = false; window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-gray-100 text-gray-700 font-bold text-lg py-3 rounded-lg hover:bg-gray-200">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
