@extends('shopsynch.layout')

@section('title', 'Orders - ShopSynch')

@section('content')
<div class="p-6 pb-24" x-data="ordersFlow()">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        <p class="text-sm text-gray-500 mt-1">Manage your incoming orders</p>
    </div>

    <!-- Tabs -->
    <div class="flex space-x-1 bg-gray-100 p-1 rounded-xl mb-6">
        <button @click="activeTab = 'pending'" :class="{'bg-white shadow-sm text-blue-600 font-medium': activeTab === 'pending', 'text-gray-500': activeTab !== 'pending'}" class="flex-1 py-2 rounded-lg text-sm transition-colors">Pending (2)</button>
        <button @click="activeTab = 'shipped'" :class="{'bg-white shadow-sm text-blue-600 font-medium': activeTab === 'shipped', 'text-gray-500': activeTab !== 'shipped'}" class="flex-1 py-2 rounded-lg text-sm transition-colors">Shipped (1)</button>
        <button @click="activeTab = 'completed'" :class="{'bg-white shadow-sm text-blue-600 font-medium': activeTab === 'completed', 'text-gray-500': activeTab !== 'completed'}" class="flex-1 py-2 rounded-lg text-sm transition-colors">Completed</button>
    </div>

    <!-- Order List -->
    <div class="space-y-4">

        <!-- Pending Orders -->
        <template x-if="activeTab === 'pending'">
            <div>
                <!-- Order Card 1 -->
                <div @click="openOrder({id: 'ORD-123', item: 'Nike AirForce 1', price: '₦25,000', customer: 'Jane Doe', phone: '08012345678', address: '12 Admiralty Way, Lekki Phase 1, Lagos', time: 'Just now'})" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer hover:border-blue-300 transition-colors mb-4">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-gray-900">Nike AirForce 1</p>
                            <p class="text-xs text-gray-500">Jane Doe • Just now</p>
                        </div>
                        <p class="font-bold text-blue-600">₦25,000</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-500 mt-3 pt-3 border-t border-gray-50">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Lekki Phase 1, Lagos
                    </div>
                </div>

                <!-- Order Card 2 -->
                <div @click="openOrder({id: 'ORD-124', item: 'Samsung S22 Case', price: '₦5,000', customer: 'John Smith', phone: '08123456789', address: 'Plot 4, Allen Avenue, Ikeja, Lagos', time: '2 hrs ago'})" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer hover:border-blue-300 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-gray-900">Samsung S22 Case</p>
                            <p class="text-xs text-gray-500">John Smith • 2 hrs ago</p>
                        </div>
                        <p class="font-bold text-blue-600">₦5,000</p>
                    </div>
                    <div class="flex items-center text-xs text-gray-500 mt-3 pt-3 border-t border-gray-50">
                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Ikeja, Lagos
                    </div>
                </div>
            </div>
        </template>

        <!-- Shipped Orders -->
        <template x-if="activeTab === 'shipped'">
            <div>
                 <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-bold text-gray-900">Gucci Bag Replica</p>
                            <p class="text-xs text-gray-500">Aisha Bello • Yesterday</p>
                        </div>
                        <p class="font-bold text-gray-900">₦15,000</p>
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-50 flex justify-between items-center">
                        <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-1 rounded-md">In Transit</span>
                        <span class="text-xs text-gray-500">GIG Logistics</span>
                    </div>
                </div>
            </div>
        </template>

        <!-- Completed Orders -->
        <template x-if="activeTab === 'completed'">
            <div class="text-center py-10">
                <p class="text-gray-500 text-sm">No completed orders yet.</p>
            </div>
        </template>

    </div>

    <!-- Order Detail Modal -->
    <div x-show="selectedOrder" x-cloak class="fixed inset-0 bg-black bg-opacity-50 z-40 flex flex-col justify-end max-w-md mx-auto" x-transition.opacity>
        <div class="bg-white rounded-t-3xl p-6 pb-10 w-full relative"
             x-show="selectedOrder"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             @click.away="selectedOrder = null">

            <button @click="selectedOrder = null" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <template x-if="selectedOrder">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1" x-text="'Order #' + selectedOrder.id"></h3>
                    <p class="text-sm text-gray-500 mb-6" x-text="'Paid ' + selectedOrder.time"></p>

                    <div class="bg-gray-50 p-4 rounded-xl mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600 font-medium" x-text="selectedOrder.item"></span>
                            <span class="font-bold text-gray-900" x-text="selectedOrder.price"></span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-500 border-t border-gray-200 pt-2 mt-2">
                            <span>Delivery Fee</span>
                            <span>₦2,500</span>
                        </div>
                    </div>

                    <h4 class="font-bold text-gray-800 mb-3 border-b pb-2">Customer Details</h4>
                    <div class="space-y-4 mb-8">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Name</p>
                            <p class="font-medium text-gray-900" x-text="selectedOrder.customer"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Phone Number</p>
                            <div class="flex items-center justify-between">
                                <p class="font-medium text-gray-900" x-text="selectedOrder.phone"></p>
                                <a :href="'tel:' + selectedOrder.phone" class="text-blue-600 text-sm font-medium flex items-center bg-blue-50 px-3 py-1 rounded-full">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    Call
                                </a>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Delivery Address</p>
                            <p class="font-medium text-gray-900" x-text="selectedOrder.address"></p>
                        </div>
                    </div>

                    <button @click="markShipped()" class="w-full bg-blue-600 text-white font-semibold py-4 rounded-xl shadow-sm hover:bg-blue-700 transition-colors">
                        Mark as Shipped
                    </button>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function ordersFlow() {
    return {
        activeTab: 'pending',
        selectedOrder: null,
        openOrder(order) {
            this.selectedOrder = order;
        },
        markShipped() {
            // Mock marking as shipped
            alert('Order marked as shipped! (Mock)');
            this.selectedOrder = null;
            this.activeTab = 'shipped';
        }
    }
}
</script>
@endsection
