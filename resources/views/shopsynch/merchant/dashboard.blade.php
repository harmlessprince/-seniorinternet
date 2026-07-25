@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow overflow-y-auto pb-48 flex flex-col bg-gray-50" x-data="dashboardData()">
    <!-- Header -->
    <div class="bg-blue-600 p-6 rounded-b-3xl shadow-md text-white">
        <div class="flex justify-between items-center mb-6">
            <div>
                <p class="text-sm opacity-80">Welcome back,</p>
                <h1 class="text-xl font-bold">Chukwuemeka Store</h1>
            </div>
            <div class="w-10 h-10 bg-white rounded-full flex justify-center items-center text-blue-600 font-bold shadow">
                CS
            </div>
        </div>

        <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-sm border border-white/30">
            <p class="text-sm opacity-90 mb-1">Total Earned</p>
            <h2 class="text-3xl font-bold">₦124,500</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-blue-600 text-sm font-medium">See All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex justify-center items-center text-xl">
                        👟
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">2 mins ago • <span class="text-green-600 font-medium">Paid</span></p>
                    </div>
                </div>
                <div class="font-bold text-gray-800">₦45,000</div>
            </div>

            <!-- Order Card 2 -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex justify-center items-center text-xl">
                        📱
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">iPhone Case</p>
                        <p class="text-xs text-gray-500">1 hour ago • <span class="text-green-600 font-medium">Paid</span></p>
                    </div>
                </div>
                <div class="font-bold text-gray-800">₦5,000</div>
            </div>
        </div>
    </div>

    <div class="p-6 mt-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Quick Tools</h2>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('shopsynch.merchant.settings') }}" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center space-y-2">
                <div class="w-10 h-10 bg-blue-50 rounded-full flex justify-center items-center text-blue-600">
                    <i class="fas fa-truck text-lg"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Delivery Settings</span>
            </a>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center justify-center text-center space-y-2 opacity-50">
                <div class="w-10 h-10 bg-gray-50 rounded-full flex justify-center items-center text-gray-600">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>
                <span class="text-sm font-medium text-gray-700">Analytics (Soon)</span>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <div class="absolute bottom-6 right-6">
        <button @click="showCreateModal = true" class="bg-blue-600 text-white rounded-full w-16 h-16 shadow-lg shadow-blue-300 flex justify-center items-center hover:bg-blue-700 transition-transform hover:scale-105 transform active:scale-95">
            <i class="fas fa-plus text-2xl"></i>
        </button>
    </div>

    <!-- Create Link Modal Drawer -->
    <div x-show="showCreateModal" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showCreateModal = false" x-transition.opacity></div>

        <div class="bg-white w-full rounded-t-3xl p-6 relative z-10 max-h-[90%] overflow-y-auto flex flex-col"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <h2 class="text-xl font-bold text-gray-800 mb-6">Create Payment Link</h2>

            <div x-show="!generatedLink" class="space-y-4 flex-grow">
                <!-- Link Type Toggle -->
                <div class="flex p-1 bg-gray-100 rounded-xl">
                    <button @click="linkType = 'single'" :class="linkType === 'single' ? 'bg-white shadow text-gray-800' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-all">Single-Use Invoice</button>
                    <button @click="linkType = 'reusable'" :class="linkType === 'reusable' ? 'bg-white shadow text-gray-800' : 'text-gray-500'" class="flex-1 py-2 text-sm font-medium rounded-lg transition-all">Reusable Link</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                </div>

                <div class="flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                    </div>
                    <div class="w-24">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                        <input type="number" x-model="quantity" min="1" class="w-full border-gray-300 border rounded-lg p-3 focus:ring-blue-500 focus:border-blue-500 text-lg">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center cursor-pointer hover:bg-gray-50">
                        <i class="fas fa-image text-gray-400 text-2xl mb-2"></i>
                        <p class="text-sm text-gray-500">Tap to upload photo</p>
                    </div>
                </div>

                <button @click="generateLink" :disabled="!itemName || !price" :class="(!itemName || !price) ? 'bg-gray-300 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'" class="w-full py-4 rounded-xl text-white font-bold text-lg shadow-sm mt-4">
                    <span x-show="!isGenerating">Generate Link</span>
                    <span x-show="isGenerating"><i class="fas fa-spinner fa-spin mr-2"></i>Generating...</span>
                </button>
            </div>

            <!-- Success State -->
            <div x-show="generatedLink" class="flex flex-col items-center justify-center py-6" style="display: none;">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex justify-center items-center text-3xl mb-4">
                    <i class="fas fa-check"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Link Generated!</h3>
                <p class="text-sm text-gray-500 text-center mb-6">Your payment link is ready to share with your customer.</p>

                <div class="w-full bg-gray-50 border border-gray-200 rounded-lg p-4 flex justify-between items-center mb-6">
                    <span class="text-blue-600 font-medium truncate mr-2" x-text="generatedLink"></span>
                    <button @click="copyLink" class="text-gray-500 hover:text-gray-700 p-2">
                        <i :class="copied ? 'fas fa-check text-green-500' : 'far fa-copy'"></i>
                    </button>
                </div>

                <div class="w-full space-y-3">
                    <button class="w-full py-3.5 bg-[#25D366] text-white rounded-xl font-bold flex items-center justify-center shadow-sm">
                        <i class="fab fa-whatsapp text-xl mr-2"></i> Share directly to WhatsApp
                    </button>
                    <button @click="resetForm" class="w-full py-3.5 bg-gray-100 text-gray-700 rounded-xl font-bold shadow-sm">
                        Done
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function dashboardData() {
        return {
            showCreateModal: false,
            linkType: 'single',
            itemName: '',
            price: '',
            quantity: 1,
            isGenerating: false,
            generatedLink: '',
            copied: false,

            generateLink() {
                if(!this.itemName || !this.price) return;
                this.isGenerating = true;

                setTimeout(() => {
                    this.isGenerating = false;
                    // Mock link generation
                    const randomId = Math.random().toString(36).substring(2, 8);
                    this.generatedLink = `shopsyn.ch/p/${randomId}`;
                }, 800);
            },

            copyLink() {
                // In a real app, use navigator.clipboard.writeText
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            },

            resetForm() {
                this.showCreateModal = false;
                setTimeout(() => {
                    this.itemName = '';
                    this.price = '';
                    this.quantity = 1;
                    this.generatedLink = '';
                    this.linkType = 'single';
                }, 300);
            }
        }
    }
</script>
@endsection
