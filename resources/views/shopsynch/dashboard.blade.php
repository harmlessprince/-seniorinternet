@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<div x-data="dashboard()" class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="bg-blue-600 text-white px-6 py-8 rounded-b-[2rem] shadow-md relative">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-blue-100 text-sm">Welcome back,</p>
                <h1 class="text-xl font-bold">Ade's Kicks</h1>
            </div>
            <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center">
                <i class="fas fa-bell"></i>
            </div>
        </div>
        <div>
            <p class="text-blue-100 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold tracking-tight">₦45,000</h2>
        </div>
    </header>

    <!-- Content -->
    <div class="px-6 py-6 flex-1">
        <div class="flex justify-between items-end mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">See all</a>
        </div>

        <!-- Empty State / Recent List -->
        <div class="space-y-3">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-shoe-prints text-gray-500"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-800">AirForce 1 - Size 42</h4>
                    <p class="text-xs text-gray-500">Ngozi A. • 2 mins ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                    <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-bold">PENDING</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-tshirt text-gray-500"></i>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-800">Vintage Tee</h4>
                    <p class="text-xs text-gray-500">Bayo O. • 1 hr ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦20,000</p>
                    <span class="text-[10px] bg-green-100 text-green-800 px-2 py-1 rounded font-bold">SHIPPED</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB for Create Link -->
    <button @click="showModal = true" class="absolute bottom-24 right-6 w-14 h-14 bg-gray-900 text-white rounded-full shadow-xl flex items-center justify-center hover:bg-black transition-transform hover:scale-105 z-30">
        <i class="fas fa-plus text-xl"></i>
    </button>

    <!-- Create Link Modal Drawer -->
    <div x-show="showModal" class="absolute inset-0 z-50 flex flex-col justify-end" x-cloak>
        <!-- Backdrop -->
        <div x-show="showModal" x-transition.opacity @click="showModal = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <!-- Drawer Content -->
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="relative bg-white w-full rounded-t-3xl shadow-2xl flex flex-col max-h-[90vh]">

            <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-white rounded-t-3xl sticky top-0 z-10">
                <h3 class="text-lg font-bold text-gray-900">Create Quick Link</h3>
                <button @click="showModal = false" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto no-scrollbar pb-10">
                <div class="flex p-1 bg-gray-100 rounded-lg mb-6">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-bold text-gray-900': linkType === 'single', 'text-gray-500 font-medium': linkType !== 'single'}" class="flex-1 py-2 text-sm rounded-md transition-all">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-bold text-gray-900': linkType === 'reusable', 'text-gray-500 font-medium': linkType !== 'reusable'}" class="flex-1 py-2 text-sm rounded-md transition-all">Reusable Product</button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 text-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900 font-bold text-xl tracking-wider">
                    </div>

                    <div x-show="linkType === 'reusable'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Quantity (Optional)</label>
                        <input type="number" x-model="quantity" placeholder="Unlimited" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 p-3 bg-gray-50 border text-gray-900">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Add Image (Optional)</label>
                        <button class="w-full border-2 border-dashed border-gray-300 rounded-lg p-6 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 hover:border-blue-400 transition-colors">
                            <i class="fas fa-cloud-upload-alt text-2xl mb-2"></i>
                            <span class="text-sm font-medium">Tap to upload from gallery</span>
                        </button>
                    </div>

                    <button @click="generateLink" :disabled="!itemName || !price" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 mt-2 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                        <i x-show="isGenerating" class="fas fa-spinner fa-spin"></i>
                        <span>Generate Link</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" class="absolute inset-0 z-50 flex items-center justify-center p-6" x-cloak>
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" @click="showSuccess = false"></div>
        <div x-show="showSuccess" x-transition.scale class="relative bg-white w-full rounded-2xl shadow-2xl p-6 text-center">
            <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                <i class="fas fa-check"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-1">Link Generated!</h3>
            <p class="text-sm text-gray-500 mb-6">Share this link with your customer.</p>

            <div class="bg-gray-100 rounded-lg p-4 mb-6 flex items-center justify-between border border-gray-200">
                <span class="text-gray-800 font-medium truncate flex-1 text-left mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-blue-600 w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center flex-shrink-0 transition-colors" :class="{'bg-green-100 text-green-600': copied}">
                    <i class="fas" :class="copied ? 'fa-check' : 'fa-copy'"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=Hi! You can pay for ' + encodeURIComponent(itemName) + ' here: ' + encodeURIComponent(generatedUrl)" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-3 px-4 rounded-xl shadow-md flex items-center justify-center gap-2 transition duration-200">
                    <i class="fab fa-whatsapp text-lg"></i> Share directly to WhatsApp
                </a>
                <button @click="showSuccess = false; showModal = false" class="w-full bg-transparent text-gray-500 font-medium py-3 rounded-xl hover:bg-gray-50 transition duration-200">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('dashboard', () => ({
        showModal: false,
        showSuccess: false,
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: '',
        isGenerating: false,
        generatedUrl: '',
        copied: false,

        generateLink() {
            if(!this.itemName || !this.price) return;

            this.isGenerating = true;
            // Mock network request
            setTimeout(() => {
                this.isGenerating = false;
                const randomCode = Math.random().toString(36).substring(2, 8);
                // Create absolute URL based on the current origin
                this.generatedUrl = window.location.origin + "/shopsynch/p/" + randomCode;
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
