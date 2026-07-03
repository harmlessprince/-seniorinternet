@extends('shopsynch.layouts.mobile')

@section('header_title', 'Create Payment Link')

@section('header_actions')
<a href="{{ route('shopsynch.dashboard') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-times text-xl"></i>
</a>
@endsection

@section('content')
<div x-data="createLinkForm()" class="pb-6">

    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
        <!-- Link Type Toggle -->
        <div class="flex bg-gray-100 rounded-lg p-1 mb-6">
            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow text-blue-600 font-bold' : 'text-gray-600'" class="flex-1 py-2 rounded-md text-sm transition-all">Single-Use Invoice</button>
            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow text-blue-600 font-bold' : 'text-gray-600'" class="flex-1 py-2 rounded-md text-sm transition-all">Reusable Link</button>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Item Name</label>
            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Price</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500 sm:text-lg">₦</span>
                </div>
                <input type="number" x-model="price" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 pl-8 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
            </div>
        </div>

        <div class="mb-4" x-show="linkType === 'single'">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Quantity</label>
            <div class="flex items-center">
                <button @click="if(quantity > 1) quantity--" class="bg-gray-200 text-gray-700 h-10 w-10 rounded-l-lg flex items-center justify-center hover:bg-gray-300"><i class="fas fa-minus"></i></button>
                <input type="number" x-model="quantity" class="h-10 w-16 text-center border-y border-gray-300 focus:outline-none">
                <button @click="quantity++" class="bg-gray-200 text-gray-700 h-10 w-10 rounded-r-lg flex items-center justify-center hover:bg-gray-300"><i class="fas fa-plus"></i></button>
            </div>
        </div>

        <div class="mb-4" x-show="linkType === 'reusable'">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Stock (Optional)</label>
            <input type="number" placeholder="Unlimited" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Add Image -->
        <div class="mb-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Add Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 cursor-pointer transition-colors" @click="$refs.fileInput.click()">
                <i class="fas fa-image text-3xl text-gray-400 mb-2"></i>
                <p class="text-sm text-gray-500">Tap to upload product photo</p>
                <input type="file" x-ref="fileInput" class="hidden" accept="image/*">
            </div>
        </div>
    </div>

    <button @click="generateLink" :disabled="!itemName || !price" :class="(!itemName || !price) ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 shadow-lg'" class="w-full text-white font-bold py-4 rounded-xl transition-all">
        <span x-show="!isGenerating">Generate Link</span>
        <span x-show="isGenerating"><i class="fas fa-spinner fa-spin mr-2"></i> Generating...</span>
    </button>

    <!-- Success Modal/Drawer -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-end sm:items-center justify-center bg-black bg-opacity-50" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">

        <div class="bg-white w-full sm:w-11/12 sm:rounded-xl rounded-t-2xl p-6 transform transition-all" @click.away="showSuccess = false" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-full sm:translate-y-4" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full sm:translate-y-4">

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-800">Link Generated!</h3>
                <p class="text-gray-500 text-sm mt-1">Ready to share with your customer.</p>
            </div>

            <div class="bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6 border border-gray-200">
                <span class="text-gray-800 font-mono text-sm truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-blue-600 font-bold focus:outline-none">
                    <span x-show="!copied"><i class="far fa-copy mr-1"></i> Copy</span>
                    <span x-show="copied" class="text-green-600"><i class="fas fa-check mr-1"></i> Copied</span>
                </button>
            </div>

            <a :href="'https://wa.me/?text=Hi! You can pay for ' + itemName + ' using this link: ' + generatedLink" target="_blank" class="w-full block text-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl mb-3 shadow-md transition-colors">
                <i class="fab fa-whatsapp mr-2"></i> Share directly to WhatsApp
            </a>

            <button @click="closeSuccess" class="w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 rounded-xl transition-colors">
                Done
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
            isGenerating: false,
            showSuccess: false,
            generatedLink: '',
            copied: false,

            generateLink() {
                if (!this.itemName || !this.price) return;
                this.isGenerating = true;

                // Mock API call
                setTimeout(() => {
                    this.isGenerating = false;
                    const id = Math.random().toString(36).substring(2, 8);
                    this.generatedLink = '{{ url("/shopsynch/p/") }}/' + id;
                    this.showSuccess = true;
                }, 800);
            },

            copyLink() {
                // In a real app we'd use navigator.clipboard.writeText
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            },

            closeSuccess() {
                this.showSuccess = false;
                window.location.href = "{{ route('shopsynch.dashboard') }}";
            }
        }
    }
</script>
@endsection
