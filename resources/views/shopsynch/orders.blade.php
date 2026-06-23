@extends('shopsynch.layouts.app')

@section('content')
<div x-data="orders()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 py-4 border-b border-gray-200 sticky top-0 z-10">
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex bg-white px-4 pt-2 border-b border-gray-200 sticky top-14 z-10">
        <button @click="activeTab = 'pending'" :class="activeTab === 'pending' ? 'text-blue-600 border-blue-600' : 'text-gray-500 border-transparent'" class="flex-1 pb-3 text-sm font-medium border-b-2 transition-colors">
            Pending
        </button>
        <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'text-blue-600 border-blue-600' : 'text-gray-500 border-transparent'" class="flex-1 pb-3 text-sm font-medium border-b-2 transition-colors">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'text-blue-600 border-blue-600' : 'text-gray-500 border-transparent'" class="flex-1 pb-3 text-sm font-medium border-b-2 transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="px-4 py-4 flex-grow overflow-y-auto">
        <!-- Pending Tab Content -->
        <div x-show="activeTab === 'pending'" class="space-y-3">
            <template x-for="order in pendingOrders" :key="order.id">
                <div @click="openOrderDetails(order)" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center active:bg-gray-50 cursor-pointer">
                    <div class="flex items-center">
                        <div class="bg-orange-100 text-orange-600 h-10 w-10 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm" x-text="order.item"></p>
                            <p class="text-xs text-gray-500" x-text="order.customer + ' • ' + order.time"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-900 text-sm" x-text="'₦' + order.price.toLocaleString()"></p>
                        <i class="fas fa-chevron-right text-gray-300 text-xs mt-1"></i>
                    </div>
                </div>
            </template>
        </div>

        <!-- Shipped/Completed Empty States (Mocking empty for simplicity) -->
        <div x-show="activeTab !== 'pending'" class="text-center py-20">
            <div class="text-gray-300 text-5xl mb-3"><i class="fas fa-box"></i></div>
            <p class="text-gray-500 text-sm">No orders in this category yet.</p>
        </div>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-between items-center text-xs text-gray-500 z-0">
        <button @click="window.location.href = '{{ route('shopsynch.dashboard') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-home text-lg mb-1"></i>
            <span>Home</span>
        </button>
        <button class="flex flex-col items-center text-blue-600">
            <i class="fas fa-box text-lg mb-1"></i>
            <span>Orders</span>
        </button>
        <button @click="window.location.href = '{{ route('shopsynch.settings') }}'" class="flex flex-col items-center hover:text-blue-600 transition-colors">
            <i class="fas fa-cog text-lg mb-1"></i>
            <span>Settings</span>
        </button>
    </div>

    <!-- Order Details Modal Drawer -->
    <div x-show="selectedOrder !== null" x-cloak class="absolute inset-0 z-50 flex flex-col justify-end">
        <div x-show="selectedOrder !== null" x-transition.opacity @click="closeOrderDetails()" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="selectedOrder !== null"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="bg-white w-full h-[85%] rounded-t-3xl p-6 relative z-10 shadow-2xl flex flex-col">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-4"></div>

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Order Details</h3>
                <button @click="closeOrderDetails()" class="bg-gray-100 rounded-full h-8 w-8 flex items-center justify-center text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="flex-grow overflow-y-auto space-y-6" x-if="selectedOrder">

                <!-- Summary Card -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Order ID</span>
                        <span class="text-sm font-mono text-gray-900" x-text="'#' + selectedOrder?.id"></span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Item</span>
                        <span class="text-sm font-bold text-gray-900" x-text="selectedOrder?.item"></span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-500">Total Paid</span>
                        <span class="text-sm font-bold text-green-600" x-text="'₦' + selectedOrder?.price.toLocaleString()"></span>
                    </div>
                    <div class="inline-block bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded font-medium uppercase tracking-wide">
                        Pending Fulfillment
                    </div>
                </div>

                <!-- Customer Details -->
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wide">Customer Info</h4>
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-user text-gray-400 mt-1 mr-3 w-4"></i>
                            <div>
                                <p class="text-xs text-gray-500">Name</p>
                                <p class="text-sm font-medium text-gray-900" x-text="selectedOrder?.customer"></p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-phone text-gray-400 mt-1 mr-3 w-4"></i>
                            <div>
                                <p class="text-xs text-gray-500">Phone</p>
                                <p class="text-sm font-medium text-gray-900">0801 234 5678</p>
                                <a href="tel:08012345678" class="text-xs text-blue-600 mt-1 inline-block">Call Customer</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logistics Details -->
                <div>
                    <h4 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wide">Delivery Address</h4>
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm space-y-3">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-4"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900 leading-snug">
                                    No 15, Admiralty Way<br>
                                    Lekki Phase 1<br>
                                    Lagos State
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-gray-100 mt-auto">
                <button @click="markAsShipped()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-lg px-5 py-4 text-center transition-colors shadow-md">
                    Mark as Shipped
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function orders() {
        return {
            activeTab: 'pending',
            selectedOrder: null,
            pendingOrders: [
                { id: 'ORD-9823', item: 'AirForce 1 - Size 42', customer: 'Tolu O.', price: 25000, time: '2 mins ago' },
                { id: 'ORD-9822', item: 'G-Shock Watch', customer: 'Ngozi M.', price: 20500, time: '1 hour ago' },
                { id: 'ORD-9821', item: 'Nike Dunk Low', customer: 'Ibrahim S.', price: 30000, time: '3 hours ago' }
            ],

            openOrderDetails(order) {
                this.selectedOrder = order;
            },

            closeOrderDetails() {
                this.selectedOrder = null;
            },

            markAsShipped() {
                if(this.selectedOrder) {
                    // Remove from pending list
                    this.pendingOrders = this.pendingOrders.filter(o => o.id !== this.selectedOrder.id);
                    this.selectedOrder = null;
                    // In a real app, move to shipped list and call API
                }
            }
        }
    }
</script>
@endsection