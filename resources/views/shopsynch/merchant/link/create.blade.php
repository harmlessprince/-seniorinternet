@extends('shopsynch.layout')

@section('content')
<!-- Header -->
<header class="bg-white px-4 py-4 shadow-sm flex items-center z-10 relative">
    <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-black mr-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div class="font-bold text-lg text-gray-800">Create Payment Link</div>
</header>

<main class="flex-1 p-6 overflow-y-auto" x-data="createLink()">
    <form @submit.prevent="generateLink" class="space-y-6">

        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-xl flex">
            <button type="button"
                    @click="linkType = 'single'"
                    :class="{'bg-white shadow text-black': linkType === 'single', 'text-gray-500': linkType !== 'single'}"
                    class="flex-1 py-2 rounded-lg text-sm font-semibold transition-all">Single-Use Invoice</button>
            <button type="button"
                    @click="linkType = 'reusable'"
                    :class="{'bg-white shadow text-black': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}"
                    class="flex-1 py-2 rounded-lg text-sm font-semibold transition-all">Reusable Link</button>
        </div>

        <p class="text-xs text-gray-500 text-center -mt-4" x-text="linkType === 'single' ? 'For a specific customer (expires after one payment)' : 'For your social media bio (multiple customers can pay)'"></p>

        <!-- Item Details -->
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" required
                       placeholder="e.g. AirForce 1 - Size 42"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₦</span>
                    </div>
                    <input type="number" required
                           placeholder="0.00"
                           class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 pl-8 pr-4 bg-white border outline-none text-gray-900">
                </div>
            </div>

            <!-- Quantity (Visible for Reusable, optional) -->
            <div x-show="linkType === 'reusable'" x-collapse>
                <label class="block text-sm font-medium text-gray-700 mb-1">Available Quantity (Optional)</label>
                <input type="number"
                       placeholder="Leave empty for unlimited"
                       class="w-full rounded-xl border-gray-300 shadow-sm focus:border-black focus:ring-black py-3 px-4 bg-white border outline-none text-gray-900">
            </div>

            <!-- Add Image -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-white hover:bg-gray-50 transition-colors cursor-pointer">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="text-sm text-gray-600">
                            <span class="font-medium text-indigo-600 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">Upload a file</span>
                            or drag and drop
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <button type="submit"
                class="w-full bg-black text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:bg-gray-800 transition-colors flex justify-center items-center">
            <svg x-show="isGenerating" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="isGenerating ? 'Generating...' : 'Generate Link'"></span>
        </button>
    </form>

    <!-- Success Modal Drawer -->
    <div x-show="showModal"
         class="absolute inset-0 z-50 flex items-end justify-center sm:items-center p-4 bg-gray-900 bg-opacity-50 transition-opacity"
         style="display: none;">
        <div @click.away="showModal = false"
             x-show="showModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-md p-6 overflow-hidden shadow-xl transform transition-all -mb-4 sm:mb-0 relative">

            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-500">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="text-center mt-2">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100 mb-4">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-xl leading-6 font-bold text-gray-900 mb-2" id="modal-title">Link Generated!</h3>
                <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

                <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-200 flex items-center justify-between">
                    <span class="text-sm font-mono text-gray-800 truncate mr-2 select-all" x-text="generatedUrl"></span>
                </div>

                <div class="space-y-3">
                    <button @click="copyLink"
                            :class="{'bg-green-600 hover:bg-green-700': isCopied, 'bg-gray-900 hover:bg-black': !isCopied}"
                            class="w-full text-white font-semibold py-3 px-4 rounded-xl shadow transition-colors flex justify-center items-center">
                        <svg x-show="!isCopied" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        <svg x-show="isCopied" class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span x-text="isCopied ? 'Copied!' : 'Copy Link'"></span>
                    </button>

                    <a :href="'https://wa.me/?text=Here is the payment link for your order: ' + generatedUrl" target="_blank"
                            class="w-full bg-[#25D366] text-white font-semibold py-3 px-4 rounded-xl shadow hover:bg-[#128C7E] transition-colors flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                        Share to WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Import Alpine collapse plugin -->
<script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('createLink', () => ({
        linkType: 'single',
        isGenerating: false,
        showModal: false,
        generatedUrl: '',
        isCopied: false,

        generateLink() {
            this.isGenerating = true;
            // Simulate API call
            setTimeout(() => {
                this.isGenerating = false;
                const randomId = Math.random().toString(36).substring(2, 8);
                // Use the route helper in JS by passing a dummy string and replacing it
                let baseUrl = "{{ url('shopsynch/p/') }}";
                this.generatedUrl = `${baseUrl}/${randomId}`;
                this.showModal = true;
            }, 800);
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl).then(() => {
                this.isCopied = true;
                setTimeout(() => {
                    this.isCopied = false;
                }, 2000);
            });
        }
    }))
})
</script>
@endsection