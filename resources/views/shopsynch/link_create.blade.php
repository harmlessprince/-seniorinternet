@extends('shopsynch.layout')

@section('content')
<div x-data="createLinkFlow()" class="flex-grow overflow-y-auto pb-8 relative">

    <!-- Header -->
    <!-- Add a wrapper that hides main content from screenreaders/focus when modal is open -->
    <div :class="{'opacity-50 pointer-events-none': showSuccess}" class="transition-opacity duration-300">
        <div class="p-4 border-b border-gray-100 flex items-center">
            <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-xl font-bold">Create Payment Link</h1>
        </div>

        <!-- Form Content -->
        <div class="p-6">
        <!-- Type Toggle -->
        <div class="flex p-1 bg-gray-100 rounded-lg mb-6">
            <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-semibold': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-md transition">Single-Use Invoice</button>
            <button @click="linkType = 'multi'" :class="{'bg-white shadow-sm font-semibold': linkType === 'multi', 'text-gray-500': linkType !== 'multi'}" class="flex-1 py-2 text-sm rounded-md transition">Reusable Link</button>
        </div>

        <div class="space-y-5">
            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black focus:border-black outline-none">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <span class="absolute left-3 top-3 text-gray-500">₦</span>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 focus:ring-2 focus:ring-black focus:border-black outline-none">
                </div>
            </div>

            <!-- Quantity (Only show for multi-use, or allow fixing it for single) -->
            <div x-show="linkType === 'single'" class="flex items-center justify-between border border-gray-200 rounded-lg p-3">
                <span class="text-sm font-medium text-gray-700">Quantity</span>
                <div class="flex items-center space-x-3">
                    <button @click="if(quantity > 1) quantity--" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600"><i class="fas fa-minus text-xs"></i></button>
                    <span class="font-semibold" x-text="quantity"></span>
                    <button @click="quantity++" class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600"><i class="fas fa-plus text-xs"></i></button>
                </div>
            </div>

            <!-- Image Upload (Mock) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 bg-gray-50">
                    <i class="fas fa-image text-2xl mb-2"></i>
                    <span class="text-sm">Tap to upload from gallery</span>
                </div>
            </div>
        </div>

            <button @click="generateLink" :disabled="!itemName || !price" class="w-full bg-black text-white font-semibold py-4 rounded-lg mt-8 disabled:opacity-50 transition flex justify-center items-center">
                <span x-show="!isGenerating">Generate Link</span>
                <i x-show="isGenerating" class="fas fa-spinner fa-spin" style="display: none;"></i>
            </button>
        </div>
    </div>

    <!-- Success Modal Drawer overlay -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 bg-black bg-opacity-50 flex flex-col justify-end" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform z-50" @click.stop x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mt-2 mb-6"></div>

            <div class="text-center mb-6 mt-4">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-2xl"></i>
                </div>
                <h2 class="text-xl font-bold mb-1">Link Generated!</h2>
                <p class="text-gray-500 text-sm">Your payment link is ready to share.</p>
            </div>

            <!-- The Link -->
            <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6">
                <span class="text-sm font-medium text-gray-800 truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-blue-600 font-bold text-sm shrink-0 flex items-center">
                    <span x-show="!copied"><i class="far fa-copy mr-1"></i> Copy</span>
                    <span x-show="copied" class="text-green-600"><i class="fas fa-check mr-1"></i> Copied</span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] text-white font-semibold py-4 rounded-lg flex justify-center items-center">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </button>
                <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="w-full bg-white border border-gray-300 text-gray-800 font-semibold py-4 rounded-lg">
                    Back to Dashboard
                </button>
            </div>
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
            generatedUrl: 'shopsyn.ch/p/xyz123',
            copied: false,

            generateLink() {
                this.isGenerating = true;
                setTimeout(() => {
                    this.isGenerating = false;
                    // Generate a random string to make it look dynamic
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `shopsyn.ch/p/${randomId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                // In a real app, use navigator.clipboard.writeText
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }
    }
</script>
@endsection
