@extends('shopsynch.layouts.app')

@section('content')
<div x-data="dashboardFlow()" class="h-full flex flex-col bg-gray-50">

    <!-- Top Nav -->
    <div class="bg-white px-6 py-4 shadow-sm border-b border-gray-100 flex justify-between items-center sticky top-0 z-10">
        <h1 class="text-xl font-bold text-gray-800" x-text="getPageTitle()"></h1>
        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
            CO
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 overflow-y-auto pb-24 p-4 relative h-full min-h-[80vh]">

        <!-- HOME TAB -->
        <div x-show="tab === 'home'" x-transition>
            <!-- Recent Orders Summary -->
            <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-6">
                <div class="text-sm text-gray-500 mb-1">Today's Revenue</div>
                <div class="text-3xl font-bold text-gray-900">₦45,000</div>
                <div class="text-sm text-green-500 mt-2 flex items-center">
                    <i class="fas fa-arrow-up mr-1"></i> 2 new orders
                </div>
            </div>

            <h3 class="font-bold text-gray-700 mb-3">Recent Transactions</h3>
            <div class="space-y-3">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center mr-3 text-gray-500">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <div class="font-bold text-sm">AirForce 1 - Size 42</div>
                            <div class="text-xs text-gray-500">Jane Doe • 10 mins ago</div>
                        </div>
                    </div>
                    <div class="font-bold text-green-600">₦25,000</div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center mr-3 text-gray-500">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <div class="font-bold text-sm">Nike Hoodie</div>
                            <div class="text-xs text-gray-500">John Smith • 2 hours ago</div>
                        </div>
                    </div>
                    <div class="font-bold text-green-600">₦20,000</div>
                </div>
            </div>

            <!-- Floating Action Button for Home -->
            <button @click="openCreateLinkModal()" class="absolute bottom-6 right-4 w-14 h-14 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white hover:bg-blue-700 transition z-20">
                <i class="fas fa-plus text-xl"></i>
            </button>
        </div>

        <!-- ORDERS TAB -->
        <div x-show="tab === 'orders'" x-cloak x-transition>
            <!-- Order Tabs -->
            <div class="flex bg-gray-200 p-1 rounded-lg mb-4">
                <button @click="orderFilter = 'new'" :class="{'bg-white shadow-sm font-bold': orderFilter === 'new'}" class="flex-1 py-2 text-sm rounded-md transition text-gray-700">New</button>
                <button @click="orderFilter = 'shipped'" :class="{'bg-white shadow-sm font-bold': orderFilter === 'shipped'}" class="flex-1 py-2 text-sm rounded-md transition text-gray-700">Shipped</button>
                <button @click="orderFilter = 'completed'" :class="{'bg-white shadow-sm font-bold': orderFilter === 'completed'}" class="flex-1 py-2 text-sm rounded-md transition text-gray-700">Completed</button>
            </div>

            <!-- Orders List -->
            <div class="space-y-4">
                <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:border-blue-300 transition">
                    <div class="flex justify-between items-start mb-2">
                        <span class="text-xs font-bold px-2 py-1 bg-yellow-100 text-yellow-800 rounded">Pending Fulfillment</span>
                        <span class="text-xs text-gray-500">10 mins ago</span>
                    </div>
                    <div class="font-bold text-gray-800 mb-1">AirForce 1 - Size 42 (x1)</div>
                    <div class="text-sm text-gray-600 flex justify-between">
                        <span>Jane Doe</span>
                        <span class="font-bold text-gray-900">₦25,000</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- SETTINGS TAB -->
        <div x-show="tab === 'settings'" x-cloak x-transition>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="font-bold text-gray-800">Auto Delivery Calculation</h3>
                        <p class="text-xs text-gray-500">Calculate delivery fees at checkout</p>
                    </div>
                    <!-- Toggle -->
                    <div class="relative inline-block w-12 mr-2 align-middle select-none transition duration-200 ease-in">
                        <input type="checkbox" name="toggle" id="toggle" class="toggle-checkbox absolute block w-6 h-6 rounded-full bg-white border-4 appearance-none cursor-pointer border-gray-300 checked:right-0 checked:border-blue-600"/>
                        <label for="toggle" class="toggle-label block overflow-hidden h-6 rounded-full bg-gray-300 cursor-pointer"></label>
                    </div>
                </div>
            </div>

            <h3 class="font-bold text-gray-700 mb-3">Delivery Zones</h3>
            <div class="space-y-3 mb-6">
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-sm">Lagos Mainland</div>
                        <div class="text-xs text-gray-500">Default Zone</div>
                    </div>
                    <div class="font-bold text-gray-800">₦2,500</div>
                </div>
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-sm">Lagos Island</div>
                        <div class="text-xs text-gray-500">Lekki, VI, Ikoyi</div>
                    </div>
                    <div class="font-bold text-gray-800">₦4,000</div>
                </div>
            </div>

            <!-- Settings FAB -->
            <button @click="showAddZoneModal = true" class="absolute bottom-6 right-4 w-14 h-14 bg-blue-600 rounded-full shadow-lg flex items-center justify-center text-white hover:bg-blue-700 transition z-20">
                <i class="fas fa-plus text-xl"></i>
            </button>
        </div>

    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-30">
        <button @click="tab = 'home'" :class="{'text-blue-600': tab === 'home', 'text-gray-400': tab !== 'home'}" class="flex flex-col items-center">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-xs font-semibold">Home</span>
        </button>
        <button @click="tab = 'orders'" :class="{'text-blue-600': tab === 'orders', 'text-gray-400': tab !== 'orders'}" class="flex flex-col items-center relative">
            <i class="fas fa-clipboard-list text-xl mb-1"></i>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
            <span class="text-xs font-semibold">Orders</span>
        </button>
        <button @click="tab = 'settings'" :class="{'text-blue-600': tab === 'settings', 'text-gray-400': tab !== 'settings'}" class="flex flex-col items-center">
            <i class="fas fa-cog text-xl mb-1"></i>
            <span class="text-xs font-semibold">Settings</span>
        </button>
    </div>

    <!-- MODALS -->

    <!-- Create Link Modal -->
    <div x-show="showCreateLinkModal" x-cloak class="absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50 transition-opacity">
        <div @click.away="showCreateLinkModal = false" class="bg-white w-full rounded-t-3xl p-6 transform transition-transform shadow-2xl h-[85vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Create Payment Link</h2>
                <button @click="showCreateLinkModal = false" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Link Type</label>
                <div class="flex bg-gray-100 p-1 rounded-lg">
                    <button @click="linkType = 'single'" :class="{'bg-white shadow-sm font-bold': linkType === 'single'}" class="flex-1 py-2 text-sm rounded-md transition text-gray-700">Single-Use</button>
                    <button @click="linkType = 'reusable'" :class="{'bg-white shadow-sm font-bold': linkType === 'reusable'}" class="flex-1 py-2 text-sm rounded-md transition text-gray-700">Reusable</button>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Item Name</label>
                <input type="text" x-model="itemName" placeholder="e.g., AirForce 1 - Size 42" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Price (₦)</label>
                <input type="number" x-model="itemPrice" placeholder="0.00" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <span x-show="linkType === 'single'">Quantity</span>
                    <span x-show="linkType === 'reusable'">Max Order Count (Optional)</span>
                </label>
                <input type="number" x-model="quantity" placeholder="1" min="1" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Add Image (Optional)</label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center text-gray-500 hover:bg-gray-50 cursor-pointer">
                    <i class="fas fa-camera text-2xl mb-2"></i>
                    <p class="text-sm">Tap to upload photo</p>
                </div>
            </div>

            <button @click="generateLink()" :disabled="!itemName || !itemPrice || isGenerating" :class="{'opacity-50 cursor-not-allowed': !itemName || !itemPrice || isGenerating}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition flex justify-center items-center">
                <span x-show="!isGenerating">Generate Link</span>
                <i x-show="isGenerating" class="fas fa-spinner fa-spin"></i>
            </button>
        </div>
    </div>

    <!-- Success Modal -->
    <div x-show="showSuccessModal" x-cloak class="absolute inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.away="closeSuccessModal()" class="bg-white w-full rounded-2xl p-6 text-center shadow-2xl">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500 text-3xl">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="text-xl font-bold mb-2">Link Created!</h2>
            <p class="text-sm text-gray-500 mb-4">Your link is ready to be shared with your customer.</p>

            <div class="bg-gray-100 p-3 rounded-lg mb-6 flex items-center justify-between">
                <span class="text-sm font-mono truncate mr-2" x-text="generatedLink"></span>
                <button @click="copyLink()" class="text-blue-600 font-bold text-sm shrink-0">
                    <span x-show="!copied">Copy</span>
                    <span x-show="copied" class="text-green-600">Copied!</span>
                </button>
            </div>

            <a :href="'https://wa.me/?text=Hi! Pay for your order here: ' + generatedLink" target="_blank" class="block w-full bg-green-500 text-white font-bold py-3 rounded-xl shadow-md hover:bg-green-600 transition mb-3">
                <i class="fab fa-whatsapp mr-2"></i> Share to WhatsApp
            </a>
            <button @click="closeSuccessModal()" class="w-full text-gray-500 font-bold py-3">
                Close
            </button>
        </div>
    </div>

    <!-- Add Zone Modal -->
    <div x-show="showAddZoneModal" x-cloak class="absolute inset-0 z-50 flex items-end justify-center bg-black bg-opacity-50 transition-opacity">
        <div @click.away="showAddZoneModal = false" class="bg-white w-full rounded-t-3xl p-6 transform transition-transform shadow-2xl">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">Add Delivery Zone</h2>
                <button @click="showAddZoneModal = false" class="text-gray-500 hover:text-gray-800">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Zone Name</label>
                <input type="text" placeholder="e.g., Outside Lagos" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Delivery Fee (₦)</label>
                <input type="number" placeholder="0.00" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <button @click="showAddZoneModal = false" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
                Save Zone
            </button>
        </div>
    </div>

