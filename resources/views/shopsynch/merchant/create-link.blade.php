@extends('shopsynch.layouts.app')

@section('header')
<div class="bg-white text-gray-900 p-4 shadow-sm flex items-center border-b border-gray-100">
    <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
    </a>
    <h1 class="text-xl font-bold">Create Quick Link</h1>
</div>
@endsection

@section('content')
<div class="p-4 bg-gray-50 flex-grow" x-data="createLinkData()">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-4">

        <!-- Link Type Toggle -->
        <div class="flex bg-gray-100 rounded-lg p-1 mb-6">
            <button @click="linkType = 'single'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-md transition-all">Single-Use Invoice</button>
            <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-blue-600 font-bold': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm rounded-md transition-all">Reusable Product Link</button>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
            </div>

            <div class="flex space-x-4">
                <div class="flex-grow">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 font-bold">
                </div>
                <div class="w-24">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Qty</label>
                    <input type="number" x-model="qty" min="1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 text-center">
                </div>
            </div>

            <div>
                 <label class="block text-sm font-semibold text-gray-700 mb-1">Product Image (Optional)</label>
                 <div class="w-full h-32 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center text-gray-500 bg-gray-50 cursor-pointer hover:bg-gray-100">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="text-sm font-semibold">Tap to upload</span>
                 </div>
            </div>
        </div>

        <button @click="generateLink()" :disabled="!itemName || !price" class="w-full mt-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg shadow-md disabled:opacity-50 disabled:cursor-not-allowed transition-all">
            Generate Link
        </button>
    </div>

    <!-- Success Modal Drawer (Simulated) -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end bg-gray-900 bg-opacity-50" style="display: none;" x-transition.opacity>
        <div class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.away="showSuccess = false">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Link Generated!</h2>
                <p class="text-sm text-gray-500">Your smart order link is ready to share.</p>
            </div>

            <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6 border border-gray-200">
                <span class="text-blue-600 font-semibold truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink()" class="text-gray-500 hover:text-gray-800 p-2 bg-white rounded shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </button>
            </div>

            <p x-show="copied" class="text-center text-green-600 text-sm font-bold mb-4" style="display: none;">Copied to clipboard!</p>

            <button class="w-full py-4 bg-green-500 hover:bg-green-600 text-white rounded-xl font-bold text-lg shadow-md mb-3 flex justify-center items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                Share directly to WhatsApp
            </button>

            <button @click="showSuccess = false; window.location.href='{{ route('shopsynch.dashboard') }}'" class="w-full py-4 bg-white border border-gray-300 text-gray-700 rounded-xl font-bold text-lg hover:bg-gray-50">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    function createLinkData() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            qty: 1,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                // Mock link generation
                const code = Math.random().toString(36).substring(2, 8);
                this.generatedUrl = window.location.origin + "/shopsynch/p/" + code;
                this.showSuccess = true;
            },

            copyLink() {
                // In a real app, navigator.clipboard.writeText(this.generatedUrl)
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            }
        }
    }
</script>
@endsection