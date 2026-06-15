@extends('shopsynch.layout')

@section('content')
<div x-data="quickLinkFlow()" class="bg-gray-50 min-h-screen pb-6">
    <!-- Header -->
    <div class="bg-white p-4 border-b border-gray-200 flex items-center shadow-sm sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-lg font-bold">Create Link</h1>
    </div>

    <div class="p-6">
        <!-- Form -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
            <div class="flex space-x-2 bg-gray-200 p-1 rounded-lg">
                <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-bold text-blue-600': linkType === 'single', 'text-gray-600': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-md transition">Single-Use Invoice</button>
                <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-bold text-blue-600': linkType === 'reusable', 'text-gray-600': linkType !== 'reusable'}" class="flex-1 py-2 text-sm rounded-md transition">Reusable Link</button>
            </div>
            <p class="text-xs text-gray-500 mt-2" x-text="linkType === 'single' ? 'Perfect for a specific customer in your DMs.' : 'Great for adding to your Instagram/WhatsApp bio.'"></p>
        </div>

        <div class="space-y-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border font-bold text-lg">
            </div>

            <div x-show="linkType === 'single'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center">
                    <button @click="if(quantity > 1) quantity--" class="w-10 h-10 rounded-l-lg bg-gray-100 border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-200">-</button>
                    <input type="number" x-model="quantity" class="w-20 h-10 text-center border-y border-gray-300 focus:ring-0 focus:outline-none font-bold">
                    <button @click="quantity++" class="w-10 h-10 rounded-r-lg bg-gray-100 border border-gray-300 flex items-center justify-center font-bold text-gray-600 hover:bg-gray-200">+</button>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition cursor-pointer flex flex-col items-center justify-center">
                    <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm text-gray-500">Tap to upload from gallery</span>
                </div>
            </div>
        </div>

        <button @click="generateLink" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg shadow-md hover:bg-blue-700 transition mt-8">
            Generate Link
        </button>
    </div>

    <!-- Success Modal -->
    <div x-show="showModal" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center p-4 bg-black bg-opacity-50" x-cloak>
        <div @click.away="showModal = false" class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl relative"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h3 class="text-xl font-bold text-center mb-2">Link Generated!</h3>
            <p class="text-sm text-gray-500 text-center mb-6">Your payment link is ready to be shared with your customer.</p>

            <div class="bg-gray-100 p-3 rounded-lg flex items-center justify-between mb-6 border border-gray-200">
                <span class="text-sm font-mono text-gray-800 truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-blue-600 hover:text-blue-800 focus:outline-none shrink-0" :class="{'text-green-600': copied}">
                    <span x-show="!copied">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </span>
                    <span x-show="copied" x-cloak class="text-sm font-bold flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Copied!
                    </span>
                </button>
            </div>

            <button class="w-full bg-green-500 text-white font-bold py-3 rounded-lg shadow-md hover:bg-green-600 transition flex items-center justify-center mb-3">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                Share to WhatsApp
            </button>
            <a href="{{ route('shopsynch.dashboard') }}" class="w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-lg hover:bg-gray-200 transition flex items-center justify-center">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>

<script>
    function quickLinkFlow() {
        return {
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            showModal: false,
            generatedLink: '',
            copied: false,

            generateLink() {
                // Mock link generation
                const id = Math.random().toString(36).substring(2, 8);
                this.generatedLink = `shopsyn.ch/p/${id}`;
                this.showModal = true;
                this.copied = false;
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2000);
                });
            }
        }
    }
</script>
@endsection