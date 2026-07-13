@extends('shopsynch.layouts.app')

@section('content')
<div x-data="createLink()" class="flex-grow flex flex-col p-6 pt-10 overflow-y-auto hide-scrollbar relative pb-20">
    <div class="flex items-center space-x-4 mb-8">
        <a href="{{ route('shopsynch.dashboard') }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm text-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Create Link</h1>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 mb-6 space-y-6">
        <!-- Link Type Toggle -->
        <div class="bg-gray-100 p-1 rounded-lg flex text-sm font-medium">
            <button @click="type = 'single'" :class="type === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-md transition-all">Single Invoice</button>
            <button @click="type = 'reusable'" :class="type === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 rounded-md transition-all">Reusable Link</button>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Price (₦)</label>
            <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border font-mono text-lg">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Quantity Available</label>
            <input type="number" x-model="quantity" :disabled="type === 'single'" :class="type === 'single' ? 'bg-gray-200 cursor-not-allowed' : 'bg-gray-50'" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 border">
            <p x-show="type === 'single'" class="text-xs text-gray-500 mt-1">Single invoices are limited to 1 quantity.</p>
        </div>

        <!-- Optional Image -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Add Image <span class="text-gray-400 font-normal">(Optional)</span></label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 bg-gray-50">
                <i class="fa-solid fa-cloud-arrow-up text-2xl mb-2"></i>
                <p class="text-sm">Tap to upload photo</p>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <button @click="generateLink()" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center mt-auto">
        <span x-show="!loading">Generate Link</span>
        <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
    </button>

    <!-- Success Modal Overlay -->
    <div x-show="showSuccess" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl w-full max-w-sm p-6 text-center transform transition-all" @click.away="showSuccess = false">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                <i class="fa-solid fa-check text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-2">Link Ready!</h2>
            <p class="text-gray-500 text-sm mb-6">Your payment link has been generated and is ready to share.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6 flex items-center justify-between">
                <span class="font-mono text-sm text-blue-600 truncate mr-3" x-text="generatedUrl"></span>
                <button @click="copyLink()" class="text-gray-500 hover:text-gray-900 transition-colors">
                    <i :class="copied ? 'fa-solid fa-check text-green-500' : 'fa-regular fa-copy'"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Pay for ' + itemName + ' here: ' + generatedUrl)" target="_blank" class="w-full bg-[#25D366] text-white font-semibold py-3 rounded-xl shadow flex justify-center items-center space-x-2">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Share to WhatsApp</span>
                </a>
                <button @click="closeModal()" class="w-full bg-white text-gray-700 font-semibold py-3 rounded-xl border border-gray-200">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function createLink() {
        return {
            type: 'single', // single or reusable
            itemName: '',
            price: '',
            quantity: 1,
            loading: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            init() {
                this.$watch('type', value => {
                    if (value === 'single') this.quantity = 1;
                });
            },

            generateLink() {
                if (!this.itemName || !this.price) return;
                this.loading = true;

                // Simulate API call
                setTimeout(() => {
                    this.loading = false;
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `https://shopsyn.ch/p/${randomId}`;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => this.copied = false, 2000);
                });
            },

            closeModal() {
                this.showSuccess = false;
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }
    }
</script>
@endsection
