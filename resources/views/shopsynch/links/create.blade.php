@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex items-center">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-indigo-600 mr-4">
        <i class="fa-solid fa-arrow-left text-lg"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Create Quick Link</h1>
</div>
@endsection

@section('content')
<div class="p-6" x-data="linkCreator()">
    <!-- Link Form -->
    <div x-show="!isSuccess">
        <!-- Type Toggle -->
        <div class="flex p-1 bg-gray-100 rounded-lg mb-6">
            <button @click="type = 'single'" :class="{'bg-white shadow-sm text-indigo-600': type === 'single', 'text-gray-500': type !== 'single'}" class="flex-1 py-2 text-sm font-bold rounded-md transition">Single-Use Invoice</button>
            <button @click="type = 'reusable'" :class="{'bg-white shadow-sm text-indigo-600': type === 'reusable', 'text-gray-500': type !== 'reusable'}" class="flex-1 py-2 text-sm font-bold rounded-md transition">Reusable Link</button>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
            <input type="number" x-model="price" placeholder="0.00" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg font-bold">
        </div>

        <div class="mb-6 flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity</label>
                <input type="number" x-model="quantity" min="1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-lg bg-gray-50" :disabled="type === 'single'">
                <p x-show="type === 'single'" class="text-xs text-gray-500 mt-1">Fixed to 1 for invoices.</p>
            </div>
            <div class="flex-1 flex flex-col justify-end pb-1">
                 <!-- Add Image Mock -->
                <button class="w-full h-[52px] border-2 border-dashed border-gray-300 rounded-lg text-gray-500 font-medium hover:border-indigo-400 hover:text-indigo-500 transition flex items-center justify-center">
                    <i class="fa-solid fa-camera mr-2"></i> Add Photo
                </button>
            </div>
        </div>

        <button @click="generateLink" :disabled="!isValid" :class="{'opacity-50 cursor-not-allowed': !isValid}" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition duration-200 text-lg relative">
            <span x-show="!isLoading">Generate Link</span>
            <span x-show="isLoading"><i class="fa-solid fa-spinner fa-spin"></i> Generating...</span>
        </button>
    </div>

    <!-- Success Screen / Modal -->
    <div x-show="isSuccess" x-cloak class="flex flex-col items-center justify-center pt-8 text-center" x-transition.opacity>
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-6 shadow-sm">
            <i class="fa-solid fa-check text-4xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Link Generated!</h2>
        <p class="text-gray-500 text-sm mb-8">Your payment link is ready to share.</p>

        <div class="w-full bg-gray-50 p-4 rounded-xl border border-gray-200 mb-8 relative">
            <p class="font-mono text-gray-800 text-sm break-all pr-8" x-text="generatedLink"></p>
            <button @click="copyLink" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-600 transition">
                <i class="fa-regular fa-copy text-xl"></i>
            </button>
            <div x-show="copied" x-transition.duration.300ms class="absolute -top-8 right-0 bg-gray-800 text-white text-xs px-2 py-1 rounded">Copied!</div>
        </div>

        <button class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#128C7E] transition duration-200 text-lg mb-4 flex items-center justify-center">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Share on WhatsApp
        </button>

        <button @click="reset" class="w-full bg-white text-gray-700 border border-gray-300 font-bold py-3 rounded-xl hover:bg-gray-50 transition duration-200 text-md">
            Create Another Link
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('linkCreator', () => ({
            type: 'single', // 'single' or 'reusable'
            itemName: '',
            price: '',
            quantity: 1,
            isLoading: false,
            isSuccess: false,
            generatedLink: '',
            copied: false,

            init() {
                this.$watch('type', (value) => {
                    if (value === 'single') this.quantity = 1;
                });
            },

            get isValid() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                this.isLoading = true;
                // Simulate API Call
                setTimeout(() => {
                    this.isLoading = false;
                    this.isSuccess = true;
                    let randId = Math.random().toString(36).substring(2, 8);
                    // Use actual host for preview accuracy
                    this.generatedLink = `${window.location.origin}/shopsynch/p/${randId}`;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },

            reset() {
                this.isSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
                this.type = 'single';
            }
        }))
    })
</script>
@endsection
