@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<div x-data="dashboardFlow()" class="flex-grow flex flex-col bg-gray-50 pb-24 relative overflow-y-auto">

    <!-- Header -->
    <div class="bg-blue-600 text-white px-6 pt-12 pb-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-xl font-semibold opacity-90">Hello, Jules 👋</h1>
                <p class="text-3xl font-bold mt-1">₦145,500</p>
                <p class="text-sm opacity-80 mt-1">Total Sales</p>
            </div>
            <a href="{{ route('shopsynch.delivery_settings') }}" class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                <i class="fa-solid fa-gear"></i>
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 mt-6 flex-grow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Transactions</h2>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Just now • Chidi</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">+₦35,000</p>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">iPhone 13 Case</p>
                        <p class="text-xs text-gray-500">2 hours ago • Sarah</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">+₦5,500</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB for Create Link -->
    <button @click="openModal" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white font-bold px-8 py-4 rounded-full shadow-[0_8px_30px_rgb(37,99,235,0.4)] flex items-center space-x-3 hover:bg-blue-700 transition z-10 w-11/12 max-w-sm justify-center text-lg border-4 border-white">
        <i class="fa-solid fa-link"></i>
        <span>Create Payment Link</span>
    </button>

    <!-- Modal Drawer Backdrop -->
    <div x-show="isModalOpen" style="display: none;" class="absolute inset-0 bg-black/60 z-20" x-transition.opacity></div>

    <!-- Drawer: Create Link Form -->
    <div x-show="isModalOpen && !isSuccess"
         style="display: none;"
         @click.away="closeModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-full"
         x-transition:enter-end="transform translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform translate-y-0"
         x-transition:leave-end="transform translate-y-full"
         class="absolute bottom-0 left-0 w-full bg-white rounded-t-3xl shadow-2xl z-30 flex flex-col max-h-[90%]">

        <div class="p-6 overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">New Link</h2>
                <button @click="closeModal" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Link Type -->
            <div class="flex bg-gray-100 p-1 rounded-xl mb-6">
                <button @click="linkType = 'single'" :class="{'bg-white shadow text-gray-800': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Single-Use Invoice</button>
                <button @click="linkType = 'reusable'" :class="{'bg-white shadow text-gray-800': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm font-semibold transition">Reusable Product</button>
            </div>

            <div class="space-y-4">
                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-4 text-gray-500 font-bold">₦</span>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full p-4 pl-10 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 font-bold text-lg">
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" x-model="quantity" :disabled="linkType === 'single'" min="1" class="w-full p-4 border border-gray-300 rounded-xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition text-gray-800 disabled:opacity-50">
                    <p x-show="linkType === 'single'" class="text-xs text-gray-500 mt-1">Single-use links default to 1 quantity.</p>
                </div>

                <!-- Image Upload (Mock) -->
                <button class="w-full border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition">
                    <i class="fa-solid fa-image text-2xl mb-2 text-gray-400"></i>
                    <span class="text-sm font-medium">Add Product Image (Optional)</span>
                </button>

                <!-- Generate Button -->
                <button
                    @click="generateLink"
                    :disabled="!itemName || !price || isGenerating"
                    :class="{'opacity-50 cursor-not-allowed': !itemName || !price || isGenerating}"
                    class="w-full bg-blue-600 text-white font-bold text-lg py-4 rounded-xl shadow-lg mt-4 flex justify-center items-center">
                    <template x-if="!isGenerating">
                        <span>Generate Link</span>
                    </template>
                    <template x-if="isGenerating">
                        <span><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Generating...</span>
                    </template>
                </button>
            </div>
        </div>
    </div>

    <!-- Drawer: Success -->
    <div x-show="isSuccess"
         style="display: none;"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform translate-y-full"
         x-transition:enter-end="transform translate-y-0"
         class="absolute bottom-0 left-0 w-full bg-white rounded-t-3xl shadow-2xl z-40 p-8 text-center flex flex-col h-auto">

        <div class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-check text-4xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-2">Link Generated!</h2>
        <p class="text-gray-500 mb-6">Your payment link is ready to share.</p>

        <div class="bg-gray-100 p-4 rounded-xl flex items-center justify-between mb-8 border border-gray-200">
            <span class="text-gray-800 font-mono text-sm truncate mr-4">shopsyn.ch/p/xyz123</span>
            <button @click="copyLink" class="text-blue-600 font-bold px-3 py-1 bg-blue-50 rounded-lg">
                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
            </button>
        </div>

        <div class="space-y-3">
            <button class="w-full bg-green-500 text-white font-bold text-lg py-4 rounded-xl shadow flex items-center justify-center space-x-2 hover:bg-green-600 transition">
                <i class="fa-brands fa-whatsapp text-xl"></i>
                <span>Share to WhatsApp</span>
            </button>
            <button @click="closeModal" class="w-full bg-gray-100 text-gray-800 font-bold text-lg py-4 rounded-xl hover:bg-gray-200 transition">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardFlow', () => ({
            isModalOpen: false,
            isSuccess: false,
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            isGenerating: false,
            copied: false,

            init() {
                this.$watch('linkType', value => {
                    if (value === 'single') {
                        this.quantity = 1;
                    }
                })
            },

            openModal() {
                this.isModalOpen = true;
                this.isSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
                this.linkType = 'single';
            },

            closeModal() {
                this.isModalOpen = false;
                this.isSuccess = false;
            },

            generateLink() {
                this.isGenerating = true;
                setTimeout(() => {
                    this.isGenerating = false;
                    this.isSuccess = true;
                }, 1000);
            },

            copyLink() {
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }))
    })
</script>
@endsection