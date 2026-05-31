@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-white min-h-screen relative" x-data="createLinkForm()">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center gap-4 sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-800 hover:text-black">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Create Payment Link</h1>
    </header>

    <!-- Main Form -->
    <div class="p-6">
        <form @submit.prevent="generateLink" class="space-y-6">

            <!-- Link Type Toggle -->
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button type="button"
                        @click="linkType = 'single'"
                        :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500'"
                        class="flex-1 py-2 rounded-lg text-sm transition-all">
                    Single-Use Invoice
                </button>
                <button type="button"
                        @click="linkType = 'reusable'"
                        :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500'"
                        class="flex-1 py-2 rounded-lg text-sm transition-all">
                    Reusable Product
                </button>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" required
                       class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:border-blue-500 focus:ring-blue-500 text-lg">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm font-bold">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" required
                           class="w-full border-gray-300 rounded-lg shadow-sm pl-8 p-3 border focus:border-blue-500 focus:ring-blue-500 text-lg font-semibold">
                </div>
            </div>

            <!-- Quantity -->
            <div x-show="linkType === 'single'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center border border-gray-300 rounded-lg w-32 overflow-hidden">
                    <button type="button" @click="if(quantity > 1) quantity--" class="px-4 py-2 bg-gray-50 text-gray-600 hover:bg-gray-100 border-r border-gray-300">-</button>
                    <input type="number" x-model="quantity" class="w-full text-center border-none focus:ring-0 p-2 font-semibold" min="1">
                    <button type="button" @click="quantity++" class="px-4 py-2 bg-gray-50 text-gray-600 hover:bg-gray-100 border-l border-gray-300">+</button>
                </div>
            </div>

            <!-- Optional Image Upload -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Add Image <span class="text-gray-400 font-normal">(Optional)</span></label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-gray-50 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm text-gray-500 font-medium">Tap to upload photo</span>
                </div>
            </div>

            <!-- Action Button -->
            <button type="submit"
                    :disabled="!itemName || !price"
                    class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg mt-8 disabled:opacity-50 transition-all active:scale-95 text-lg">
                Generate Link
            </button>
        </form>
    </div>

    <!-- Success Drawer Overlay -->
    <div x-show="showSuccess"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="absolute inset-0 bg-black bg-opacity-50 z-40"
         @click="showSuccess = false"
         style="display: none;">
    </div>

    <!-- Success Drawer Content -->
    <div x-show="showSuccess"
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="absolute bottom-0 w-full bg-white rounded-t-3xl shadow-2xl p-6 z-50 pb-10"
         style="display: none;">

        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Link Ready!</h2>
            <p class="text-gray-500 text-sm mt-1">Send this to your customer to get paid.</p>
        </div>

        <div class="bg-gray-50 border border-gray-200 p-4 rounded-xl flex items-center justify-between mb-6">
            <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedLink"></span>
            <button @click="copyLink" class="text-blue-600 font-semibold px-3 py-1 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <span x-show="!copied">Copy</span>
                <span x-show="copied" class="text-green-600">Copied!</span>
            </button>
        </div>

        <div class="space-y-3">
            <button class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                </svg>
                Share to WhatsApp
            </button>
            <button @click="window.location.href='{{ route('shopsynch.merchant.dashboard') }}'" class="w-full bg-gray-100 text-gray-800 font-bold py-4 rounded-xl hover:bg-gray-200 transition-colors">
                Back to Dashboard
            </button>
        </div>
    </div>
</div>

<script>
    function createLinkForm() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            showSuccess: false,
            generatedLink: '',
            copied: false,

            generateLink() {
                // Mock link generation
                const randomId = Math.random().toString(36).substring(2, 8);
                this.generatedLink = `shopsyn.ch/p/${randomId}`;
                this.showSuccess = true;
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            }
        }
    }
</script>
@endsection