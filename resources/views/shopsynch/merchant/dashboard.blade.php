@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div x-data="dashboardData()" class="flex flex-col h-full bg-gray-50 pb-20">
    <!-- Header -->
    <header class="bg-green-600 text-white p-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-4">
            <div>
                <p class="text-green-100 text-sm">Hello,</p>
                <h1 class="text-xl font-bold">Jane Doe Enterprises</h1>
            </div>
            <a href="/shopsynch/merchant/settings" class="bg-green-500 bg-opacity-30 p-2 rounded-full w-10 h-10 flex items-center justify-center">
                <i class="fas fa-cog"></i>
            </a>
        </div>
        <div class="bg-white bg-opacity-20 rounded-xl p-4">
            <p class="text-green-100 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold">₦45,000</h2>
        </div>
    </header>

    <!-- Main Content (Orders Summary) -->
    <main class="flex-grow p-6 overflow-y-auto no-scrollbar">
        <div class="flex justify-between items-end mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Orders</h3>
            <a href="/shopsynch/merchant/orders" class="text-green-600 text-sm font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Mock Order Card -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 text-blue-600 w-10 h-10 rounded-full flex justify-center items-center font-bold">
                        SO
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</h4>
                        <p class="text-xs text-gray-500">Samuel O. • 10 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦25,000</p>
                    <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-medium">Pending</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-purple-100 text-purple-600 w-10 h-10 rounded-full flex justify-center items-center font-bold">
                        MA
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-800 text-sm">G-Shock Watch Black</h4>
                        <p class="text-xs text-gray-500">Mary A. • 2 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦20,000</p>
                    <span class="text-[10px] bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Shipped</span>
                </div>
            </div>
        </div>
    </main>

    <!-- FAB for Creating Link -->
    <div class="absolute bottom-6 right-6 z-10">
        <button @click="showForm = true" class="bg-green-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-2xl hover:bg-green-700 transition-transform transform hover:scale-105">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Create Link Slide-up Drawer/Modal -->
    <div x-show="showForm" style="display: none;" class="fixed inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="showForm = false" x-transition.opacity></div>

        <!-- Drawer Content -->
        <div class="bg-white w-full max-w-md mx-auto rounded-t-3xl p-6 relative z-10 max-h-[90vh] flex flex-col"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Create Payment Link</h2>
                <button @click="showForm = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="overflow-y-auto no-scrollbar flex-grow space-y-5 pb-4">
                <!-- Link Type Toggle -->
                <div class="bg-gray-100 p-1 rounded-lg flex text-sm font-medium">
                    <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow text-green-700' : 'text-gray-500'" class="flex-1 py-2 rounded-md transition-all">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow text-green-700' : 'text-gray-500'" class="flex-1 py-2 rounded-md transition-all">Reusable Product Link</button>
                </div>

                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border">
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 font-bold">₦</div>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 pl-10 pr-4 bg-gray-50 border">
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span x-show="linkType === 'reusable'" class="text-gray-400 text-xs font-normal">(Stock available)</span></label>
                    <div class="flex items-center border border-gray-300 rounded-lg bg-gray-50 w-32">
                        <button @click="if(quantity > 1) quantity--" class="px-4 py-3 text-gray-600 hover:text-green-600"><i class="fas fa-minus text-xs"></i></button>
                        <input type="text" x-model="quantity" readonly class="w-full text-center bg-transparent border-none focus:ring-0 font-bold p-0">
                        <button @click="quantity++" class="px-4 py-3 text-gray-600 hover:text-green-600"><i class="fas fa-plus text-xs"></i></button>
                    </div>
                </div>

                <!-- Add Image Mock -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                    <button class="w-full border-2 border-dashed border-gray-300 rounded-lg py-4 flex flex-col items-center justify-center text-gray-500 hover:bg-gray-50 transition-colors">
                        <i class="fas fa-camera text-xl mb-2"></i>
                        <span class="text-sm">Tap to upload from gallery</span>
                    </button>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 mt-auto">
                <button @click="generateLink" :disabled="!isFormValid" :class="isFormValid ? 'bg-green-600 hover:bg-green-700 text-white' : 'bg-gray-300 text-gray-500 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg shadow-md transition-colors flex justify-center items-center">
                    <span x-show="!generating">Generate Link</span>
                    <i x-show="!generating" class="fas fa-bolt ml-2 text-yellow-300"></i>
                    <i x-show="generating" class="fas fa-circle-notch fa-spin"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccess" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black bg-opacity-60" @click="resetForm"></div>
        <div class="bg-white w-full max-w-sm rounded-2xl p-6 relative z-10 shadow-2xl text-center"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform scale-90"
             x-transition:enter-end="opacity-100 transform scale-100">

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-3xl text-green-600"></i>
            </div>

            <h2 class="text-xl font-bold text-gray-900 mb-2">Link Ready!</h2>
            <p class="text-gray-500 text-sm mb-6">Your payment link has been generated successfully.</p>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 mb-6 flex items-center justify-between">
                <span class="text-green-700 font-mono text-sm truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-gray-500 hover:text-gray-800 px-2 py-1 relative">
                    <i class="far fa-copy" x-show="!copied"></i>
                    <i class="fas fa-check text-green-500" x-show="copied"></i>
                </button>
            </div>

            <div class="space-y-3">
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Please pay using this link: ' + generatedLink)" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white py-3 rounded-xl font-bold flex justify-center items-center shadow-md">
                    <i class="fab fa-whatsapp text-xl mr-2"></i>
                    Share directly to WhatsApp
                </a>
                <button @click="resetForm" class="w-full py-3 text-gray-500 font-medium hover:text-gray-700">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function dashboardData() {
        return {
            showForm: false,
            showSuccess: false,
            generating: false,
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            generatedLink: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.price > 0 && this.quantity > 0;
            },

            generateLink() {
                if (!this.isFormValid) return;

                this.generating = true;

                // Mock API delay
                setTimeout(() => {
                    this.generating = false;
                    this.showForm = false;
                    this.generatedLink = 'https://shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                    this.showSuccess = true;
                }, 1000);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },

            resetForm() {
                this.showSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
                this.linkType = 'single';
            }
        }
    }
</script>
@endsection
