@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div x-data="dashboard()" class="flex-grow flex flex-col relative h-full">
    <!-- Header -->
    <div class="px-6 pt-6 pb-4 bg-white shadow-sm z-10">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">Hi, Chidera</h1>
                <p class="text-sm text-gray-500">ShopSynch Merchant</p>
            </div>
            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                C
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="bg-gray-900 rounded-2xl p-5 text-white">
            <p class="text-sm text-gray-300 mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold">₦45,500</h2>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-grow overflow-y-auto px-6 py-6 pb-32">
        <h3 class="font-bold text-gray-800 mb-4">Recent Activity</h3>

        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-lg bg-green-100 text-green-600 flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Nike AirForce 1</p>
                        <p class="text-xs text-gray-500">From: Samuel - 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦25,000</p>
                    <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex justify-between items-center">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-lg bg-green-100 text-green-600 flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">Apple Watch Series 7</p>
                        <p class="text-xs text-gray-500">From: Aisha - 1 hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦150,000</p>
                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">Paid</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) -->
    <div class="absolute bottom-20 right-6 z-40">
        <button @click="openCreateModal()" class="w-14 h-14 bg-black text-white rounded-full shadow-xl flex items-center justify-center hover:bg-gray-800 transform hover:scale-105 transition-all">
            <i class="fas fa-plus text-xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 flex justify-between items-center z-30">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-home mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-box mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-cog mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Create Link Modal Drawer -->
    <div x-show="isCreateModalOpen" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="isCreateModalOpen" x-transition.opacity @click="closeCreateModal()" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Drawer Panel -->
        <div x-show="isCreateModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="bg-white w-full rounded-t-3xl relative z-10 flex flex-col max-h-[90%]">

            <div class="p-6 overflow-y-auto flex-grow">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Create Payment Link</h2>
                    <button @click="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <div x-show="!linkGenerated" class="space-y-5">
                    <!-- Toggle Type -->
                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-semibold': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Single Invoice</button>
                        <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-semibold': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm transition-all">Reusable Link</button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg p-3 border text-lg focus:ring-black focus:border-black">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="itemPrice" placeholder="0.00" class="w-full border-gray-300 rounded-lg p-3 border text-lg font-mono focus:ring-black focus:border-black">
                    </div>

                    <div x-show="linkType === 'reusable'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity Available (Optional)</label>
                        <input type="number" x-model="itemQty" placeholder="Unlimited" class="w-full border-gray-300 rounded-lg p-3 border focus:ring-black focus:border-black">
                    </div>

                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 text-center cursor-pointer hover:bg-gray-50">
                        <i class="fas fa-image text-gray-400 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-600">Tap to add product image</p>
                        <p class="text-xs text-gray-400 mt-1">(Optional)</p>
                    </div>

                    <button @click="generateLink()" :disabled="!isFormValid || isGenerating" :class="{'opacity-50': !isFormValid}" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg mt-4 text-lg flex justify-center items-center">
                        <span x-show="!isGenerating">Generate Link</span>
                        <i x-show="isGenerating" class="fas fa-circle-notch fa-spin"></i>
                    </button>
                </div>

                <!-- Success State -->
                <div x-show="linkGenerated" style="display: none;" class="text-center py-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-2xl text-green-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
                    <p class="text-gray-500 text-sm mb-6">Your payment link is ready to share.</p>

                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                        <span class="text-sm font-mono text-gray-800 truncate mr-2" x-text="generatedUrl"></span>
                        <button @click="copyLink()" class="text-blue-600 font-semibold text-sm whitespace-nowrap">
                            <span x-show="!copied">Copy</span>
                            <span x-show="copied" class="text-green-600">Copied!</span>
                        </button>
                    </div>

                    <div class="space-y-3">
                        <button class="w-full bg-green-500 text-white font-bold py-4 rounded-xl shadow-lg text-lg flex items-center justify-center">
                            <i class="fab fa-whatsapp text-xl mr-2"></i> Share on WhatsApp
                        </button>
                        <button @click="closeCreateModal()" class="w-full bg-white text-gray-700 font-medium py-3 rounded-xl border border-gray-300">
                            Done
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function dashboard() {
        return {
            isCreateModalOpen: false,
            linkType: 'single',
            itemName: '',
            itemPrice: '',
            itemQty: '',
            isGenerating: false,
            linkGenerated: false,
            generatedUrl: '',
            copied: false,

            get isFormValid() {
                return this.itemName.trim() !== '' && this.itemPrice !== '';
            },

            openCreateModal() {
                this.resetForm();
                this.isCreateModalOpen = true;
            },

            closeCreateModal() {
                this.isCreateModalOpen = false;
            },

            resetForm() {
                this.linkType = 'single';
                this.itemName = '';
                this.itemPrice = '';
                this.itemQty = '';
                this.isGenerating = false;
                this.linkGenerated = false;
                this.generatedUrl = '';
                this.copied = false;
            },

            generateLink() {
                this.isGenerating = true;

                // Simulate API Call
                setTimeout(() => {
                    const randomId = Math.random().toString(36).substring(2, 8);
                    // Generate a fake url based on the current origin to pass into checkout route
                    this.generatedUrl = window.location.origin + "/shopsynch/p/" + randomId;
                    this.isGenerating = false;
                    this.linkGenerated = true;
                }, 1000);
            },

            copyLink() {
                // In a real app we'd use navigator.clipboard
                this.copied = true;
                setTimeout(() => {
                    this.copied = false;
                }, 2000);
            }
        }
    }
</script>
@endsection
