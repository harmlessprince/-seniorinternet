@extends('shopsynch.layouts.app')

@section('title', 'Create Quick Link')

@section('content')
    <!-- Header -->
    <header class="bg-white p-4 border-b border-gray-200 flex justify-between items-center z-10 relative shadow-sm">
        <a href="/shopsynch" class="text-gray-500 hover:text-gray-800">
            <i class="fas fa-times"></i>
        </a>
        <h1 class="text-lg font-bold">Create Link</h1>
        <div class="w-6"></div> <!-- Spacer -->
    </header>

    <!-- Main Content -->
    <main class="flex-grow overflow-y-auto bg-gray-50 p-4" x-data="createLink()">

        <form @submit.prevent="generateLink" class="space-y-5">

            <!-- Link Type Selector -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Type</label>
                <div class="flex bg-gray-200 rounded-lg p-1">
                    <button type="button"
                            @click="linkType = 'invoice'"
                            :class="linkType === 'invoice' ? 'bg-white shadow-sm text-blue-600 font-bold' : 'text-gray-500'"
                            class="flex-1 py-2 text-sm rounded-md transition text-center">
                        Single-Use Invoice
                    </button>
                    <button type="button"
                            @click="linkType = 'product'"
                            :class="linkType === 'product' ? 'bg-white shadow-sm text-blue-600 font-bold' : 'text-gray-500'"
                            class="flex-1 py-2 text-sm rounded-md transition text-center">
                        Reusable Product
                    </button>
                </div>
            </div>

            <!-- Add Image -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Product Image <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 flex flex-col items-center justify-center bg-white cursor-pointer hover:bg-gray-50 transition">
                    <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-2">
                        <i class="fas fa-camera text-xl"></i>
                    </div>
                    <span class="text-sm font-medium text-gray-600">Tap to upload photo</span>
                </div>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg font-medium">
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Price</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-bold text-lg">₦</span>
                    </div>
                    <input type="text" x-model="price" placeholder="0.00" inputmode="numeric" required class="w-full pl-8 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg font-bold">
                </div>
            </div>

            <!-- Quantity (Only for Reusable Product) -->
            <div x-show="linkType === 'product'" x-transition>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Available Quantity <span class="text-xs font-normal text-gray-400">(Optional)</span></label>
                <input type="number" placeholder="Leave empty for unlimited" min="1" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Submit Button (Sticky Bottom in Mobile) -->
            <div class="pt-4 pb-8">
                <button type="submit" :disabled="!itemName || !price" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center gap-2 text-lg">
                    <span x-show="!isLoading">Generate Link</span>
                    <span x-show="isLoading"><i class="fas fa-circle-notch fa-spin"></i> Generating...</span>
                </button>
            </div>

        </form>

        <!-- Success Modal / Drawer -->
        <div x-show="showSuccess" class="absolute inset-0 bg-black bg-opacity-50 z-20 flex items-end justify-center" x-transition.opacity style="display: none;">
            <div class="bg-white w-full rounded-t-3xl p-6 pb-10" x-show="showSuccess" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full" x-transition:enter-end="transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-y-0" x-transition:leave-end="transform translate-y-full">

                <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

                <div class="text-center mb-6">
                    <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-check text-2xl"></i>
                    </div>
                    <h2 class="text-xl font-bold">Link Generated Successfully!</h2>
                    <p class="text-gray-500 text-sm mt-1">Your payment link is ready to be shared.</p>
                </div>

                <div class="bg-gray-100 p-4 rounded-xl flex items-center justify-between mb-6">
                    <span class="font-mono text-sm text-gray-700 truncate mr-3" x-text="generatedUrl"></span>
                    <button @click="copyLink" class="text-blue-600 font-bold px-3 py-1 bg-blue-50 rounded-lg hover:bg-blue-100 transition whitespace-nowrap text-sm">
                        <i class="fas fa-copy mr-1" x-show="!copied"></i>
                        <i class="fas fa-check text-green-600 mr-1" x-show="copied"></i>
                        <span x-text="copied ? 'Copied' : 'Copy'"></span>
                    </button>
                </div>

                <div class="space-y-3">
                    <a :href="'https://wa.me/?text=Hi! You can pay for ' + itemName + ' securely here: ' + generatedUrl" target="_blank" class="block w-full bg-[#25D366] text-white font-bold py-3 rounded-xl shadow-md hover:bg-green-600 transition text-center flex justify-center items-center gap-2">
                        <i class="fab fa-whatsapp text-xl"></i> Share directly to WhatsApp
                    </a>
                    <button @click="closeModal" class="block w-full bg-gray-100 text-gray-700 font-bold py-3 rounded-xl hover:bg-gray-200 transition text-center">
                        Done
                    </button>
                </div>
            </div>
        </div>

    </main>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('createLink', () => ({
                linkType: 'invoice',
                itemName: '',
                price: '',
                isLoading: false,
                showSuccess: false,
                generatedUrl: '',
                copied: false,

                generateLink() {
                    if (!this.itemName || !this.price) return;

                    this.isLoading = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isLoading = false;
                        const randomId = Math.random().toString(36).substring(2, 8);
                        this.generatedUrl = `shopsyn.ch/p/${randomId}`;
                        this.showSuccess = true;
                    }, 800);
                },

                copyLink() {
                    navigator.clipboard.writeText(this.generatedUrl);
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                },

                closeModal() {
                    this.showSuccess = false;
                    setTimeout(() => {
                        window.location.href = '/shopsynch';
                    }, 300);
                }
            }))
        })
    </script>
@endsection