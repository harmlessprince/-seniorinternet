@extends('shopsynch.layouts.app')

@section('content')
<div x-data="dashboard()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-blue-600 text-white px-6 py-6 rounded-b-3xl shadow-md">
        <div class="flex justify-between items-center mb-4">
            <div>
                <p class="text-blue-100 text-sm">Welcome back,</p>
                <h1 class="text-xl font-bold">Chukwuemeka Store</h1>
            </div>
            <div class="bg-blue-500 p-2 rounded-full h-10 w-10 flex items-center justify-center">
                <i class="fas fa-store"></i>
            </div>
        </div>
        <div class="bg-white/10 rounded-xl p-4 backdrop-blur-sm">
            <p class="text-blue-100 text-sm mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold">₦45,500</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="px-6 py-6 flex-grow overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Transactions</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Mock Order 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="bg-green-100 text-green-600 h-10 w-10 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">2 mins ago • Tolu O.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦25,000</p>
                </div>
            </div>
            <!-- Mock Order 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center">
                    <div class="bg-green-100 text-green-600 h-10 w-10 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">G-Shock Watch</p>
                        <p class="text-xs text-gray-500">1 hour ago • Ngozi M.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-sm">+₦20,500</p>
                </div>
            </div>
            <!-- Empty state fallback if needed
            <div class="text-center py-10">
                <div class="text-gray-300 text-5xl mb-3"><i class="fas fa-receipt"></i></div>
                <p class="text-gray-500">No transactions yet.</p>
            </div>
            -->
        </div>
    </div>

    <!-- Create Link FAB -->
    <div class="absolute bottom-24 right-6 z-10">
        <button @click="openCreateModal()" class="bg-blue-600 text-white rounded-full h-16 w-16 shadow-lg shadow-blue-500/50 flex items-center justify-center hover:bg-blue-700 transition-transform transform active:scale-95">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center text-xs text-gray-500 z-0">
        <button class="flex flex-col items-center text-blue-600">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </button>
        <button @click="window.location.href = '{{ route('shopsynch.orders') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </button>
        <button @click="window.location.href = '{{ route('shopsynch.settings') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </button>
    </div>

    <!-- Create Link Modal Drawer -->
    <div x-show="isCreateModalOpen" x-cloak class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="isCreateModalOpen" x-transition.opacity @click="closeCreateModal()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <!-- Drawer -->
        <div x-show="isCreateModalOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="bg-white w-full rounded-t-3xl p-6 relative z-10 shadow-2xl">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h3 class="text-xl font-bold text-gray-900 mb-4">Create Payment Link</h3>

            <div class="space-y-4">
                <!-- Link Type -->
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Single Invoice</button>
                    <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow-sm text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-md transition-all">Reusable Link</button>
                </div>

                <!-- Item Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                </div>

                <!-- Price & Qty Row -->
                <div class="flex space-x-4">
                    <div class="flex-grow">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="itemPrice" placeholder="0.00" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                    </div>
                    <div class="w-1/3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                        <input type="number" x-model="itemQty" min="1" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12 text-center">
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-4">
                    <button @click="generateLink()" :disabled="!itemName || !itemPrice" :class="(!itemName || !itemPrice) ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-md'" class="w-full text-white font-bold rounded-lg text-lg px-5 py-4 text-center transition-colors flex justify-center items-center">
                        <span x-show="!isGenerating">Generate Link</span>
                        <span x-show="isGenerating"><i class="fas fa-spinner fa-spin mr-2"></i> Generating...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="isSuccessModalOpen" x-cloak class="absolute inset-0 z-[60] flex items-center justify-center p-6">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm"></div>
        <div x-show="isSuccessModalOpen" x-transition.scale.90 class="bg-white w-full rounded-2xl p-6 relative z-10 text-center shadow-2xl">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <i class="fas fa-check text-2xl text-green-600"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
            <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

            <!-- Link Display Box -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
                <span class="text-sm text-gray-800 font-medium truncate mr-3" x-text="generatedLink"></span>
                <button @click="copyLink()" class="text-blue-600 flex-shrink-0 relative">
                    <i class="fas fa-copy text-xl"></i>
                    <span x-show="copied" x-transition class="absolute -top-8 -left-4 bg-gray-800 text-white text-xs px-2 py-1 rounded">Copied!</span>
                </button>
            </div>

            <div class="space-y-3">
                <button @click="shareWhatsApp()" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold rounded-lg text-md px-5 py-3 text-center transition-colors flex justify-center items-center">
                    <i class="fab fa-whatsapp text-xl mr-2"></i> Share on WhatsApp
                </button>
                <button @click="closeSuccessModal()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded-lg text-md px-5 py-3 text-center transition-colors">
                    Done
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function dashboard() {
        return {
            isCreateModalOpen: false,
            isSuccessModalOpen: false,
            linkType: 'single',
            itemName: '',
            itemPrice: '',
            itemQty: 1,
            isGenerating: false,
            generatedLink: '',
            copied: false,

            openCreateModal() {
                this.isCreateModalOpen = true;
            },
            closeCreateModal() {
                this.isCreateModalOpen = false;
                this.resetForm();
            },

            generateLink() {
                if(this.itemName && this.itemPrice) {
                    this.isGenerating = true;
                    // Simulate API call
                    setTimeout(() => {
                        this.isGenerating = false;
                        this.isCreateModalOpen = false;
                        this.generatedLink = 'https://shopsyn.ch/p/' + Math.random().toString(36).substring(2, 8);
                        this.isSuccessModalOpen = true;
                    }, 1000);
                }
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            },

            shareWhatsApp() {
                const text = encodeURIComponent(`Hi! Here is the payment link for ${this.itemName}: ${this.generatedLink}`);
                window.open(`https://wa.me/?text=${text}`, '_blank');
            },

            closeSuccessModal() {
                this.isSuccessModalOpen = false;
                this.resetForm();
            },

            resetForm() {
                this.itemName = '';
                this.itemPrice = '';
                this.itemQty = 1;
                this.linkType = 'single';
            }
        }
    }
</script>
@endsection