@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{
        showModal: false,
        showSuccess: false,
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: 1,
        generatedUrl: '',
        isGenerating: false,
        copied: false,
        generateLink() {
            if(!this.itemName || !this.price) return;
            this.isGenerating = true;
            setTimeout(() => {
                const randomId = Math.random().toString(36).substring(2, 8);
                this.generatedUrl = 'http://127.0.0.1:8000/shopsynch/p/' + randomId;
                this.isGenerating = false;
                this.showSuccess = true;
            }, 800);
        },
        copyLink() {
            navigator.clipboard.writeText(this.generatedUrl);
            this.copied = true;
            setTimeout(() => { this.copied = false; }, 2000);
        },
        shareWhatsApp() {
            const text = encodeURIComponent('Hi! You can pay for ' + this.itemName + ' here: ' + this.generatedUrl);
            window.open('https://wa.me/?text=' + text, '_blank');
        },
        closeModal() {
            this.showModal = false;
            setTimeout(() => {
                this.showSuccess = false;
                this.itemName = '';
                this.price = '';
                this.quantity = 1;
                this.generatedUrl = '';
            }, 300);
        }
    }" class="flex-1 flex flex-col relative h-full">

    <!-- Top Navigation Bar -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 flex items-center justify-between sticky top-0 z-10">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold">
                JD
            </div>
            <div>
                <h1 class="font-bold text-gray-900 leading-tight">Hi, John</h1>
                <p class="text-xs text-gray-500">ShopSynch Merchant</p>
            </div>
        </div>
        <a href="{{ route('shopsynch.merchant.settings') }}" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-gray-700 bg-gray-50 rounded-full">
            <i class="fas fa-cog"></i>
        </a>
    </div>

    <!-- Main Content -->
    <div class="p-4 flex-1 pb-24">
        <!-- Dashboard Summary -->
        <div class="bg-primary text-white rounded-2xl p-5 mb-6 shadow-md shadow-primary/20 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-full -mr-10 -mt-10 blur-xl"></div>
            <p class="text-primary-100 text-sm mb-1 font-medium">Available Balance</p>
            <h2 class="text-3xl font-bold mb-4 tracking-tight">₦45,500<span class="text-lg text-primary-200">.00</span></h2>
            <div class="flex items-center space-x-2 text-xs bg-white/20 px-3 py-1.5 rounded-lg w-max backdrop-blur-sm">
                <i class="fas fa-arrow-up text-white"></i>
                <span>2 new orders today</span>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-sm text-primary font-medium">See all</a>
        </div>

        <div class="space-y-3">
            <!-- Order Card 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-secondary">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500 mt-0.5">Ngozi A. • 12 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦35,000</p>
                    <span class="inline-block px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded text-[10px] font-bold mt-1">PENDING</span>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-500">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Vintage Graphic Tee</p>
                        <p class="text-xs text-gray-500 mt-0.5">Emeka B. • 2 hrs ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦8,500</p>
                    <span class="inline-block px-2 py-0.5 bg-green-100 text-green-700 rounded text-[10px] font-bold mt-1">PAID</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-20">
        <button @click="showModal = true" class="w-full bg-gray-900 text-white font-bold py-4 rounded-2xl shadow-xl shadow-gray-900/30 flex items-center justify-center space-x-2 transition-transform active:scale-95">
            <i class="fas fa-plus"></i>
            <span>Create Payment Link</span>
        </button>
    </div>

    <!-- Create Link Modal / Drawer -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-30 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="showModal" x-transition.opacity @click="closeModal" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="relative bg-white rounded-t-3xl w-full h-[85%] flex flex-col shadow-2xl">

            <div class="flex justify-center pt-3 pb-1">
                <div class="w-12 h-1.5 bg-gray-300 rounded-full"></div>
            </div>

            <!-- Form Screen -->
            <div x-show="!showSuccess" class="flex-1 overflow-y-auto px-6 py-4 flex flex-col no-scrollbar">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold text-gray-900">New Payment Link</h2>
                    <button @click="closeModal" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="space-y-5 flex-1">
                    <!-- Link Type Toggle -->
                    <div class="bg-gray-100 p-1 rounded-xl flex">
                        <button @click="linkType = 'single'" :class="{'bg-white shadow-sm text-gray-900 font-bold': linkType === 'single', 'text-gray-500 font-medium': linkType !== 'single'}" class="flex-1 py-2 rounded-lg text-sm transition-all">
                            Single Invoice
                        </button>
                        <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-gray-900 font-bold': linkType === 'reusable', 'text-gray-500 font-medium': linkType !== 'reusable'}" class="flex-1 py-2 rounded-lg text-sm transition-all">
                            Reusable Link
                        </button>
                    </div>

                    <p class="text-xs text-gray-500 text-center -mt-2">
                        <span x-show="linkType === 'single'">For a specific customer in DM.</span>
                        <span x-show="linkType === 'reusable'">For your Instagram/Twitter bio.</span>
                    </p>

                    <!-- Form Inputs -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                    </div>

                    <div class="flex space-x-3">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">₦</span>
                                <input type="number" x-model="price" placeholder="0.00" class="w-full rounded-xl border-gray-300 border pl-8 pr-4 py-3.5 bg-gray-50 text-gray-800 focus:ring-primary focus:border-primary outline-none">
                            </div>
                        </div>
                        <div class="w-24" x-show="linkType === 'single'">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                            <input type="number" x-model="quantity" min="1" class="w-full rounded-xl border-gray-300 border px-3 py-3.5 bg-gray-50 text-gray-800 text-center focus:ring-primary focus:border-primary outline-none">
                        </div>
                    </div>

                    <!-- Optional Image Add -->
                    <button class="w-full border-2 border-dashed border-gray-300 rounded-xl py-4 flex flex-col items-center justify-center text-gray-500 bg-gray-50 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-image text-xl mb-1 text-gray-400"></i>
                        <span class="text-sm font-medium">Add Product Photo (Optional)</span>
                    </button>
                </div>

                <div class="pt-6 mt-auto">
                    <button @click="generateLink" :disabled="!itemName || !price" :class="{ 'opacity-50 cursor-not-allowed': !itemName || !price }" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 flex items-center justify-center space-x-2 transition-transform active:scale-95">
                        <span x-show="!isGenerating">Generate Link</span>
                        <i x-show="isGenerating" class="fas fa-spinner fa-spin"></i>
                        <span x-show="isGenerating">Creating...</span>
                    </button>
                </div>
            </div>

            <!-- Success Screen -->
            <div x-show="showSuccess" style="display: none;" class="flex-1 flex flex-col items-center justify-center px-6 py-8 text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center text-primary mb-6 animate-bounce">
                    <i class="fas fa-check text-4xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Link Ready!</h2>
                <p class="text-gray-500 mb-8 text-sm">Send this to your customer to get paid instantly.</p>

                <div class="w-full bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                    <span class="text-gray-800 font-medium truncate mr-3" x-text="generatedUrl"></span>
                    <button @click="copyLink" class="text-primary font-bold p-2 bg-green-50 rounded-lg flex-shrink-0 transition-colors">
                        <span x-show="!copied"><i class="far fa-copy mr-1"></i> Copy</span>
                        <span x-show="copied"><i class="fas fa-check mr-1"></i> Copied</span>
                    </button>
                </div>

                <div class="w-full space-y-3 mt-auto">
                    <button @click="shareWhatsApp" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 flex items-center justify-center space-x-2 transition-transform active:scale-95">
                        <i class="fab fa-whatsapp text-xl"></i>
                        <span>Share directly to WhatsApp</span>
                    </button>
                    <button @click="closeModal" class="w-full bg-gray-100 text-gray-700 font-bold py-4 rounded-xl transition-colors hover:bg-gray-200">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection