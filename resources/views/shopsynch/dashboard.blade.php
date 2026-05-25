@extends('shopsynch.layout')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<div class="p-6 pb-24" x-data="dashboardFlow()">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Hi, ShopOwner</h1>
            <p class="text-sm text-gray-500">Ready to sell today?</p>
        </div>
        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
            SO
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-2 gap-4 mb-8">
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-medium mb-1">Today's Sales</p>
            <p class="text-lg font-bold text-gray-900">₦45,000</p>
        </div>
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 font-medium mb-1">Orders</p>
            <p class="text-lg font-bold text-gray-900">3</p>
        </div>
    </div>

    <!-- Recent Orders Summary -->
    <div class="mb-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Recent Orders</h2>
        <div class="space-y-3">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-900">Nike AirForce 1</p>
                    <p class="text-xs text-gray-500">Just now • Jane Doe</p>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div>
                    <p class="font-medium text-gray-900">Samsung S22 Case</p>
                    <p class="text-xs text-gray-500">2 hrs ago • John Smith</p>
                </div>
                <p class="font-bold text-gray-900">₦5,000</p>
            </div>
        </div>
        <a href="/shopsynch/orders" class="block text-center text-blue-600 text-sm font-medium mt-4">View all orders</a>
    </div>

    <!-- FAB -->
    <div class="absolute bottom-20 right-6 z-20">
        <button @click="openDrawer = true" class="bg-blue-600 text-white rounded-full p-4 shadow-lg hover:bg-blue-700 transition-colors flex items-center justify-center">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>

    <!-- Create Link Drawer / Modal Overlay -->
    <div x-show="openDrawer" x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-40 flex flex-col justify-end max-w-md mx-auto" x-transition.opacity>
        <!-- Drawer Content -->
        <div class="bg-white rounded-t-3xl p-6 h-5/6 overflow-y-auto w-full relative"
             x-show="openDrawer"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="openDrawer = false">

            <button @click="openDrawer = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Creation Form -->
            <div x-show="!generatedLink">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Create Quick Link</h3>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link Type</label>
                        <div class="flex space-x-2 bg-gray-100 p-1 rounded-lg">
                            <button @click="linkType = 'single'" :class="{'bg-white shadow-sm text-blue-600 font-medium': linkType === 'single', 'text-gray-500': linkType !== 'single'}" class="flex-1 py-2 rounded-md text-sm transition-colors">Single-Use Invoice</button>
                            <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm text-blue-600 font-medium': linkType === 'reusable', 'text-gray-500': linkType !== 'reusable'}" class="flex-1 py-2 rounded-md text-sm transition-colors">Reusable Link</button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                        <input type="text" x-model="itemName" placeholder="e.g. AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                        <input type="number" x-model="price" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                    </div>

                    <div x-show="linkType === 'reusable'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Max Uses (Optional)</label>
                        <input type="number" x-model="quantity" placeholder="Unlimited" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-white border">
                    </div>

                    <div>
                        <button class="w-full border border-dashed border-gray-300 text-gray-500 py-4 rounded-xl flex flex-col items-center justify-center hover:bg-gray-50 transition-colors">
                            <svg class="w-6 h-6 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-sm font-medium">Add Image (Optional)</span>
                        </button>
                    </div>

                    <button @click="generateLink()" :disabled="!itemName || !price" class="w-full mt-4 bg-blue-600 text-white font-semibold py-3 rounded-xl shadow-sm hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
                        Generate Link
                    </button>
                </div>
            </div>

            <!-- Success State -->
            <div x-show="generatedLink" x-cloak class="text-center py-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Link Ready!</h3>
                <p class="text-sm text-gray-500 mb-6">Share this link with your customer.</p>

                <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 mb-6 flex items-center justify-between">
                    <span class="text-gray-800 font-medium truncate mr-3" x-text="'shopsyn.ch/p/' + generatedLink"></span>
                    <button @click="copyToClipboard" class="text-blue-600 hover:text-blue-800 focus:outline-none flex-shrink-0">
                        <span x-show="!copied" class="text-sm font-semibold">Copy</span>
                        <span x-show="copied" class="text-sm font-semibold text-green-600">Copied!</span>
                    </button>
                </div>

                <div class="space-y-3">
                    <a :href="'https://wa.me/?text=Pay for ' + itemName + ' here: https://shopsyn.ch/p/' + generatedLink" target="_blank" class="flex items-center justify-center w-full bg-green-500 text-white font-semibold py-3 rounded-xl shadow-sm hover:bg-green-600 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.122l-1.472-1.423a10.428 10.428 0 0 1-3.238-7.518C7.321 6.556 11.905 2 17.5 2c5.594 0 10.179 4.556 10.179 10.181 0 5.626-4.585 10.182-10.179 10.182a10.274 10.274 0 0 1-5.469-1.572v.002zM17.5 4.036c-4.475 0-8.143 3.647-8.143 8.145 0 1.761.564 3.407 1.542 4.757l-1.026 3.018 3.125-.992a8.03 8.03 0 0 0 4.502 1.354c4.474 0 8.143-3.647 8.143-8.145 0-4.498-3.669-8.145-8.143-8.145z"></path></svg>
                        Share directly to WhatsApp
                    </a>

                    <button @click="resetForm()" class="w-full text-center text-gray-500 font-medium py-3 hover:text-gray-700 transition-colors">
                        Create another link
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function dashboardFlow() {
    return {
        openDrawer: false,
        linkType: 'single',
        itemName: '',
        price: '',
        quantity: '',
        generatedLink: null,
        copied: false,
        generateLink() {
            // Mock link generation
            setTimeout(() => {
                this.generatedLink = Math.random().toString(36).substring(2, 8);
            }, 300);
        },
        copyToClipboard() {
            navigator.clipboard.writeText('shopsyn.ch/p/' + this.generatedLink);
            this.copied = true;
            setTimeout(() => {
                this.copied = false;
            }, 2000);
        },
        resetForm() {
            this.linkType = 'single';
            this.itemName = '';
            this.price = '';
            this.quantity = '';
            this.generatedLink = null;
            this.copied = false;
        }
    }
}
</script>
@endsection
