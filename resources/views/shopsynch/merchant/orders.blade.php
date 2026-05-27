@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col h-full relative" x-data="{
    tab: 'new', // new, shipped, completed
    selectedOrder: null,

    orders: [
        { id: 'ORD-123', item: 'AirForce 1 - Size 42', price: '45,000', customer: 'Adebayo O.', phone: '08012345678', address: '12 Admiralty Way, Lekki Phase 1, Lagos', status: 'new', date: '2 mins ago' },
        { id: 'ORD-124', item: 'iPhone 13 Pro Case', price: '8,500', customer: 'Sarah M.', phone: '09087654321', address: '45 Allen Avenue, Ikeja, Lagos', status: 'new', date: '1 hr ago' },
        { id: 'ORD-120', item: 'Nike Joggers', price: '15,000', customer: 'Chinedu E.', phone: '07011223344', address: 'Block 2, Festac Town, Lagos', status: 'shipped', date: 'Yesterday' }
    ],

    get filteredOrders() {
        return this.orders.filter(o => o.status === this.tab);
    },

    markAsShipped() {
        if(this.selectedOrder) {
            this.selectedOrder.status = 'shipped';
            this.selectedOrder = null;
            this.tab = 'shipped';
        }
    }
}">

    <!-- Top Navigation -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 flex items-center z-10 sticky top-0">
        <a href="{{ route('shopsynch.dashboard') }}" class="text-gray-500 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div class="font-bold text-xl text-gray-900 tracking-tight">Orders</div>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-4 border-b border-gray-200 flex space-x-1">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 border-b-2 font-medium text-sm transition-colors">New</button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 border-b-2 font-medium text-sm transition-colors">Shipped</button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500'" class="flex-1 py-4 border-b-2 font-medium text-sm transition-colors">Completed</button>
    </div>

    <!-- Order List -->
    <div class="flex-1 overflow-y-auto p-4 space-y-3 pb-6">
        <template x-for="order in filteredOrders" :key="order.id">
            <div @click="selectedOrder = order" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer hover:shadow-md transition-shadow">
                <div>
                    <p class="font-medium text-gray-900" x-text="order.item"></p>
                    <p class="text-sm text-gray-500" x-text="order.date + ' • ' + order.customer"></p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600" x-text="'₦' + order.price"></p>
                    <span x-show="order.status === 'new'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                    <span x-show="order.status === 'shipped'" class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">Shipped</span>
                </div>
            </div>
        </template>

        <div x-show="filteredOrders.length === 0" class="text-center py-12 text-gray-500" style="display: none;">
            No orders found in this category.
        </div>
    </div>

    <!-- Order Details Modal -->
    <div x-show="selectedOrder" class="absolute inset-0 bg-gray-900 bg-opacity-50 z-30 flex flex-col justify-end" style="display: none;" x-transition.opacity>
        <div class="bg-white rounded-t-3xl p-6 shadow-2xl transform transition-transform" @click.away="selectedOrder = null">
            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

            <template x-if="selectedOrder">
                <div>
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900" x-text="selectedOrder.item"></h3>
                            <p class="text-sm text-gray-500" x-text="'Order ' + selectedOrder.id"></p>
                        </div>
                        <p class="font-bold text-xl text-green-600" x-text="'₦' + selectedOrder.price"></p>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 space-y-4 mb-6">
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Customer</p>
                            <p class="font-medium text-gray-900" x-text="selectedOrder.customer"></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Phone Number</p>
                            <div class="flex items-center justify-between">
                                <p class="font-medium text-gray-900" x-text="selectedOrder.phone"></p>
                                <a :href="'tel:' + selectedOrder.phone" class="text-blue-600 p-2 bg-blue-50 rounded-full">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </a>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Delivery Address</p>
                            <p class="font-medium text-gray-900" x-text="selectedOrder.address"></p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <button x-show="selectedOrder.status === 'new'" @click="markAsShipped()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition-colors text-lg">
                            Mark as Shipped
                        </button>
                        <button @click="selectedOrder = null" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-4 rounded-xl shadow-sm hover:bg-gray-50 transition-colors text-lg">
                            Close
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
@endsection
