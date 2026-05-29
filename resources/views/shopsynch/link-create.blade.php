@extends('shopsynch.layouts.app')

@section('title', '| Create Link')

@section('content')
<div x-data="createLinkForm()" class="flex-1 flex flex-col relative h-full">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center justify-between z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 rounded-full hover:bg-gray-100 text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Create Payment Link</h1>
        <div class="w-10"></div> <!-- Spacer for centering -->
    </div>

    <!-- Form Area -->
    <div class="flex-1 overflow-y-auto px-6 py-6 pb-32">
        <form class="space-y-6">

            <!-- Link Type Toggle -->
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button type="button" @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900 font-medium' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm transition">Single-Use Invoice</button>
                <button type="button" @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-medium' : 'text-gray-500'" class="flex-1 py-2 rounded-lg text-sm transition">Reusable Link</button>
            </div>

            <!-- Image Upload Placeholder -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-green-500 transition cursor-pointer">
                    <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium">Tap to upload from gallery</span>
                </div>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
            </div>

            <!-- Price & Quantity -->
            <div class="flex space-x-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg font-bold">
                </div>
                <div class="w-1/3">
                    <label class="block text-sm font-medium text-gray-700 mb-1" x-text="linkType === 'single' ? 'Quantity' : 'Max Qty'"></label>
                    <input type="number" x-model="quantity" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
                </div>
            </div>

        </form>
    </div>

    <!-- Generate Button Pinned to Bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-gray-50 via-gray-50 to-transparent">
        <button type="button" @click="generateLink" :disabled="!isReady" :class="{ 'opacity-50 cursor-not-allowed': !isReady }" class="w-full bg-black text-white font-bold h-14 rounded-xl shadow-xl hover:bg-gray-800 transition active:scale-95 flex items-center justify-center text-lg">
            Generate Link
        </button>
    </div>

    <!-- Success Modal Overlay -->
    <div x-show="showSuccess" style="display: none;" class="absolute inset-0 z-50 flex items-end justify-center bg-black/50 backdrop-blur-sm transition-opacity" x-transition.opacity>
        <!-- Modal Content -->
        <div @click.away="showSuccess = false" class="bg-white w-full rounded-t-3xl p-6 shadow-2xl transform transition-transform" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Link Generated!</h2>
                <p class="text-gray-500 text-sm">Your payment link is ready to be shared.</p>
            </div>

            <div class="bg-gray-100 p-4 rounded-xl flex items-center justify-between mb-6 border border-gray-200">
                <span class="text-gray-800 font-medium truncate mr-4">shopsyn.ch/p/xyz123</span>
                <button @click="copyLink" class="text-green-600 font-bold px-3 py-1 bg-green-50 rounded-lg hover:bg-green-100 transition text-sm flex items-center">
                    <span x-text="copied ? 'Copied!' : 'Copy'"></span>
                </button>
            </div>

            <div class="space-y-3">
                <a href="https://wa.me/?text=Hi!%20Here%20is%20the%20payment%20link%20for%20your%20order:%20https://shopsyn.ch/p/xyz123" target="_blank" class="w-full bg-[#25D366] text-white font-bold h-12 rounded-xl shadow-sm hover:bg-[#20bd5a] transition active:scale-95 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.172c-1.636 0-3.21-.424-4.606-1.229l-.33-.19-3.418.896.913-3.333-.209-.332a9.71 9.71 0 0 1-1.487-5.21c0-5.36 4.364-9.72 9.723-9.72 2.597 0 5.038 1.01 6.874 2.847 1.835 1.836 2.847 4.276 2.847 6.874 0 5.36-4.364 9.72-9.722 9.72h-.001l.001-.003zm0-17.771c-4.444 0-8.06 3.616-8.06 8.06 0 1.42.368 2.805 1.066 4.02l.142.247-.63 2.302 2.357-.618.239.141c1.171.69 2.5 1.053 3.864 1.053h.001c4.443 0 8.058-3.616 8.058-8.06 0-2.152-.838-4.175-2.36-5.697a8.04 8.04 0 0 0-5.694-2.365l.001-.002zm4.417 10.963c-.242-.121-1.433-.707-1.654-.789-.221-.082-.382-.121-.543.121-.161.242-.624.789-.765.95-.141.161-.282.182-.524.06-1.124-.564-2.128-1.196-2.946-2.45-.098-.15-.011-.235.048-.295.054-.055.121-.141.182-.212.06-.07.08-.121.121-.202.04-.08.02-.151-.01-.212-.03-.06-.543-1.312-.744-1.796-.195-.47-.394-.407-.543-.414-.141-.008-.302-.008-.463-.008-.161 0-.423.06-.644.302-.221.242-.845.828-.845 2.019s.865 2.342.986 2.503c.121.161 1.708 2.605 4.137 3.652 1.488.643 2.115.688 2.915.58 1.011-.137 2.378-.971 2.713-1.91.336-.939.336-1.745.236-1.91-.1-.165-.362-.266-.604-.387l.001-.002z"/></svg>
                    Share to WhatsApp
                </a>
                <button @click="showSuccess = false; itemName = ''; price = '';" class="w-full bg-white border border-gray-300 text-gray-700 font-bold h-12 rounded-xl shadow-sm hover:bg-gray-50 transition">
                    Create Another Link
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLinkForm', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            showSuccess: false,
            copied: false,

            get isReady() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                if (this.isReady) {
                    // Simulate API call to generate link
                    setTimeout(() => {
                        this.showSuccess = true;
                        this.copied = false;
                    }, 400);
                }
            },

            copyLink() {
                navigator.clipboard.writeText('https://shopsyn.ch/p/xyz123').then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            }
        }))
    })
</script>
@endsection