</div>

<style>
/* Toggle Switch Styles */
.toggle-checkbox:checked {
  right: 0;
  border-color: #2563EB;
}
.toggle-checkbox:checked + .toggle-label {
  background-color: #2563EB;
}
.toggle-checkbox {
  right: 0;
  z-index: 1;
  border-color: #e2e8f0;
  transition: all 0.3s;
}
.toggle-label {
  width: 3rem;
  height: 1.5rem;
  background-color: #cbd5e1;
  transition: all 0.3s;
}
</style>

<script>
    function dashboardFlow() {
        return {
            tab: 'home',
            orderFilter: 'new',
            showCreateLinkModal: false,
            showSuccessModal: false,
            showAddZoneModal: false,
            linkType: 'single',
            itemName: '',
            itemPrice: '',
            quantity: 1,
            isGenerating: false,
            generatedLink: '',
            copied: false,

            getPageTitle() {
                if (this.tab === 'home') return 'Dashboard';
                if (this.tab === 'orders') return 'Orders';
                if (this.tab === 'settings') return 'Settings';
            },

            openCreateLinkModal() {
                this.showCreateLinkModal = true;
                this.itemName = '';
                this.itemPrice = '';
                this.quantity = 1;
                this.isGenerating = false;
            },

            generateLink() {
                this.isGenerating = true;
                // Mock API Call
                setTimeout(() => {
                    this.isGenerating = false;
                    this.showCreateLinkModal = false;
                    this.generatedLink = 'https://shopsyn.ch/p/xyz' + Math.floor(Math.random() * 1000);
                    this.showSuccessModal = true;
                }, 800);
            },

            copyLink() {
                navigator.clipboard.writeText(this.generatedLink);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            },

            closeSuccessModal() {
                this.showSuccessModal = false;
                this.copied = false;
            }
        }
    }
</script>
@endsection
