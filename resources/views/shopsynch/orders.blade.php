@extends('shopsynch.layout')

@section('title', 'Orders')

@section('content')
<div class="flex flex-col h-screen" x-data="{
    activeTab: 'pending',
    showOrderModal: false,
    selectedOrder: null,

    orders: [
        { id: 'ORD-001', item: 'AirForce 1 - Size 42', price: 25000, customer: 'Chinedu Okafor', phone: '08012345678', address: '15 Ikeja Way, Ikeja, Lagos', time: 'Just now', status: 'pending' },
        { id: 'ORD-002', item: 'Nike Joggers', price: 12500, customer: 'Sarah Mensah', phone: '07087654321', address: '42 Lekki Phase 1, Eti-Osa, Lagos', time: '2 hours ago', status: 'pending' },
        { id: 'ORD-003', item: 'Rolex Watch (Replica)', price: 45000, customer: 'David Ojo', phone: '09011122233', address: '7 Yaba Road, Mainland, Lagos', time: 'Yesterday', status: 'shipped' },
        { id: 'ORD-004', item: 'Plain White Tees (3-pack)', price: 15000, customer: 'Anita Bello', phone: '08133344455', address: '12 Surulere Street, Surulere, Lagos', time: '2 days ago', status: 'completed' }
    ],

    get filteredOrders() {
        return this.orders.filter(o => o.status === this.activeTab);
    },

    openOrder(order) {
        this.selectedOrder = order;
        this.showOrderModal = true;
    },

    markAsShipped() {
        if(this.selectedOrder) {
            this.selectedOrder.status = 'shipped';
            this.showOrderModal = false;
        }
    }
}">
    <!-- Header -->
    <div class="px-6 py-4 bg-white border-b border-gray-100 flex items-center gap-4 sticky top-0 z-10">
        <a href="{{ route('shopsynch.dashboard') }}" class="p-2 -ml-2 text-gray-400 hover:text-gray-800 rounded-full transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-4 border-b border-gray-200">
        <div class="flex gap-4 overflow-x-auto hide-scrollbar">
            <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'text-blue-600 border-b-2 border-blue-600 font-bold' : 'text-gray-500 font-medium'" class="whitespace-nowrap py-4 px-2 transition-colors">New / Pending</button>
            <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'text-blue-600 border-b-2 border-blue-600 font-bold' : 'text-gray-500 font-medium'" class="whitespace-nowrap py-4 px-2 transition-colors">Shipped</button>
            <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'text-blue-600 border-b-2 border-blue-600 font-bold' : 'text-gray-500 font-medium'" class="whitespace-nowrap py-4 px-2 transition-colors">Completed</button>
        </div>
    </div>

    <!-- Content -->
    <div class="flex-1 p-4 overflow-y-auto bg-gray-50">
        <template x-if="filteredOrders.length === 0">
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <p class="text-gray-500 font-medium">No orders in this category.</p>
            </div>
        </template>

        <div class="space-y-3">
            <template x-for="order in filteredOrders" :key="order.id">
                <div @click="openOrder(order)" class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm active:scale-[0.98] transition-transform cursor-pointer">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <span class="text-xs font-bold text-gray-400 block mb-1" x-text="order.id"></span>
                            <p class="font-bold text-gray-800 text-sm" x-text="order.item"></p>
                        </div>
                        <p class="font-bold text-green-600 text-sm" x-text="'₦' + order.price.toLocaleString()"></p>
                    </div>

                    <div class="border-t border-gray-50 pt-3 flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold" x-text="order.customer.charAt(0)"></div>
                            <p class="text-xs text-gray-600 font-medium" x-text="order.customer"></p>
                        </div>
                        <p class="text-xs text-gray-400" x-text="order.time"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div x-show="showOrderModal" class="absolute inset-0 z-50 flex flex-col justify-end" x-cloak>
        <div class="absolute inset-0 bg-black/50" @click="showOrderModal = false" x-transition.opacity></div>
        <div class="bg-gray-50 rounded-t-3xl w-full h-[85vh] flex flex-col relative z-10 transform transition-transform"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="p-6 bg-white rounded-t-3xl border-b border-gray-100 flex-shrink-0 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-800">Order Details</h3>
                <button @click="showOrderModal = false" class="p-2 bg-gray-100 rounded-full text-gray-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6" x-show="selectedOrder">
                <!-- Order Summary -->
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-4">
                    <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-50">
                        <span class="text-sm font-medium text-gray-500">Order ID</span>
                        <span class="font-bold text-gray-800" x-text="selectedOrder?.id"></span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-800 font-medium" x-text="selectedOrder?.item"></span>
                        <span class="font-bold text-gray-800" x-text="'₦' + selectedOrder?.price.toLocaleString()"></span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Status</span>
                        <span class="px-2 py-1 rounded-md text-xs font-bold uppercase tracking-wide"
                              :class="{'bg-yellow-100 text-yellow-700': selectedOrder?.status === 'pending', 'bg-blue-100 text-blue-700': selectedOrder?.status === 'shipped', 'bg-green-100 text-green-700': selectedOrder?.status === 'completed'}"
                              x-text="selectedOrder?.status"></span>
                    </div>
                </div>

                <!-- Customer Details -->
                <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 ml-1">Customer Information</h4>
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                    <div>
                        <span class="text-xs text-gray-400 block mb-1">Full Name</span>
                        <p class="font-bold text-gray-800" x-text="selectedOrder?.customer"></p>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block mb-1">Phone Number</span>
                        <div class="flex justify-between items-center">
                            <p class="font-bold text-gray-800" x-text="selectedOrder?.phone"></p>
                            <a :href="'tel:' + selectedOrder?.phone" class="p-2 bg-green-50 text-green-600 rounded-full hover:bg-green-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <span class="text-xs text-gray-400 block mb-1">Delivery Address</span>
                        <p class="font-medium text-gray-800 leading-relaxed" x-text="selectedOrder?.address"></p>
                    </div>
                </div>
            </div>

            <!-- Action Area -->
            <div class="p-6 bg-white border-t border-gray-100 flex-shrink-0 pb-10" x-show="selectedOrder?.status === 'pending'">
                <button @click="markAsShipped()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-colors text-lg shadow-md flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    Mark as Shipped
                </button>
            </div>
        </div>
    </div>
</div>
<style>
    /* Hide scrollbar for Chrome, Safari and Opera */
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }
    /* Hide scrollbar for IE, Edge and Firefox */
    .hide-scrollbar {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
</style>
@endsection
