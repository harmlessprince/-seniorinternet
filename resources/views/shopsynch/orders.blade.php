@extends('shopsynch.layout')

@section('title', 'Orders - ShopSynch')

@section('content')
<div x-data="orders()" class="flex flex-col h-full bg-gray-50 relative pb-20">

    <!-- Header -->
    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-200">
        <div class="flex items-center space-x-3 mb-4">
            <a href="/shopsynch/dashboard" class="text-gray-500 hover:text-gray-900">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        </div>

        <!-- Tabs -->
        <div class="flex space-x-4 border-b border-gray-200">
            <button @click="activeTab = 'new'" :class="activeTab === 'new' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm flex-1 text-center transition-colors">
                New <span class="bg-indigo-100 text-indigo-600 ml-1 py-0.5 px-2 rounded-full text-xs" x-text="mockOrders.filter(o => o.status === 'new').length"></span>
            </button>
            <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm flex-1 text-center transition-colors">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'" class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm flex-1 text-center transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Main Content / Order List -->
    <div class="p-4 flex-grow overflow-y-auto no-scrollbar space-y-3">
        <template x-for="order in filteredOrders" :key="order.id">
            <div @click="openOrderDetails(order)" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer hover:shadow-md transition">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm" x-text="order.itemName"></h3>
                        <p class="text-xs text-gray-500" x-text="`${order.time} • ${order.customerName}`"></p>
                    </div>
                    <p class="font-bold text-gray-900 text-sm" x-text="'₦' + order.price.toLocaleString()"></p>
                </div>
                <div class="flex items-center justify-between mt-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                          :class="{
                              'bg-blue-100 text-blue-800': order.status === 'new',
                              'bg-purple-100 text-purple-800': order.status === 'shipped',
                              'bg-green-100 text-green-800': order.status === 'completed'
                          }"
                          x-text="order.status.charAt(0).toUpperCase() + order.status.slice(1)">
                    </span>
                    <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                </div>
            </div>
        </template>

        <div x-show="filteredOrders.length === 0" class="text-center py-10 text-gray-500">
            <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
            <p>No orders found in this tab.</p>
        </div>
    </div>

    <!-- Order Details Modal (Bottom Sheet) -->
    <div x-show="selectedOrder !== null"
         style="display: none;"
         class="absolute inset-0 z-50 flex items-end justify-center bg-gray-900 bg-opacity-50"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white w-full max-h-[95%] rounded-t-3xl shadow-xl overflow-hidden flex flex-col transform transition-transform"
             @click.away="closeOrderDetails()"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <!-- Handle indicator -->
            <div class="w-full flex justify-center py-3" @click="closeOrderDetails()">
                <div class="h-1.5 w-12 bg-gray-300 rounded-full"></div>
            </div>

            <template x-if="selectedOrder">
                <div class="px-6 pb-8 overflow-y-auto no-scrollbar flex-grow">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-900" x-text="`Order #${selectedOrder.id}`"></h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                              :class="{
                                  'bg-blue-100 text-blue-800': selectedOrder.status === 'new',
                                  'bg-purple-100 text-purple-800': selectedOrder.status === 'shipped',
                                  'bg-green-100 text-green-800': selectedOrder.status === 'completed'
                              }"
                              x-text="selectedOrder.status.toUpperCase()">
                        </span>
                    </div>

                    <!-- Item Summary -->
                    <div class="bg-gray-50 p-4 rounded-xl mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Item</span>
                            <span class="text-sm font-bold text-gray-900" x-text="selectedOrder.itemName"></span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Quantity</span>
                            <span class="text-sm font-bold text-gray-900" x-text="selectedOrder.quantity"></span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-500">Amount Paid</span>
                            <span class="text-sm font-bold text-green-600" x-text="'₦' + selectedOrder.price.toLocaleString()"></span>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-gray-200 mt-2">
                            <span class="text-sm text-gray-500">Delivery Fee Paid</span>
                            <span class="text-sm font-bold text-gray-900" x-text="'₦' + selectedOrder.deliveryFee.toLocaleString()"></span>
                        </div>
                    </div>

                    <!-- Customer Info (Highlight) -->
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-3">Customer Details</h3>
                    <div class="bg-white border border-gray-200 p-4 rounded-xl shadow-sm mb-6 space-y-4">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-user text-gray-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-gray-500">Full Name</p>
                                <p class="text-sm font-bold text-gray-900" x-text="selectedOrder.customerName"></p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-phone text-gray-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <div class="flex items-center space-x-2">
                                    <p class="text-sm font-bold text-gray-900" x-text="selectedOrder.phone"></p>
                                    <a :href="'tel:' + selectedOrder.phone" class="text-indigo-600 bg-indigo-50 px-2 py-1 rounded text-xs"><i class="fas fa-phone-alt"></i> Call</a>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-map-marker-alt text-red-400 mt-1"></i>
                            <div>
                                <p class="text-xs text-gray-500">Delivery Address</p>
                                <p class="text-sm font-bold text-gray-900 leading-tight" x-text="selectedOrder.address"></p>
                                <p class="text-xs text-gray-600 mt-1" x-text="`${selectedOrder.lga}, ${selectedOrder.state}`"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="space-y-3 pt-4">
                        <template x-if="selectedOrder.status === 'new'">
                            <button @click="markAsShipped" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none transition-colors">
                                <i class="fas fa-truck mr-2"></i> Mark as Shipped
                            </button>
                        </template>
                        <template x-if="selectedOrder.status === 'shipped'">
                            <button @click="markAsCompleted" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none transition-colors">
                                <i class="fas fa-check-circle mr-2"></i> Mark as Completed
                            </button>
                        </template>

                        <a :href="'https://wa.me/' + selectedOrder.phone.replace('+', '')" target="_blank" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-bold text-white bg-[#25D366] hover:bg-[#128C7E] focus:outline-none transition-colors">
                            <i class="fab fa-whatsapp text-lg mr-2"></i> Chat with Customer
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orders', () => ({
            activeTab: 'new',
            selectedOrder: null,
            mockOrders: [
                {
                    id: '1042',
                    itemName: 'AirForce 1 - Size 42',
                    price: 25000,
                    quantity: 1,
                    deliveryFee: 2500,
                    customerName: 'Oluwaseun Adedayo',
                    phone: '+2348012345678',
                    address: 'Block A, Flat 4, 1004 Estates, Victoria Island',
                    lga: 'Eti-Osa',
                    state: 'Lagos',
                    status: 'new',
                    time: 'Just now'
                },
                {
                    id: '1041',
                    itemName: 'Nike Shorts',
                    price: 12500,
                    quantity: 2,
                    deliveryFee: 1500,
                    customerName: 'Chinedu Okoro',
                    phone: '+2348123456789',
                    address: '15 Allen Avenue, Ikeja',
                    lga: 'Ikeja',
                    state: 'Lagos',
                    status: 'new',
                    time: '2 hrs ago'
                },
                {
                    id: '1039',
                    itemName: 'Vintage Shirt',
                    price: 8000,
                    quantity: 1,
                    deliveryFee: 3000,
                    customerName: 'Amina Bello',
                    phone: '+2347098765432',
                    address: 'House 12, Gwarinpa Estate',
                    lga: 'Abuja Municipal',
                    state: 'FCT',
                    status: 'shipped',
                    time: 'Yesterday'
                },
                 {
                    id: '1020',
                    itemName: 'Gucci Belt Mock',
                    price: 15000,
                    quantity: 1,
                    deliveryFee: 2000,
                    customerName: 'Tunde Bakare',
                    phone: '+2348000000000',
                    address: '22 Bode Thomas St, Surulere',
                    lga: 'Surulere',
                    state: 'Lagos',
                    status: 'completed',
                    time: '3 days ago'
                }
            ],

            get filteredOrders() {
                return this.mockOrders.filter(order => order.status === this.activeTab);
            },

            openOrderDetails(order) {
                this.selectedOrder = order;
            },

            closeOrderDetails() {
                this.selectedOrder = null;
            },

            markAsShipped() {
                if(this.selectedOrder) {
                    this.selectedOrder.status = 'shipped';
                    this.closeOrderDetails();
                }
            },

            markAsCompleted() {
                 if(this.selectedOrder) {
                    this.selectedOrder.status = 'completed';
                    this.closeOrderDetails();
                }
            }
        }));
    });
</script>
@endsection