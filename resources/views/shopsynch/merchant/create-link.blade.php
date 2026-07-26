@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('content')
<div x-data="createLink()" class="flex-grow flex flex-col bg-gray-50 h-screen overflow-hidden">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center space-x-4 z-10 sticky top-0 shrink-0">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-900">Create Payment Link</h1>
    </div>

    <!-- Form Area (Scrollable) -->
    <div class="flex-grow overflow-y-auto p-6 pb-32">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-6">

            <!-- Link Type Toggle -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Type</label>
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button
                        @click="type = 'single'"
                        :class="type === 'single' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                        class="flex-1 py-2 text-sm rounded-md transition-all">
                        Single Invoice
                    </button>
                    <button
                        @click="type = 'reusable'"
                        :class="type === 'reusable' ? 'bg-white shadow-sm text-gray-900 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                        class="flex-1 py-2 text-sm rounded-md transition-all">
                        Reusable Link
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-2" x-show="type === 'single'">Best for sending a specific bill to one customer in DM.</p>
                <p class="text-xs text-gray-500 mt-2" x-show="type === 'reusable'" style="display: none;">Best for putting in your Instagram bio or sending to many people.</p>
            </div>

            <!-- Item Details -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. Nike AirForce 1 - Size 42" class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 font-semibold">₦</span>
                        <input type="number" x-model="price" placeholder="0.00" class="block w-full rounded-lg border border-gray-300 bg-white py-3 pl-8 pr-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary text-lg font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity</label>
                    <input type="number" x-model="quantity" placeholder="1" class="block w-full rounded-lg border border-gray-300 bg-white py-3 px-4 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                </div>
            </div>

            <!-- Image Upload (Mock) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="mt-1 flex justify-center rounded-xl border border-dashed border-gray-300 px-6 py-8 hover:bg-gray-50 transition-colors cursor-pointer">
                    <div class="text-center">
                        <i class="fas fa-image text-gray-400 text-3xl mb-2"></i>
                        <div class="mt-2 flex text-sm leading-6 text-gray-600 justify-center">
                            <span class="font-semibold text-primary">Upload a file</span>
                            <p class="pl-1">or take a photo</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Fixed Bottom Button Area -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-6 z-20">
        <button
            @click="generateLink"
            :disabled="!isReady || loading"
            :class="(!isReady || loading) ? 'bg-gray-300 cursor-not-allowed' : 'bg-primary hover:bg-emerald-600 shadow-md active:scale-95'"
            class="w-full text-white font-bold py-4 rounded-xl text-lg transition-all flex justify-center items-center">
            <span x-show="!loading">Generate Link</span>
            <span x-show="loading" style="display: none;"><i class="fas fa-spinner fa-spin mr-2"></i> Creating...</span>
        </button>
    </div>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black/50" style="display: none;">
        <div
            @click.away="showSuccess = false"
            x-show="showSuccess"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4"
            class="bg-white w-full max-w-md rounded-t-3xl sm:rounded-xl p-6 shadow-2xl relative flex flex-col max-h-[90vh]">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-2xl text-primary"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900">Link Created!</h2>
                <p class="text-gray-500 mt-1 text-sm">Your payment link is ready to share.</p>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex items-center justify-between mb-6">
                <span class="text-gray-800 font-mono text-sm truncate mr-4" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-primary hover:text-emerald-700 font-semibold p-2 bg-emerald-50 rounded-lg">
                    <span x-show="!copied"><i class="far fa-copy"></i></span>
                    <span x-show="copied" style="display: none;"><i class="fas fa-check"></i></span>
                </button>
            </div>

            <div class="space-y-3">
                <button class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 rounded-xl text-lg flex justify-center items-center space-x-2 transition-colors">
                    <i class="fab fa-whatsapp text-xl"></i>
                    <span>Share to WhatsApp</span>
                </button>
                <button @click="showSuccess = false; resetForm()" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-4 rounded-xl text-lg hover:bg-gray-50 transition-colors">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function createLink() {
        return {
            type: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            loading: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            get isReady() {
                return this.itemName.trim() !== '' && this.price > 0 && this.quantity > 0;
            },

            generateLink() {
                if (!this.isReady) return;
                this.loading = true;

                // Simulate API Call
                setTimeout(() => {
                    this.loading = false;
                    const randomId = Math.random().toString(36).substring(2, 8);
                    // Use standard window location origin for base URL in a real app, hardcoded here for MVP
                    this.generatedUrl = window.location.origin + '/shopsynch/p/' + randomId;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                });
            },

            resetForm() {
               this.itemName = '';
               this.price = '';
               this.quantity = 1;
            }
        }
    }
</script>
@endsection
