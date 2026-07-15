@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-20 relative" x-data="dashboardData()">

    <!-- Top Bar -->
    <div class="bg-white p-4 shadow-sm flex justify-between items-center z-10 sticky top-0">
        <div>
            <h1 class="text-xl font-bold text-gray-900">ShopSynch</h1>
            <p class="text-xs text-gray-500">Welcome back, XYZ Enterprise</p>
        </div>
        <div class="bg-gray-100 rounded-full h-10 w-10 flex items-center justify-center text-gray-600">
            <i class="fa-solid fa-user"></i>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="p-4 grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Earnings</p>
            <p class="text-lg font-bold text-gray-900">₦145,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Pending Orders</p>
            <p class="text-lg font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Recent Orders Preview -->
    <div class="p-4 flex-grow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="text-sm text-green-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Mock Order 1 -->
            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded text-green-600">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Oluwaseun B. • 2 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">₦45,000</p>
                    <span class="text-[10px] bg-yellow-100 text-yellow-800 px-2 py-1 rounded font-medium">Pending</span>
                </div>
            </div>

            <!-- Mock Order 2 -->
            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded text-green-600">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">Vintage Shirt</p>
                        <p class="text-xs text-gray-500">Chioma A. • 5 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-gray-900">₦12,500</p>
                    <span class="text-[10px] bg-green-100 text-green-800 px-2 py-1 rounded font-medium">Shipped</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (Create Link) -->
    <div class="absolute bottom-24 right-6 z-20">
        <button @click="openCreateModal = true" class="bg-green-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:bg-green-700 active:scale-95 transition-transform focus:outline-none">
            <i class="fa-solid fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around p-3 pb-safe z-10 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <a href="{{ route('shopsynch.merchant.dashboard.index') }}" class="flex flex-col items-center text-green-600">
            <i class="fa-solid fa-house mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders.index') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-clipboard-list mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-gear mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Create Link Modal Drawer -->
    <div x-show="openCreateModal" class="absolute inset-0 z-50 flex flex-col justify-end" style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black bg-opacity-50" @click="openCreateModal = false" x-show="openCreateModal" x-transition.opacity></div>

        <!-- Drawer Content -->
        <div class="bg-white w-full rounded-t-3xl relative flex flex-col max-h-[90%] overflow-y-auto" x-show="openCreateModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-y-full" x-transition:enter-end="transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="transform translate-y-0" x-transition:leave-end="transform translate-y-full">

            <div class="p-4 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white z-10 rounded-t-3xl">
                <h3 class="text-lg font-bold text-gray-900">Create Payment Link</h3>
                <button @click="openCreateModal = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="p-6 space-y-5 flex-grow" x-show="!linkGenerated">
                <!-- Link Type Toggle -->
                <div class="bg-gray-100 p-1 rounded-lg flex space-x-1">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Reusable Product</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" x-model="itemPrice" placeholder="0.00" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                </div>

                <div x-show="linkType === 'single'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" x-model="itemQuantity" min="1" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm p-3 border bg-gray-50">
                </div>

                <!-- Mock Image Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md bg-gray-50">
                        <div class="space-y-1 text-center">
                            <i class="fa-regular fa-image text-3xl text-gray-400"></i>
                            <div class="flex text-sm text-gray-600 justify-center">
                                <span class="relative cursor-pointer bg-white rounded-md font-medium text-green-600 hover:text-green-500 focus-within:outline-none px-2 py-1">
                                    <span>Upload a file</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <button
                    @click="generateLink()"
                    :disabled="!isFormValid"
                    class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-all duration-200 mt-4 flex justify-center items-center"
                    :class="{ 'bg-green-600 hover:bg-green-700': isFormValid, 'bg-gray-300 cursor-not-allowed': !isFormValid }"
                >
                    <span x-show="!isGenerating">Generate Link</span>
                    <span x-show="isGenerating" style="display: none;">
                        <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Creating...
                    </span>
                </button>
            </div>

            <!-- Success State -->
            <div class="p-8 text-center flex-grow flex flex-col justify-center items-center" x-show="linkGenerated" style="display: none;">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-4 mx-auto">
                    <i class="fa-solid fa-check text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
                <p class="text-sm text-gray-500 mb-6">Share this link with your customer.</p>

                <div class="w-full p-4 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-between mb-6">
                    <span class="text-sm font-medium text-gray-800 truncate mr-2" x-text="generatedUrl"></span>
                    <button @click="copyLink()" class="text-green-600 font-bold focus:outline-none">
                        <span x-show="!copied"><i class="fa-regular fa-copy"></i> Copy</span>
                        <span x-show="copied" class="text-green-800"><i class="fa-solid fa-check"></i> Copied</span>
                    </button>
                </div>

                <a :href="'https://wa.me/?text=Hi! Please pay for your order using this secure link: ' + generatedUrl" target="_blank" class="w-full py-4 rounded-xl font-bold text-white bg-[#25D366] hover:bg-[#128C7E] shadow-lg transition-all duration-200 flex justify-center items-center mb-3">
                    <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                </a>

                <button @click="resetForm()" class="text-sm text-gray-500 font-medium mt-4">Create another link</button>
            </div>

        </div>
    </div>
</div>

<script>
    function dashboardData() {
        return {
            openCreateModal: false,
            linkType: 'single',
            itemName: '',
            itemPrice: '',
            itemQuantity: 1,
            isGenerating: false,
            linkGenerated: false,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.itemPrice > 0;
            },

            generateLink() {
                if (!this.isFormValid) return;

                this.isGenerating = true;

                // Mock API call
                setTimeout(() => {
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedUrl = `${window.location.origin}/shopsynch/p/${randomId}`;
                    this.isGenerating = false;
                    this.linkGenerated = true;
                }, 1000);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl).then(() => {
                    this.copied = true;
                    setTimeout(() => {
                        this.copied = false;
                    }, 2000);
                });
            },

            resetForm() {
                this.itemName = '';
                this.itemPrice = '';
                this.itemQuantity = 1;
                this.linkGenerated = false;
                this.generatedUrl = '';
                this.copied = false;
                this.linkType = 'single';
            }
        }
    }
</script>
@endsection