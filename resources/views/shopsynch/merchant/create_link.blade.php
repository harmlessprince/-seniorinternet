@extends('shopsynch.layout')

@section('content')
<div x-data="createLink()" class="flex-grow flex flex-col relative h-screen">
    <!-- Header -->
    <div class="flex items-center p-4 border-b border-gray-100 sticky top-0 bg-white z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-800">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold ml-2">Create Link</h1>
    </div>

    <!-- Main Form -->
    <div class="flex-grow overflow-y-auto p-6 pb-32">
        <div class="space-y-6">

            <!-- Type Selector -->
            <div class="bg-gray-100 p-1 rounded-xl flex">
                <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-bold text-black': linkType === 'single', 'text-gray-500 font-medium': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Single-Use Invoice</button>
                <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-bold text-black': linkType === 'reusable', 'text-gray-500 font-medium': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Reusable Link</button>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 text-lg">₦</span>
                    </div>
                    <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <!-- Quantity -->
            <div x-show="linkType === 'single'" x-transition>
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-32">
                    <button @click="if(quantity > 1) quantity--" class="w-10 h-12 bg-gray-50 text-gray-600 hover:bg-gray-100 flex items-center justify-center font-bold text-xl">-</button>
                    <input type="number" x-model="quantity" class="w-full h-12 text-center text-lg font-semibold outline-none border-x border-gray-300" readonly>
                    <button @click="quantity++" class="w-10 h-12 bg-gray-50 text-gray-600 hover:bg-gray-100 flex items-center justify-center font-bold text-xl">+</button>
                </div>
            </div>

            <!-- Image Upload (Mock) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <button class="w-full border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition-colors">
                    <i class="fa-solid fa-cloud-arrow-up text-2xl mb-2"></i>
                    <span class="text-sm font-medium">Tap to upload from gallery</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Button -->
    <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button @click="generateLink()" :disabled="!isFormValid || isLoading" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center disabled:opacity-50 transition-opacity">
            <span x-show="!isLoading">Generate Link</span>
            <i x-show="isLoading" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center bg-black bg-opacity-50" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-2xl p-6 shadow-2xl transform transition-all" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4 sm:scale-95" x-transition:enter-end="translate-y-0 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 sm:scale-100" x-transition:leave-end="translate-y-full sm:translate-y-4 sm:scale-95" @click.away="showSuccess = false">

            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
            </div>

            <h3 class="text-2xl font-bold text-center text-gray-800 mb-2">Link Generated!</h3>
            <p class="text-center text-gray-500 mb-6 text-sm">Your payment link is ready to be shared with your customer.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-medium truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink()" class="text-blue-600 font-bold px-3 py-1 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600"><i class="fa-solid fa-check"></i></span>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Please pay for ' + itemName + ' using this link: ' + generatedUrl)" target="_blank" class="w-full bg-[#25D366] text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center space-x-2 shadow-lg hover:bg-[#1ebd5a] transition-colors">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                    <span>Share to WhatsApp</span>
                </a>

                <button @click="window.location.href='{{ route('shopsynch.dashboard') }}'" class="w-full bg-white text-gray-700 border border-gray-300 font-bold text-lg py-3 rounded-xl hover:bg-gray-50 transition-colors">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('createLink', () => ({
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            isLoading: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.price > 0;
            },

            generateLink() {
                if (!this.isFormValid) return;

                this.isLoading = true;

                // Simulate API call
                setTimeout(() => {
                    this.isLoading = false;
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `${window.location.origin}/shopsynch/p/${randomId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            }
        }))
    })
</script>
@endsection