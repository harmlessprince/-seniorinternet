@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-20 overflow-y-auto" x-data="dashboard()">

    <!-- Top Bar -->
    <div class="bg-indigo-600 px-6 pt-8 pb-6 text-white rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-indigo-100 text-sm font-medium">Available Balance</p>
                <h1 class="text-3xl font-bold tracking-tight mt-1">₦ 45,500<span class="text-xl text-indigo-200">.00</span></h1>
            </div>
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center backdrop-blur-sm">
                <i class="fa-regular fa-bell text-lg"></i>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="px-6 -mt-6">
        <button @click="openLinkModal()" class="w-full bg-white rounded-2xl p-4 shadow-lg border border-gray-100 flex items-center justify-between active:scale-[0.98] transition-transform">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-link text-xl"></i>
                </div>
                <div class="text-left">
                    <h3 class="font-bold text-gray-900">Create Payment Link</h3>
                    <p class="text-xs text-gray-500">Get paid in seconds</p>
                </div>
            </div>
            <i class="fa-solid fa-chevron-right text-gray-400"></i>
        </button>
    </div>

    <!-- Recent Activity -->
    <div class="px-6 mt-8 flex-grow">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm font-semibold text-indigo-600">See All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Today, 2:45 PM • <span class="text-green-600 font-medium">Paid</span></p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-gray-900">₦25,000</p>
                </div>
            </div>

            <!-- Order Item -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-50 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-gray-900">Gucci Bag</p>
                        <p class="text-xs text-gray-500">Yesterday • <span class="text-green-600 font-medium">Paid</span></p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-sm text-gray-900">₦15,000</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center z-10 pb-8">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-indigo-600">
            <i class="fa-solid fa-house text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-box text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.delivery-settings') }}" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
        <a href="#" class="flex flex-col items-center text-gray-400 hover:text-indigo-600 transition-colors">
            <i class="fa-solid fa-gear text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>

    <!-- Create Link Modal (Drawer) -->
    <div x-show="isLinkModalOpen" class="fixed inset-0 z-50 flex items-end justify-center sm:items-center bg-gray-900/50 backdrop-blur-sm" x-transition.opacity style="display: none;">
        <!-- Container matching the app width -->
        <div class="w-full max-w-md bg-white rounded-t-3xl sm:rounded-3xl p-6 relative flex flex-col max-h-[90vh]"
             x-show="isLinkModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             @click.away="isLinkModalOpen = false">

            <div class="w-12 h-1.5 bg-gray-200 rounded-full mx-auto mb-6"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">New Payment Link</h2>
                <button @click="isLinkModalOpen = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="flex-grow overflow-y-auto pb-4">
                <form @submit.prevent="generateLink" class="space-y-4">

                    <!-- Link Type -->
                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <button type="button" @click="linkType = 'single'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-colors" :class="linkType === 'single' ? 'bg-white shadow text-gray-900' : 'text-gray-500'">Single-Use</button>
                        <button type="button" @click="linkType = 'reusable'" class="flex-1 py-2 text-sm font-semibold rounded-lg transition-colors" :class="linkType === 'reusable' ? 'bg-white shadow text-gray-900' : 'text-gray-500'">Reusable</button>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 text-sm" placeholder="e.g. AirForce 1 - Size 42">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="price" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 text-sm font-bold" placeholder="0.00">
                    </div>

                    <div x-show="linkType === 'single'">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Quantity</label>
                        <div class="flex items-center space-x-4">
                            <button type="button" @click="if(qty > 1) qty--" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600"><i class="fa-solid fa-minus"></i></button>
                            <span class="font-bold text-lg" x-text="qty"></span>
                            <button type="button" @click="qty++" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <div>
                        <button type="button" class="w-full py-3 border border-dashed border-gray-300 rounded-xl text-gray-500 text-sm font-semibold flex items-center justify-center space-x-2 hover:bg-gray-50">
                            <i class="fa-regular fa-image"></i>
                            <span>Add Product Image (Optional)</span>
                        </button>
                    </div>

                    <button type="submit" :disabled="loading" class="w-full flex justify-center py-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 mt-4 disabled:opacity-50">
                        <span x-show="!loading">Generate Link</span>
                        <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin"></i> Generating...</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="isSuccessModalOpen" class="fixed inset-0 z-[60] flex items-center justify-center bg-gray-900/60 backdrop-blur-sm px-4" style="display: none;">
        <div class="bg-white rounded-3xl p-6 w-full max-w-sm text-center shadow-2xl transform transition-all"
             x-show="isSuccessModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">

            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-check text-3xl text-green-500"></i>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Ready!</h2>
            <p class="text-sm text-gray-500 mb-6">Share this link with your customer to get paid instantly.</p>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                <span class="text-sm font-medium text-gray-800 truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink" class="text-indigo-600 hover:text-indigo-800 p-2">
                    <i class="fa-regular fa-copy text-lg" x-show="!copied"></i>
                    <i class="fa-solid fa-check text-lg text-green-500" x-show="copied"></i>
                </button>
            </div>

            <div class="space-y-3">
                <button type="button" @click="shareWhatsApp" class="w-full flex justify-center items-center space-x-2 py-3.5 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-green-500 hover:bg-green-600">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Share to WhatsApp</span>
                </button>
                <button type="button" @click="isSuccessModalOpen = false" class="w-full py-3.5 text-sm font-bold text-gray-600 hover:bg-gray-50 rounded-xl">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function dashboard() {
        return {
            isLinkModalOpen: false,
            isSuccessModalOpen: false,
            linkType: 'single',
            itemName: '',
            price: '',
            qty: 1,
            loading: false,
            generatedLink: '',
            copied: false,

            openLinkModal() {
                this.isLinkModalOpen = true;
                // Reset form
                this.itemName = '';
                this.price = '';
                this.qty = 1;
            },

            generateLink() {
                this.loading = true;
                setTimeout(() => {
                    this.loading = false;
                    this.isLinkModalOpen = false;
                    // Generate random link ID
                    const id = Math.random().toString(36).substring(2, 8);
                    // Use actual URL based on route, for simplicity just use app url + path
                    const baseUrl = window.location.origin;
                    this.generatedLink = `${baseUrl}/shopsynch/p/${id}`;
                    this.isSuccessModalOpen = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink).then(() => {
                    this.copied = true;
                    setTimeout(() => { this.copied = false; }, 2000);
                });
            },

            shareWhatsApp() {
                const text = encodeURIComponent(`Pay for ${this.itemName} using this secure link: ${this.generatedLink}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
            }
        }
    }
</script>
@endsection