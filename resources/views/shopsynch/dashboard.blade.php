@extends('shopsynch.layout')

@section('header')
    <div class="flex-1 font-bold text-lg text-gray-800">
        Dashboard
    </div>
    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600">
        <i class="fas fa-user"></i>
    </div>
@endsection

@section('content')
<div class="p-4" x-data="dashboardData()">

    <!-- Balance Card -->
    <div class="bg-gray-900 text-white p-6 rounded-2xl shadow-lg mb-6">
        <p class="text-gray-300 text-sm">Available Balance</p>
        <h2 class="text-3xl font-bold mt-1">₦ 145,500.00</h2>
        <div class="mt-4 flex space-x-3">
            <button class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium transition">
                Withdraw
            </button>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="mb-4 flex justify-between items-end">
        <h3 class="font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ route('shopsynch.orders.index') }}" class="text-sm text-blue-600 font-medium">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">AirForce 1 - Size 42</p>
                    <p class="text-xs text-gray-500">Today, 2:30 PM • Jane Doe</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">+₦ 25,000</p>
                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-md">New</span>
            </div>
        </div>

        <!-- Order Item -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Samsung S23 Case</p>
                    <p class="text-xs text-gray-500">Yesterday • John Smith</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-green-600">+₦ 8,500</p>
                <span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-md">Shipped</span>
            </div>
        </div>
    </div>

    <!-- FAB: Create Payment Link -->
    <button @click="openCreateModal = true" class="absolute bottom-24 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-xl flex items-center justify-center text-2xl hover:bg-blue-700 transition transform hover:scale-105 active:scale-95 z-20">
        <i class="fas fa-plus"></i>
    </button>

    <!-- Modals -->
    <template x-teleport="body">
        <div class="max-w-md mx-auto">
            <!-- Create Link Drawer/Modal -->
            <div x-show="openCreateModal" style="display: none;" class="fixed inset-0 z-50 flex items-end sm:items-center justify-center max-w-md mx-auto bg-black bg-opacity-50">
                <div x-show="openCreateModal"
                    @click.away="openCreateModal = false"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="transform translate-y-full opacity-0"
                    x-transition:enter-end="transform translate-y-0 opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="transform translate-y-0 opacity-100"
                    x-transition:leave-end="transform translate-y-full opacity-0"
                    class="bg-white w-full rounded-t-2xl sm:rounded-2xl p-6 shadow-2xl relative">

                    <button @click="openCreateModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>

                    <h2 class="text-xl font-bold text-gray-800 mb-4">Create Quick Link</h2>

                    <div class="space-y-4">
                        <!-- Link Type -->
                        <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg">
                            <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-md transition">Single Invoice</button>
                            <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-md transition">Reusable Link</button>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                            <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                                <input type="number" x-model="itemPrice" placeholder="0.00" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div class="w-1/3" x-show="linkType === 'single'">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                                <input type="number" x-model="itemQty" min="1" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div>
                            <button class="w-full border border-dashed border-gray-300 rounded-lg p-4 text-gray-500 flex flex-col items-center justify-center hover:bg-gray-50 transition">
                                <i class="fas fa-camera text-2xl mb-1"></i>
                                <span class="text-sm">Add Product Image (Optional)</span>
                            </button>
                        </div>

                        <button @click="generateLink" :disabled="!isFormValid" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md transition disabled:opacity-50 flex justify-center items-center">
                            <span x-show="!isGenerating">Generate Link</span>
                            <span x-show="isGenerating"><i class="fas fa-spinner fa-spin mr-2"></i> Generating...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Success Modal -->
            <div x-show="openSuccessModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center max-w-md mx-auto bg-black bg-opacity-50 p-4">
                <div class="bg-white w-full rounded-2xl p-6 shadow-2xl text-center relative">
                    <button @click="closeSuccess" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>

                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 mx-auto mb-4 text-3xl">
                        <i class="fas fa-check"></i>
                    </div>

                    <h2 class="text-xl font-bold text-gray-800 mb-2">Link Generated!</h2>
                    <p class="text-sm text-gray-500 mb-4">Share this link with your customer to collect payment.</p>

                    <div class="bg-gray-100 p-3 rounded-lg flex items-center justify-between mb-6">
                        <span class="text-sm font-mono text-gray-800 truncate pr-2" x-text="generatedUrl"></span>
                        <button @click="copyLink" class="text-blue-600 p-2 rounded hover:bg-blue-50">
                            <i class="fas" :class="copied ? 'fa-check text-green-500' : 'fa-copy'"></i>
                        </button>
                    </div>

                    <a :href="'https://wa.me/?text=Pay for ' + encodeURIComponent(itemName) + ' here: ' + generatedUrl" target="_blank"
                        class="w-full bg-green-500 text-white font-bold py-4 rounded-xl shadow-md transition flex justify-center items-center">
                        <i class="fab fa-whatsapp text-xl mr-2"></i> Share to WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
    function dashboardData() {
        return {
            openCreateModal: false,
            openSuccessModal: false,
            linkType: 'single',
            itemName: '',
            itemPrice: '',
            itemQty: 1,
            isGenerating: false,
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
                    this.isGenerating = false;
                    this.openCreateModal = false;
                    this.generatedUrl = 'https://shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                    this.openSuccessModal = true;
                }, 1000);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedUrl);
                this.copied = true;
                setTimeout(() => this.copied = false, 2000);
            },

            closeSuccess() {
                this.openSuccessModal = false;
                this.itemName = '';
                this.itemPrice = '';
                this.itemQty = 1;
            }
        }
    }
</script>
@endsection

@section('footer')
    <!-- Bottom Tab Navigation -->
    <div class="flex justify-around items-center py-3 px-2 text-xs font-medium text-gray-500">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center hover:text-gray-800 transition">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </a>
    </div>
@endsection
