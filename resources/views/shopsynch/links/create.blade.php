@extends('shopsynch.layout')

@section('title', 'Create Quick Link - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto" x-data="createLink()">
    <!-- Header -->
    <div class="flex items-center mt-6 mb-6">
        <button onclick="window.location.href='/shopsynch/dashboard'" class="text-gray-500 hover:text-gray-900 mr-4">
            <i class="fas fa-arrow-left text-xl"></i>
        </button>
        <h1 class="text-2xl font-bold text-gray-900">Create Link</h1>
    </div>

    <div class="space-y-6 flex-grow pb-32">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex">
            <button
                @click="linkType = 'single'"
                :class="{'bg-white shadow-sm text-gray-900 font-semibold': linkType === 'single', 'text-gray-500': linkType !== 'single'}"
                class="flex-1 py-2 text-sm rounded-md transition-all">
                Single-Use Invoice
            </button>
            <button
                @click="linkType = 'reusable'"
                :class="{'bg-white shadow-sm text-gray-900 font-semibold': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}"
                class="flex-1 py-2 text-sm rounded-md transition-all">
                Reusable Link
            </button>
        </div>

        <p class="text-xs text-gray-500" x-show="linkType === 'single'">Perfect for one specific customer in DM.</p>
        <p class="text-xs text-gray-500" x-show="linkType === 'reusable'" style="display: none;">Put this in your IG/WhatsApp bio for multiple sales.</p>

        <!-- Product Details -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-sm">₦</span>
                </div>
                <input type="number" x-model="price" placeholder="0.00" class="block w-full pl-8 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
            </div>
        </div>

        <div x-show="linkType === 'single'">
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
            <input type="number" x-model="quantity" min="1" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border">
        </div>

        <!-- Optional Image Upload -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Add Image <span class="text-gray-400 font-normal">(Optional)</span></label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:bg-gray-50 transition-colors cursor-pointer" @click="$refs.fileInput.click()">
                <div class="space-y-1 text-center">
                    <i class="fas fa-image text-gray-400 text-3xl mb-2"></i>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <span class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                            <span>Upload a file</span>
                            <input x-ref="fileInput" type="file" class="sr-only" accept="image/*">
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG up to 5MB</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate Button (Sticky Bottom) -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-10">
        <button
            @click="generateLink"
            :disabled="!itemName || !price"
            :class="{'opacity-50 cursor-not-allowed': !itemName || !price}"
            class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-lg text-base font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
            <span x-show="isGenerating"><i class="fas fa-spinner fa-spin mr-2"></i></span>
            Generate Link
        </button>
    </div>
</div>

<script>
    function createLink() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            isGenerating: false,

            generateLink() {
                if (this.itemName && this.price) {
                    this.isGenerating = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isGenerating = false;
                        window.location.href = '/shopsynch/links/success';
                    }, 800);
                }
            }
        }
    }
</script>
@endsection