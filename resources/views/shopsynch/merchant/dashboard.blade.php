@extends('shopsynch.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-6" x-data="dashboardFlow()">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hello, Chukwuemeka</h1>
            <p class="text-sm text-gray-500">Here's your business summary</p>
        </div>
        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
            CV
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-100">
            <p class="text-xs text-blue-600 font-semibold uppercase">Total Sales</p>
            <h2 class="text-xl font-bold text-gray-900 mt-1">₦450,000</h2>
        </div>
        <div class="bg-green-50 rounded-xl p-4 border border-green-100">
            <p class="text-xs text-green-600 font-semibold uppercase">New Orders</p>
            <h2 class="text-xl font-bold text-gray-900 mt-1">12</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Recent Transactions</h2>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-box text-gray-500"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Ngozi A. • 2 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦45,000</p>
                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Paid</span>
                </div>
            </div>

            <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-box text-gray-500"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">iPhone 13 Pro Case</p>
                        <p class="text-xs text-gray-500">Tunde B. • 5 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦5,500</p>
                    <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Paid</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button @click="showDrawer = true" class="absolute bottom-24 right-6 w-14 h-14 bg-black text-white rounded-full shadow-lg flex items-center justify-center text-2xl hover:bg-gray-800 transition transform active:scale-95 z-40">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Create Link Drawer -->
    <div x-show="showDrawer" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="showDrawer" x-transition.opacity @click="showDrawer = false" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Drawer Content -->
        <div x-show="showDrawer"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="bg-white rounded-t-2xl p-6 relative z-10 max-h-[90vh] overflow-y-auto w-full max-w-md mx-auto">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-5"></div>

            <h2 class="text-xl font-bold text-gray-900 mb-6">Create Payment Link</h2>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                <div class="flex p-1 bg-gray-100 rounded-lg">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-medium rounded-md transition">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-medium rounded-md transition">Reusable Link</button>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm p-3 border focus:ring-blue-500 focus:border-blue-500 text-gray-900 text-lg font-bold">
            </div>

            <div class="mb-4" x-show="linkType === 'single'">
                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-32">
                    <button @click="if(qty > 1) qty--" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold">-</button>
                    <input type="number" x-model="qty" class="w-full text-center border-none p-2 focus:ring-0 text-gray-900 font-medium" readonly>
                    <button @click="qty++" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold">+</button>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50 cursor-pointer hover:bg-gray-100 transition">
                    <i class="fas fa-camera text-gray-400 text-2xl mb-2"></i>
                    <p class="text-sm text-gray-500">Tap to upload from gallery</p>
                </div>
            </div>

            <button @click="generateLink" :disabled="!itemName || !price" :class="{'opacity-50 cursor-not-allowed': !itemName || !price}" class="w-full bg-black text-white font-semibold rounded-lg p-4 shadow-md transition transform active:scale-95 flex justify-center items-center">
                <span x-show="!generating">Generate Link</span>
                <i x-show="generating" class="fas fa-spinner fa-spin"></i>
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" style="display: none;" class="absolute inset-0 z-[60] flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-70"></div>

        <!-- Modal Content -->
        <div class="bg-white rounded-2xl p-6 w-full max-w-sm relative z-10 text-center shadow-2xl transform transition-all">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-500 text-2xl"></i>
            </div>

            <h3 class="text-lg font-bold text-gray-900 mb-1">Link Generated!</h3>
            <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared.</p>

            <div class="bg-gray-100 p-3 rounded-lg mb-6 flex items-center justify-between border border-gray-200">
                <span class="text-sm text-gray-700 font-medium truncate mr-2" x-text="generatedUrl"></span>
                <button @click="copyLink" class="text-blue-600 p-2 hover:bg-blue-50 rounded transition">
                    <i class="fas fa-copy" x-show="!copied"></i>
                    <i class="fas fa-check text-green-500" x-show="copied"></i>
                </button>
            </div>

            <button @click="shareWhatsApp" class="w-full bg-[#25D366] text-white font-semibold rounded-lg p-3 mb-3 shadow-md transition flex items-center justify-center">
                <i class="fab fa-whatsapp text-lg mr-2"></i> Share to WhatsApp
            </button>

            <button @click="closeSuccess" class="w-full bg-gray-100 text-gray-800 font-semibold rounded-lg p-3 transition">
                Done
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboardFlow', () => ({
            showDrawer: false,
            linkType: 'single',
            itemName: '',
            price: '',
            qty: 1,
            generating: false,
            showSuccess: false,
            generatedUrl: '',
            copied: false,

            generateLink() {
                if (this.itemName && this.price) {
                    this.generating = true;
                    // Mock API call
                    setTimeout(() => {
                        this.generating = false;
                        this.showDrawer = false;
                        this.generatedUrl = 'https://shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                        this.showSuccess = true;

                        // Reset form
                        this.itemName = '';
                        this.price = '';
                        this.qty = 1;
                    }, 800);
                }
            },

            copyLink() {
                // Mock copy
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            },

            shareWhatsApp() {
                const text = encodeURIComponent(`Hi, here is the link to pay for your order:\n${this.generatedUrl}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
            },

            closeSuccess() {
                this.showSuccess = false;
                this.copied = false;
            }
        }))
    });
</script>
@endsection

@section('navigation')
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-30 pb-safe">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-black">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-cog text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection