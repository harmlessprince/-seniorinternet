@extends('shopsynch.layouts.app')

@section('content')
<div class="flex flex-col h-screen bg-gray-50" x-data="ordersData()">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm z-10 flex items-center">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-500 hover:text-gray-800 mr-4">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white border-b border-gray-200 flex px-2 z-10">
        <button @click="activeTab = 'new'" :class="activeTab === 'new' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 font-medium'" class="flex-1 py-3 text-sm transition-colors">
            New <span class="bg-blue-100 text-blue-800 text-xs py-0.5 px-2 rounded-full ml-1">2</span>
        </button>
        <button @click="activeTab = 'shipped'" :class="activeTab === 'shipped' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 font-medium'" class="flex-1 py-3 text-sm transition-colors">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="activeTab === 'completed' ? 'border-b-2 border-blue-600 text-blue-600 font-bold' : 'text-gray-500 font-medium'" class="flex-1 py-3 text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4">

        <!-- Tab: New -->
        <template x-if="activeTab === 'new'">
            <div>
                <!-- Order Card -->
                <div @click="openOrderDetails('AirForce 1 - Size 42', '₦45,000', 'Tunde Bakare', '08012345678', '14, Allen Avenue, Ikeja, Lagos', '2 mins ago')" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4 cursor-pointer active:scale-95 transition-transform">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500 mt-1">Order #ORD-8372 • 2 mins ago</p>
                        </div>
                        <span class="font-bold text-gray-800">₦45,000</span>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg flex items-center text-sm">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex justify-center items-center text-blue-600 mr-3">
                            <i class="far fa-user"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Tunde Bakare</p>
                            <p class="text-xs text-gray-500">Ikeja, Lagos</p>
                        </div>
                    </div>
                </div>

                <!-- Order Card -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 cursor-pointer active:scale-95 transition-transform">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-bold text-gray-800">iPhone Case</p>
                            <p class="text-xs text-gray-500 mt-1">Order #ORD-8371 • 1 hour ago</p>
                        </div>
                        <span class="font-bold text-gray-800">₦5,000</span>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg flex items-center text-sm">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex justify-center items-center text-blue-600 mr-3">
                            <i class="far fa-user"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Sarah Johnson</p>
                            <p class="text-xs text-gray-500">Lekki, Lagos</p>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Tab: Shipped/Completed Empty States -->
        <template x-if="activeTab !== 'new'">
            <div class="h-full flex flex-col items-center justify-center pt-20">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex justify-center items-center text-gray-400 text-3xl mb-4">
                    <i class="fas fa-box-open"></i>
                </div>
                <p class="text-gray-500 font-medium">No orders here yet.</p>
            </div>
        </template>
    </div>

    <!-- Order Details Modal/Drawer -->
    <div x-show="selectedOrder" style="display: none;" class="absolute inset-0 z-50 flex flex-col justify-end">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="selectedOrder = null" x-transition.opacity></div>

        <div class="bg-white w-full h-[90%] rounded-t-3xl p-6 relative z-10 flex flex-col"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 flex-shrink-0"></div>

            <div class="flex-1 overflow-y-auto no-scrollbar pb-6">
                <div class="flex justify-between items-start mb-6">
                    <h2 class="text-2xl font-bold text-gray-800" x-text="orderData.item"></h2>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Paid</span>
                </div>

                <div class="space-y-6">
                    <!-- Cost Breakdown -->
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Payment Details</h3>
                        <div class="flex justify-between mb-2 text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">₦42,500</span>
                        </div>
                        <div class="flex justify-between mb-3 text-sm">
                            <span class="text-gray-600">Delivery Fee</span>
                            <span class="font-medium">₦2,500</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3 flex justify-between font-bold text-lg">
                            <span>Total Paid</span>
                            <span x-text="orderData.price"></span>
                        </div>
                    </div>

                    <!-- Customer Details -->
                    <div>
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-3">Customer Information</h3>
                        <div class="bg-white border border-gray-200 p-4 rounded-xl shadow-sm space-y-4">
                            <div class="flex items-start">
                                <i class="far fa-user text-gray-400 mt-1 w-6"></i>
                                <div>
                                    <p class="text-xs text-gray-500">Full Name</p>
                                    <p class="font-medium text-gray-800" x-text="orderData.customerName"></p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-phone-alt text-gray-400 mt-1 w-6"></i>
                                <div>
                                    <p class="text-xs text-gray-500">Phone Number</p>
                                    <p class="font-medium text-gray-800" x-text="orderData.phone"></p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-map-marker-alt text-gray-400 mt-1 w-6"></i>
                                <div>
                                    <p class="text-xs text-gray-500">Full Delivery Address</p>
                                    <p class="font-medium text-gray-800 leading-snug" x-text="orderData.address"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-100 bg-white flex-shrink-0">
                <button @click="markShipped" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-lg shadow-sm">
                    <i class="fas fa-shipping-fast mr-2"></i> Mark as Shipped
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function ordersData() {
        return {
            activeTab: 'new',
            selectedOrder: false,
            orderData: {
                item: '',
                price: '',
                customerName: '',
                phone: '',
                address: '',
                time: ''
            },

            openOrderDetails(item, price, customerName, phone, address, time) {
                this.orderData = { item, price, customerName, phone, address, time };
                this.selectedOrder = true;
            },

            markShipped() {
                this.selectedOrder = false;
                // In real app: make API call, move order to shipped tab
            }
        }
    }
</script>
@endsection
