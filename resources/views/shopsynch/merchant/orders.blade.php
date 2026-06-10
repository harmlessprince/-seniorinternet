@extends('shopsynch.layouts.app')

@section('header_title', 'Orders')

@section('content')
<div class="px-4 py-4" x-data="ordersData()">

    <!-- Tabs -->
    <div class="flex bg-gray-200 p-1 rounded-xl mb-6">
        <button @click="activeTab = 'new'" :class="activeTab === 'new' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-bold rounded-lg transition-all">New</button>
        <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-bold rounded-lg transition-all">Shipped</button>
        <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'bg-white shadow text-gray-900' : 'text-gray-500'" class="flex-1 py-2 text-sm font-bold rounded-lg transition-all">Done</button>
    </div>

    <!-- Orders List -->
    <div class="space-y-4">
        <template x-for="order in filteredOrders" :key="order.id">
            <div @click="openOrder(order)" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer active:bg-gray-50">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center font-bold">
                            <span x-text="order.customerName.charAt(0)"></span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm" x-text="order.customerName"></h4>
                            <p class="text-xs text-gray-500" x-text="order.timePaid"></p>
                        </div>
                    </div>
                    <span class="font-bold text-gray-900" x-text="'₦' + order.price"></span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg text-sm flex justify-between items-center">
                    <span class="text-gray-700 truncate pr-4" x-text="order.itemName"></span>
                    <span class="text-xs font-bold px-2 py-1 rounded-md"
                          :class="{
                              'bg-yellow-100 text-yellow-800': order.status === 'new',
                              'bg-blue-100 text-blue-800': order.status === 'shipped',
                              'bg-green-100 text-green-800': order.status === 'completed'
                          }"
                          x-text="order.status.charAt(0).toUpperCase() + order.status.slice(1)">
                    </span>
                </div>
            </div>
        </template>

        <div x-show="filteredOrders.length === 0" class="text-center py-10 text-gray-500">
            No orders found in this category.
        </div>
    </div>

    <!-- Order Details Modal -->
    <div x-show="selectedOrder" style="display: none;" class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm z-50 overflow-y-auto" x-transition.opacity>
        <div class="min-h-screen flex flex-col justify-end">
            <div class="bg-white rounded-t-3xl w-full max-w-md mx-auto p-5 transform transition-transform" @click.away="selectedOrder = null">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Order Details</h3>
                    <button @click="selectedOrder = null" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <template x-if="selectedOrder">
                    <div class="space-y-6">
                        <!-- Summary -->
                        <div class="text-center pb-6 border-b border-gray-100">
                            <p class="text-gray-500 text-sm mb-1">Total Paid</p>
                            <p class="text-3xl font-bold text-gray-900 mb-2" x-text="'₦' + selectedOrder.price"></p>
                            <span class="inline-block bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full">Payment Successful</span>
                        </div>

                        <!-- Item details -->
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Item Details</p>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <p class="font-semibold text-gray-900" x-text="selectedOrder.itemName"></p>
                                <p class="text-sm text-gray-500 mt-1">Quantity: 1</p>
                            </div>
                        </div>

                        <!-- Customer Info -->
                        <div>
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Delivery Details</p>
                            <div class="bg-gray-50 rounded-xl p-4 space-y-3 text-sm">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <div>
                                        <p class="text-gray-500 text-xs">Customer Name</p>
                                        <p class="font-semibold text-gray-900" x-text="selectedOrder.customerName"></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    <div>
                                        <p class="text-gray-500 text-xs">Phone Number</p>
                                        <p class="font-semibold text-gray-900" x-text="selectedOrder.phone"></p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <div>
                                        <p class="text-gray-500 text-xs">Full Address</p>
                                        <p class="font-semibold text-gray-900" x-text="selectedOrder.address"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="pt-4" x-show="selectedOrder.status === 'new'">
                            <button @click="markShipped(selectedOrder.id)" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-lg rounded-xl px-5 py-4 shadow-md transition-colors">
                                Mark as Shipped
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>

<script>
    function ordersData() {
        return {
            activeTab: 'new',
            selectedOrder: null,
            orders: [
                { id: 1, itemName: 'AirForce 1 - Size 42', price: '45,000', customerName: 'Tayo D.', phone: '08012345678', address: '14 Allen Avenue, Ikeja, Lagos', timePaid: '2 mins ago', status: 'new' },
                { id: 2, itemName: 'Rolex Submariner Watch', price: '100,000', customerName: 'Chioma E.', phone: '09087654321', address: 'Plot 4, Admiralty Way, Lekki Phase 1, Lagos', timePaid: '1 hr ago', status: 'new' },
                { id: 3, itemName: 'Samsung S23 Ultra Case', price: '15,000', customerName: 'Ibrahim M.', phone: '08123456789', address: 'Kano Street, Garki, Abuja', timePaid: 'Yesterday', status: 'shipped' },
                { id: 4, itemName: 'MacBook Pro Charger', price: '35,000', customerName: 'Blessing O.', phone: '07011223344', address: 'GRA Phase 2, Port Harcourt', timePaid: '2 days ago', status: 'completed' },
            ],

            get filteredOrders() {
                return this.orders.filter(order => order.status === this.activeTab);
            },

            openOrder(order) {
                this.selectedOrder = order;
            },

            markShipped(orderId) {
                const orderIndex = this.orders.findIndex(o => o.id === orderId);
                if (orderIndex !== -1) {
                    this.orders[orderIndex].status = 'shipped';
                }
                this.selectedOrder = null;
                this.activeTab = 'shipped';
            }
        }
    }
</script>
@endsection
