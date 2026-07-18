@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('content')
<div x-data="ordersData()" class="flex flex-col h-full bg-gray-50 flex-grow">

    <!-- Header -->
    <header class="pt-10 pb-4 px-6 bg-white shadow-sm relative z-10 flex items-center">
        <a href="{{ route('shopsynch.dashboard') }}" class="mr-4 text-gray-800 hover:text-black">
            <i class="fas fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Orders</h1>
    </header>

    <!-- Tabs -->
    <div class="px-6 bg-white border-b border-gray-200">
        <div class="flex space-x-6">
            <button @click="activeTab = 'new'" class="py-4 font-medium text-sm border-b-2 transition-colors relative" :class="activeTab === 'new' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'">
                New
                <span class="absolute top-3 -right-3 w-4 h-4 bg-red-500 text-white text-[10px] rounded-full flex items-center justify-center font-bold">1</span>
            </button>
            <button @click="activeTab = 'shipped'" class="py-4 font-medium text-sm border-b-2 transition-colors" :class="activeTab === 'shipped' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" class="py-4 font-medium text-sm border-b-2 transition-colors" :class="activeTab === 'completed' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700'">
                Completed
            </button>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="px-6 py-6 flex-grow overflow-y-auto">

        <!-- NEW ORDERS TAB -->
        <div x-show="activeTab === 'new'" class="space-y-4">

            <!-- Detailed Order Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex justify-between items-start bg-yellow-50/50">
                    <div>
                        <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full mb-2">Pending Fulfillment</span>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800 text-lg">₦25,000</p>
                        <p class="text-xs text-gray-500">Paid 2m ago</p>
                    </div>
                </div>

                <div class="p-4 bg-white">
                    <div class="flex items-start mb-3">
                        <i class="fas fa-user text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Chinedu Okafor</p>
                            <p class="text-sm text-primary font-medium flex items-center mt-0.5">
                                <i class="fas fa-phone-alt text-[10px] mr-1"></i> 08012345678
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-gray-400 mt-1 mr-3 w-4 text-center"></i>
                        <div>
                            <p class="text-sm text-gray-800">14 Awolowo Road, Ikoyi</p>
                            <p class="text-sm text-gray-500">Lagos State (Eti-Osa LGA)</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100 flex space-x-3">
                    <a href="tel:08012345678" class="flex-1 bg-white border border-gray-300 text-gray-700 font-bold py-2.5 px-4 rounded-xl hover:bg-gray-50 transition-all flex items-center justify-center text-sm">
                        Call
                    </a>
                    <button @click="markAsShipped" class="flex-1 bg-gray-900 text-white font-bold py-2.5 px-4 rounded-xl hover:bg-black transition-all flex items-center justify-center text-sm">
                        Mark Shipped
                    </button>
                </div>
            </div>

        </div>

        <!-- SHIPPED ORDERS TAB -->
        <div x-show="activeTab === 'shipped'" class="space-y-4" style="display: none;">
            <!-- Simple Order Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden opacity-75">
                <div class="p-4 border-b border-gray-100 flex justify-between items-start">
                    <div>
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-full mb-2">Shipped</span>
                        <p class="font-bold text-gray-800">Vintage Graphic Tee</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">₦12,500</p>
                    </div>
                </div>
                <div class="p-4 bg-white">
                    <p class="text-sm font-semibold text-gray-800 mb-1">Aisha Bello</p>
                    <p class="text-sm text-gray-500">Wuse Zone 4, Abuja</p>
                </div>
            </div>
        </div>

        <!-- COMPLETED ORDERS TAB -->
        <div x-show="activeTab === 'completed'" class="space-y-4" style="display: none;">
            <!-- Simple Order Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden opacity-75">
                <div class="p-4 border-b border-gray-100 flex justify-between items-start">
                    <div>
                        <span class="inline-block px-2 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full mb-2">Completed</span>
                        <p class="font-bold text-gray-800">Handbag Set</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">₦8,000</p>
                    </div>
                </div>
                <div class="p-4 bg-white">
                    <p class="text-sm font-semibold text-gray-800 mb-1">Grace Effiong</p>
                    <p class="text-sm text-gray-500">Uyo, Akwa Ibom</p>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function ordersData() {
        return {
            activeTab: 'new',

            markAsShipped() {
                // Mock action
                alert("Order marked as shipped!");
                this.activeTab = 'shipped';
            }
        }
    }
</script>
@endsection
