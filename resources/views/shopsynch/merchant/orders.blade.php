@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{ activeTab: 'pending' }" class="flex-1 flex flex-col h-full bg-gray-50">

    <!-- Top Navigation Bar -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="w-10 h-10 flex items-center justify-center text-gray-500 hover:text-gray-900 bg-gray-50 rounded-full mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="font-bold text-gray-900 text-lg">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-4 pt-2 border-b border-gray-200 flex space-x-6">
        <button @click="activeTab = 'pending'" :class="{'border-primary text-primary': activeTab === 'pending', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'pending'}" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors relative">
            New / Pending
            <span class="absolute top-0 -right-4 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">2</span>
        </button>
        <button @click="activeTab = 'shipped'" :class="{'border-primary text-primary': activeTab === 'shipped', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'shipped'}" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
            Shipped
        </button>
        <button @click="activeTab = 'completed'" :class="{'border-primary text-primary': activeTab === 'completed', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'completed'}" class="pb-3 px-1 border-b-2 font-medium text-sm transition-colors">
            Completed
        </button>
    </div>

    <!-- Order List -->
    <div class="flex-1 p-4 overflow-y-auto no-scrollbar space-y-4 pb-20">

        <!-- Pending Orders -->
        <div x-show="activeTab === 'pending'" x-transition.opacity class="space-y-4">

            <!-- Order Card 1 -->
            <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Summary Header -->
                <div @click="expanded = !expanded" class="p-4 flex items-center justify-between cursor-pointer active:bg-gray-50 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">#ORD-9021</p>
                            <p class="text-xs text-gray-500 mt-0.5">AirForce 1 - Size 42</p>
                        </div>
                    </div>
                    <div class="text-right flex items-center space-x-3">
                        <div>
                            <p class="font-bold text-gray-900 text-sm">₦35,000</p>
                            <p class="text-[10px] text-gray-500 mt-0.5">Paid 12m ago</p>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform text-sm" :class="{'rotate-180': expanded}"></i>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" style="display: none;" class="px-4 pb-4 pt-2 border-t border-gray-100 bg-gray-50/50">
                    <div class="space-y-3 mb-4">
                        <div>
                            <p class="text-xs text-gray-500 font-medium">Customer Details</p>
                            <p class="text-sm font-bold text-gray-900 mt-1">Ngozi Adeleke</p>
                            <div class="flex items-center space-x-2 mt-1">
                                <a href="tel:08012345678" class="text-primary text-sm font-medium"><i class="fas fa-phone mr-1"></i> 08012345678</a>
                                <span class="text-gray-300">|</span>
                                <a href="https://wa.me/2348012345678" class="text-[#25D366] text-sm font-medium"><i class="fab fa-whatsapp mr-1"></i> Chat</a>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500 font-medium mb-1">Delivery Address</p>
                            <div class="bg-white p-3 rounded-lg border border-gray-200 text-sm text-gray-800 leading-relaxed shadow-sm">
                                14 Admiralty Way, Phase 1,<br>
                                Lekki (LGA),<br>
                                Lagos State.
                            </div>
                        </div>

                        <div class="flex justify-between items-center text-sm py-1 border-b border-dashed border-gray-200">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium">₦32,500</span>
                        </div>
                        <div class="flex justify-between items-center text-sm py-1 border-b border-dashed border-gray-200">
                            <span class="text-gray-500">Delivery Fee (Lekki)</span>
                            <span class="font-medium">₦2,500</span>
                        </div>
                    </div>

                    <button class="w-full bg-gray-900 text-white font-bold py-3.5 rounded-xl shadow-md transition-transform active:scale-95 flex items-center justify-center space-x-2">
                        <i class="fas fa-truck-fast"></i>
                        <span>Mark as Shipped</span>
                    </button>
                </div>
            </div>

            <!-- Order Card 2 -->
            <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Summary Header -->
                <div @click="expanded = !expanded" class="p-4 flex items-center justify-between cursor-pointer active:bg-gray-50 transition-colors">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">#ORD-9022</p>
                            <p class="text-xs text-gray-500 mt-0.5">Custom Wig (24 inch)</p>
                        </div>
                    </div>
                    <div class="text-right flex items-center space-x-3">
                        <div>
                            <p class="font-bold text-gray-900 text-sm">₦120,000</p>
                            <p class="text-[10px] text-gray-500 mt-0.5">Paid 2h ago</p>
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform text-sm" :class="{'rotate-180': expanded}"></i>
                    </div>
                </div>

                <!-- Expanded Details -->
                <div x-show="expanded" style="display: none;" class="px-4 pb-4 pt-2 border-t border-gray-100 bg-gray-50/50">
                    <div class="space-y-3 mb-4">
                        <div>
                            <p class="text-xs text-gray-500 font-medium">Customer Details</p>
                            <p class="text-sm font-bold text-gray-900 mt-1">Sarah Johnson</p>
                            <div class="flex items-center space-x-2 mt-1">
                                <a href="tel:09098765432" class="text-primary text-sm font-medium"><i class="fas fa-phone mr-1"></i> 09098765432</a>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium mb-1">Delivery Address</p>
                            <div class="bg-white p-3 rounded-lg border border-gray-200 text-sm text-gray-800 leading-relaxed shadow-sm">
                                42 Herbert Macaulay Way,<br>
                                Yaba (LGA),<br>
                                Lagos State.
                            </div>
                        </div>
                    </div>
                    <button class="w-full bg-gray-900 text-white font-bold py-3.5 rounded-xl shadow-md transition-transform active:scale-95 flex items-center justify-center space-x-2">
                        <i class="fas fa-truck-fast"></i>
                        <span>Mark as Shipped</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- Empty State for Shipped/Completed (Mock) -->
        <div x-show="activeTab !== 'pending'" style="display: none;" class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-4">
                <i class="fas fa-inbox text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">No orders yet</h3>
            <p class="text-sm text-gray-500">Orders will appear here once processed.</p>
        </div>

    </div>
</div>
@endsection