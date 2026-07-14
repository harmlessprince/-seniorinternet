@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="orders()" class="flex-grow flex flex-col relative h-full">
    <!-- Header & Tabs -->
    <div class="bg-white shadow-sm z-10 pt-6 px-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-4">Orders</h1>

        <div class="flex space-x-2 overflow-x-auto pb-2 -mx-2 px-2 scrollbar-hide">
            <button @click="activeTab = 'new'" :class="{'bg-black text-white': activeTab === 'new', 'bg-gray-100 text-gray-600': activeTab !== 'new'}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors">
                New <span class="ml-1 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full">2</span>
            </button>
            <button @click="activeTab = 'shipped'" :class="{'bg-black text-white': activeTab === 'shipped', 'bg-gray-100 text-gray-600': activeTab !== 'shipped'}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="{'bg-black text-white': activeTab === 'completed', 'bg-gray-100 text-gray-600': activeTab !== 'completed'}" class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div x-show="!selectedOrder" class="flex-grow overflow-y-auto px-6 py-4 pb-32 space-y-4">

        <!-- New Orders -->
        <template x-if="activeTab === 'new'">
            <div class="space-y-4">
                <div @click="viewOrder(1)" class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm cursor-pointer hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-gray-900">Nike AirForce 1</p>
                            <p class="text-xs text-gray-500">Today, 2:30 PM</p>
                        </div>
                        <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user text-gray-400 mr-2 w-4"></i> Samuel O.
                    </div>
                    <div class="flex items-center text-sm text-gray-600 mt-1">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2 w-4"></i> Yaba, Lagos
                    </div>
                </div>

                <div @click="viewOrder(2)" class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm cursor-pointer hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-gray-900">Apple Watch Series 7</p>
                            <p class="text-xs text-gray-500">Today, 1:15 PM</p>
                        </div>
                        <p class="font-bold text-gray-900 text-lg">₦150,000</p>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-user text-gray-400 mr-2 w-4"></i> Aisha K.
                    </div>
                    <div class="flex items-center text-sm text-gray-600 mt-1">
                        <i class="fas fa-map-marker-alt text-gray-400 mr-2 w-4"></i> Lekki Phase 1, Lagos
                    </div>
                </div>
            </div>
        </template>

        <!-- Shipped Orders -->
        <template x-if="activeTab === 'shipped'">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-truck text-gray-400 text-xl"></i>
                </div>
                <p class="text-gray-500">No shipped orders yet.</p>
            </div>
        </template>

        <!-- Completed Orders -->
        <template x-if="activeTab === 'completed'">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-check-circle text-gray-400 text-xl"></i>
                </div>
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </template>
    </div>

    <!-- Order Details Drawer -->
    <div x-show="selectedOrder" style="display: none;" class="absolute inset-0 z-40 bg-white flex flex-col">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-100 flex items-center bg-white">
            <button @click="selectedOrder = null" class="mr-4 text-gray-500 hover:text-black">
                <i class="fas fa-arrow-left text-xl"></i>
            </button>
            <h2 class="text-lg font-bold">Order Details</h2>
        </div>

        <div class="flex-grow overflow-y-auto px-6 py-6 pb-32">
            <!-- Summary -->
            <div class="bg-gray-50 rounded-xl p-5 mb-6">
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <p class="text-sm text-gray-500">Order Amount</p>
                        <p class="text-2xl font-bold">₦25,000</p>
                    </div>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Paid & Pending</span>
                </div>
                <div class="border-t border-gray-200 pt-3">
                    <p class="font-semibold text-gray-900">Nike AirForce 1</p>
                    <p class="text-sm text-gray-500">Quantity: 1</p>
                </div>
            </div>

            <!-- Customer Info -->
            <h3 class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wide">Customer Details</h3>
            <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6 space-y-3">
                <div class="flex items-start">
                    <i class="fas fa-user text-gray-400 mt-1 w-6 text-center"></i>
                    <div>
                        <p class="font-medium text-gray-900">Samuel Opeyemi</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-phone text-gray-400 mt-1 w-6 text-center"></i>
                    <div>
                        <p class="font-medium text-gray-900">08012345678</p>
                        <a href="#" class="text-blue-600 text-xs font-medium">Message on WhatsApp</a>
                    </div>
                </div>
            </div>

            <!-- Logistics Info -->
            <h3 class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wide">Delivery Address</h3>
            <div class="bg-white border border-gray-200 rounded-xl p-4 mb-6">
                <div class="flex items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1 w-6 text-center"></i>
                    <div>
                        <p class="font-medium text-gray-900">14 Herbert Macaulay Way</p>
                        <p class="text-gray-600 text-sm">Yaba, Lagos State</p>
                        <p class="text-sm text-gray-500 mt-2 font-medium">Delivery Fee Paid: ₦2,500</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 z-50">
            <button @click="markAsShipped()" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg text-lg flex justify-center items-center">
                <span x-show="!isProcessing">Mark as Shipped</span>
                <i x-show="isProcessing" class="fas fa-circle-notch fa-spin"></i>
            </button>
        </div>
    </div>

    <!-- Bottom Navigation (Hidden when viewing order) -->
    <div x-show="!selectedOrder" class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-4 flex justify-between items-center z-30">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-home mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-blue-600">
            <i class="fas fa-box mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-cog mb-1 text-lg"></i>
            <span class="text-[10px] font-medium">Settings</span>
        </a>
    </div>
</div>

<script>
    function orders() {
        return {
            activeTab: 'new',
            selectedOrder: null,
            isProcessing: false,

            viewOrder(id) {
                this.selectedOrder = id;
            },

            markAsShipped() {
                this.isProcessing = true;
                setTimeout(() => {
                    this.isProcessing = false;
                    this.selectedOrder = null;
                    this.activeTab = 'shipped';
                }, 1000);
            }
        }
    }
</script>
@endsection
