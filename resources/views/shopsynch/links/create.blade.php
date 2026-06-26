@extends('shopsynch.layout')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-800"><i class="fas fa-arrow-left"></i></a>
    <h1 class="text-xl font-bold">Create Link</h1>
    <div class="w-5"></div> <!-- Spacer for centering -->
@endsection

@section('content')
<div x-data="linkCreator()" class="p-4 relative min-h-screen">

    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-1">Sell an item</h2>
        <p class="text-gray-500 text-sm">Generate a payment link to share on WhatsApp.</p>
    </div>

    <!-- Link Form -->
    <form @submit.prevent="generateLink" x-show="!showSuccess" class="space-y-5">
        <!-- Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button type="button" @click="type = 'invoice'" :class="type === 'invoice' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-colors">
                Single Use
            </button>
            <button type="button" @click="type = 'reusable'" :class="type === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-colors">
                Reusable
            </button>
        </div>
        <p class="text-xs text-gray-500 text-center -mt-2">
            <span x-show="type === 'invoice'">Great for specific customers in DMs.</span>
            <span x-show="type === 'reusable'">Great for bio links or mass broadcasts.</span>
        </p>

        <!-- Item Name -->
        <div>
            <label for="itemName" class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" id="itemName" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
        </div>

        <!-- Price -->
        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
            <div class="relative">
                <span class="absolute left-4 top-3 text-gray-500 text-lg">₦</span>
                <input type="number" id="price" x-model="price" placeholder="0.00" class="w-full pl-8 pr-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
            </div>
        </div>

        <!-- Quantity -->
        <div>
            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" id="quantity" x-model="quantity" placeholder="1" min="1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition-shadow text-lg">
        </div>

        <!-- Image Upload (Mock) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Add Image (Optional)</label>
            <button type="button" class="w-full border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition-colors flex flex-col items-center justify-center">
                <i class="fas fa-camera text-gray-400 text-2xl mb-2"></i>
                <span class="text-sm text-gray-500">Tap to upload product photo</span>
            </button>
        </div>

        <button type="submit" :disabled="!isValid" :class="isValid ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-300 cursor-not-allowed'" class="w-full py-4 rounded-xl text-white font-bold text-lg shadow-sm transition-colors mt-8 flex justify-center items-center">
            <span x-show="!isLoading">Generate Link</span>
            <i x-show="isLoading" class="fas fa-spinner fa-spin"></i>
        </button>
    </form>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" x-transition.opacity class="absolute inset-0 z-40 bg-gray-50 p-4 flex flex-col items-center justify-center">

        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-check text-4xl text-green-600"></i>
        </div>

        <h2 class="text-2xl font-bold mb-2">Link Generated!</h2>
        <p class="text-gray-600 text-center mb-8">Your payment link for "<span x-text="itemName" class="font-semibold"></span>" is ready.</p>

        <div class="w-full bg-white border border-gray-200 rounded-xl p-4 mb-6 shadow-sm flex items-center justify-between">
            <span class="text-gray-800 font-mono text-sm truncate mr-2" x-text="generatedLink"></span>
            <button @click="copyLink" class="text-green-600 p-2 rounded-lg hover:bg-green-50 transition-colors shrink-0">
                <i :class="copied ? 'fas fa-check' : 'far fa-copy'"></i>
            </button>
        </div>

        <button @click="shareWhatsApp" class="w-full bg-[#25D366] hover:bg-[#1ebe5d] py-4 rounded-xl text-white font-bold text-lg shadow-sm transition-colors flex justify-center items-center space-x-2 mb-4">
            <i class="fab fa-whatsapp text-xl"></i>
            <span>Share to WhatsApp</span>
        </button>

        <button @click="reset" class="text-gray-500 font-semibold py-2">Create another link</button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('linkCreator', () => ({
            type: 'invoice',
            itemName: '',
            price: '',
            quantity: 1,
            isLoading: false,
            showSuccess: false,
            generatedLink: '',
            copied: false,

            get isValid() {
                return this.itemName.trim() !== '' && this.price > 0 && this.quantity > 0;
            },

            generateLink() {
                if (!this.isValid) return;
                this.isLoading = true;

                // Simulate API call
                setTimeout(() => {
                    this.isLoading = false;
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedLink = window.location.origin + '/shopsynch/p/' + randomId;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },

            shareWhatsApp() {
                const text = `Hi! You can pay for ${this.itemName} here: ${this.generatedLink}`;
                window.open(`https://wa.me/?text=${encodeURIComponent(text)}`, '_blank');
            },

            reset() {
                this.showSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
            }
        }))
    })
</script>
@endsection