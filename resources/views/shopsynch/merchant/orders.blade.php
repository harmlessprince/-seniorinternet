@extends('shopsynch.layouts.app')

@section('title', 'Orders')

@section('content')
<div class="p-6" x-data="ordersFlow()">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Orders</h1>

    <!-- Tabs -->
    <div class="flex border-b border-gray-200 mb-6">
        <button @click="tab = 'pending'" :class="{'border-black text-black': tab === 'pending', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'pending'}" class="flex-1 pb-3 text-center border-b-2 font-medium text-sm transition">
            New/Pending
        </button>
        <button @click="tab = 'shipped'" :class="{'border-black text-black': tab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'shipped'}" class="flex-1 pb-3 text-center border-b-2 font-medium text-sm transition">
            Shipped
        </button>
        <button @click="tab = 'completed'" :class="{'border-black text-black': tab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': tab !== 'completed'}" class="flex-1 pb-3 text-center border-b-2 font-medium text-sm transition">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="space-y-4">
        <template x-for="order in filteredOrders" :key="order.id">
            <div @click="openOrder(order)" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 cursor-pointer hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-bold text-gray-900 text-sm" x-text="order.item"></p>
                        <p class="text-xs text-gray-500" x-text="order.customer + ' • ' + order.time"></p>
                    </div>
                    <p class="font-bold text-gray-900 text-sm" x-text="'₦' + order.price"></p>
                </div>
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-50">
                    <span class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> <span x-text="order.location"></span></span>
                    <span x-show="order.status === 'pending'" class="text-[10px] bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium">Pending Fulfillment</span>
                    <span x-show="order.status === 'shipped'" class="text-[10px] bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium">Shipped</span>
                    <span x-show="order.status === 'completed'" class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">Completed</span>
                </div>
            </div>
        </template>

        <div x-show="filteredOrders.length === 0" class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-box-open text-gray-400 text-2xl"></i>
            </div>
            <p class="text-gray-500 text-sm">No orders found in this category.</p>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div x-show="selectedOrder" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <!-- Backdrop -->
        <div x-show="selectedOrder" x-transition.opacity @click="selectedOrder = null" class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Modal Content -->
        <div x-show="selectedOrder"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full"
             x-transition:enter-end="transform translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0"
             x-transition:leave-end="transform translate-y-full"
             class="bg-white rounded-t-2xl p-6 relative z-10 w-full max-w-md mx-auto h-[85vh] overflow-y-auto flex flex-col">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-5"></div>

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-900">Order Details</h2>
                <button @click="selectedOrder = null" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <template x-if="selectedOrder">
                <div class="flex-grow">
                    <!-- Summary -->
                    <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-100">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-500">Item</span>
                            <span class="text-sm font-semibold text-gray-900" x-text="selectedOrder.item"></span>
                        </div>
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-gray-500">Price</span>
                            <span class="text-sm font-semibold text-gray-900" x-text="'₦' + selectedOrder.price"></span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-gray-200 mt-2">
                            <span class="text-sm font-bold text-gray-900">Total Paid</span>
                            <span class="text-sm font-bold text-gray-900" x-text="'₦' + selectedOrder.price"></span>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Customer Information</h3>
                    <div class="space-y-4 mb-6">
                        <div class="flex items-start">
                            <i class="fas fa-user text-gray-400 mt-1 mr-3 w-5"></i>
                            <div>
                                <p class="text-xs text-gray-500">Full Name</p>
                                <p class="text-sm font-medium text-gray-900" x-text="selectedOrder.customer"></p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-gray-400 mt-1 mr-3 w-5"></i>
                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <p class="text-sm font-medium text-gray-900" x-text="selectedOrder.phone"></p>
                            </div>
                            <a :href="'tel:' + selectedOrder.phone" class="ml-auto text-blue-600 text-sm font-medium bg-blue-50 px-3 py-1 rounded-full">Call</a>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-5"></i>
                            <div>
                                <p class="text-xs text-gray-500">Delivery Address</p>
                                <p class="text-sm font-medium text-gray-900" x-text="selectedOrder.fullAddress"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-auto pt-6" x-show="selectedOrder.status === 'pending'">
                        <button @click="markShipped" class="w-full bg-black text-white font-semibold rounded-lg p-4 shadow-md transition transform active:scale-95 flex justify-center items-center">
                            <span x-show="!updating">Mark as Shipped</span>
                            <i x-show="updating" class="fas fa-spinner fa-spin"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('ordersFlow', () => ({
            tab: 'pending',
            selectedOrder: null,
            updating: false,
            orders: [
                { id: 1, item: 'AirForce 1 - Size 42', price: '45,000', customer: 'Ngozi A.', phone: '08012345678', time: '2 hrs ago', location: 'Lekki', fullAddress: '14 Admiralty Way, Lekki Phase 1, Lagos', status: 'pending' },
                { id: 2, item: 'iPhone 13 Pro Case', price: '5,500', customer: 'Tunde B.', phone: '08087654321', time: '5 hrs ago', location: 'Ikeja', fullAddress: '5 Allen Avenue, Ikeja, Lagos', status: 'pending' },
                { id: 3, item: 'MacBook Pro Charger', price: '25,000', customer: 'Sarah K.', phone: '08123456789', time: '1 day ago', location: 'Yaba', fullAddress: '12 Herbert Macaulay Way, Yaba, Lagos', status: 'shipped' },
                { id: 4, item: 'Nike Dunk Low', price: '60,000', customer: 'Emeka O.', phone: '09011223344', time: '3 days ago', location: 'Surulere', fullAddress: '8 Bode Thomas St, Surulere, Lagos', status: 'completed' }
            ],

            get filteredOrders() {
                return this.orders.filter(o => o.status === this.tab);
            },

            openOrder(order) {
                this.selectedOrder = order;
            },

            markShipped() {
                this.updating = true;
                setTimeout(() => {
                    this.updating = false;
                    const index = this.orders.findIndex(o => o.id === this.selectedOrder.id);
                    if (index !== -1) {
                        this.orders[index].status = 'shipped';
                    }
                    this.selectedOrder = null;
                    this.tab = 'shipped';
                }, 800);
            }
        }))
    });
</script>
@endsection

@section('navigation')
<div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-30 pb-safe">
    <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-home text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('shopsynch.orders') }}" class="flex flex-col items-center text-black">
        <i class="fas fa-receipt text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-black transition">
        <i class="fas fa-cog text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection