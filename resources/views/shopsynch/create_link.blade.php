@extends('shopsynch.layout')

@section('title', 'Create Quick Link')

@section('header')
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-arrow-left text-xl"></i>
    </a>
    <h1 class="text-xl font-bold text-gray-800">Create Link</h1>
    <div class="w-6"></div> <!-- Spacer for centering -->
@endsection

@section('content')
<div class="p-4" x-data="createLinkData()">
    <form @submit.prevent="generateLink">
        <!-- Link Type Toggle -->
        <div class="mb-6 flex bg-gray-100 rounded-lg p-1">
            <button type="button" @click="linkType = 'single'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'single', 'text-gray-500 hover:text-gray-700': linkType !== 'single'}" class="flex-1 py-2 rounded-md text-sm transition">Single-Use Invoice</button>
            <button type="button" @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'reusable', 'text-gray-500 hover:text-gray-700': linkType !== 'reusable'}" class="flex-1 py-2 rounded-md text-sm transition">Reusable Link</button>
        </div>

        <!-- Item Name -->
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="itemName">Item Name</label>
            <input x-model="itemName" type="text" id="itemName" placeholder="e.g., AirForce 1 - Size 42" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">
        </div>

        <!-- Price -->
        <div class="mb-4 relative">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="price">Price</label>
            <span class="absolute left-4 bottom-3 text-gray-500 text-lg font-bold">₦</span>
            <input x-model="price" type="number" id="price" placeholder="0.00" class="appearance-none border border-gray-300 rounded-lg w-full py-3 pl-10 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">
        </div>

        <!-- Quantity -->
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="quantity">Quantity</label>
            <input x-model="quantity" type="number" id="quantity" min="1" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">
            <p x-show="linkType === 'reusable'" class="text-xs text-gray-500 mt-1">Leave as 1 for unlimited uses, or set a maximum inventory limit.</p>
        </div>

        <!-- Optional Image -->
        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 cursor-pointer transition">
                <i class="fa-solid fa-camera text-2xl mb-2"></i>
                <span class="text-sm">Tap to upload from gallery</span>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg flex justify-center items-center" :disabled="!isFormValid || isGenerating" :class="{ 'opacity-50 cursor-not-allowed': !isFormValid || isGenerating }">
            <span x-show="!isGenerating">Generate Link</span>
            <span x-show="isGenerating"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Generating...</span>
        </button>
    </form>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex flex-col justify-end bg-black bg-opacity-50 transition-opacity" style="display: none;">
        <div class="bg-white rounded-t-3xl p-6 w-full shadow-2xl transform transition-transform" @click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-900">Link Generated!</h3>
                <button @click="closeSuccess" class="text-gray-400 hover:text-gray-600"><i class="fa-solid fa-times text-xl"></i></button>
            </div>

            <div class="bg-gray-100 p-4 rounded-lg mb-6 flex items-center justify-between">
                <span class="text-gray-800 font-mono truncate mr-2" x-text="generatedUrl"></span>
            </div>

            <div class="space-y-3">
                <button @click="copyLink" class="w-full border-2 border-blue-600 text-blue-600 font-bold py-3 px-4 rounded-xl transition duration-200 flex items-center justify-center">
                    <span x-show="!copied"><i class="fa-regular fa-copy mr-2"></i> Copy Link</span>
                    <span x-show="copied" class="text-green-600"><i class="fa-solid fa-check mr-2"></i> Copied!</span>
                </button>
                <a :href="'https://wa.me/?text=Pay+for+' + encodeURIComponent(itemName) + '+here:+' + generatedUrl" target="_blank" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-xl transition duration-200 flex items-center justify-center">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share on WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function createLinkData() {
    return {
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        isGenerating: false,
        showSuccess: false,
        generatedUrl: '',
        copied: false,

        get isFormValid() {
            return this.itemName.trim() !== '' && this.price > 0 && this.quantity > 0;
        },

        generateLink() {
            if (!this.isFormValid) return;
            this.isGenerating = true;

            // Mock API generation
            setTimeout(() => {
                this.isGenerating = false;
                const randomId = Math.random().toString(36).substring(2, 8);
                this.generatedUrl = '{{ url("/shopsynch/p") }}/' + randomId;
                this.showSuccess = true;
            }, 1000);
        },

        copyLink() {
            // Fallback copy to clipboard for older browsers/testing
            const textArea = document.createElement("textarea");
            textArea.value = this.generatedUrl;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            } catch (err) {
                console.error('Unable to copy', err);
            }
            document.body.removeChild(textArea);
        },

        closeSuccess() {
            this.showSuccess = false;
            // Reset form for next link
            this.itemName = '';
            this.price = '';
            this.quantity = 1;
        }
    }
}
</script>
@endsection
