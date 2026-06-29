@extends('shopsynch.layout')

@section('content')
<div x-data="orderManagement()" class="flex flex-col h-full bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm flex items-center border-b border-gray-100 z-10">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="bg-white px-6 pt-2 shadow-sm mb-4">
        <div class="flex space-x-6 overflow-x-auto hide-scrollbar">
            <button @click="activeTab = 'new'" :class="{'border-b-2 border-black text-black font-bold': activeTab === 'new', 'text-gray-500 pb-3': activeTab !== 'new'}" class="pb-3 whitespace-nowrap transition-colors">
                New/Pending <span class="bg-black text-white text-xs px-2 py-0.5 rounded-full ml-1 font-normal">3</span>
            </button>
            <button @click="activeTab = 'shipped'" :class="{'border-b-2 border-black text-black font-bold': activeTab === 'shipped', 'text-gray-500 pb-3': activeTab !== 'shipped'}" class="pb-3 whitespace-nowrap transition-colors">
                Shipped
            </button>
            <button @click="activeTab = 'completed'" :class="{'border-b-2 border-black text-black font-bold': activeTab === 'completed', 'text-gray-500 pb-3': activeTab !== 'completed'}" class="pb-3 whitespace-nowrap transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="px-6 pb-20 space-y-3">
        <!-- Tab: New -->
        <template x-if="activeTab === 'new'">
            <div>
                <!-- Order Card -->
                <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded mb-2 uppercase tracking-wider">Unfulfilled</span>
                            <p class="font-bold text-gray-900">AirForce 1 - Size 42 (x1)</p>
                            <p class="text-gray-500 text-sm mt-0.5">Emmanuel Okorie</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦25,000</p>
                            <p class="text-gray-400 text-xs mt-1">10m ago</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-3 mt-2 flex items-center text-sm text-gray-600">
                        <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Ikeja, Lagos
                        <i class="fa-solid fa-chevron-right ml-auto text-gray-300"></i>
                    </div>
                </a>

                <!-- Order Card 2 -->
                <a href="{{ route('shopsynch.merchant.order-details') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-3 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded mb-2 uppercase tracking-wider">Unfulfilled</span>
                            <p class="font-bold text-gray-900">Custom T-Shirt Print (x3)</p>
                            <p class="text-gray-500 text-sm mt-0.5">Aisha Bello</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦15,000</p>
                            <p class="text-gray-400 text-xs mt-1">2h ago</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-3 mt-2 flex items-center text-sm text-gray-600">
                        <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Yaba, Lagos
                        <i class="fa-solid fa-chevron-right ml-auto text-gray-300"></i>
                    </div>
                </a>
            </div>
        </template>

        <!-- Tab: Shipped -->
        <template x-if="activeTab === 'shipped'">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-truck-fast text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-gray-900 font-bold">No shipped orders</h3>
                <p class="text-gray-500 text-sm mt-1">Orders you mark as shipped will appear here.</p>
            </div>
        </template>

        <!-- Tab: Completed -->
        <template x-if="activeTab === 'completed'">
            <div>
                 <!-- Order Card Completed -->
                 <div class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 opacity-75">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold rounded mb-2 uppercase tracking-wider">Delivered</span>
                            <p class="font-bold text-gray-900 line-through decoration-gray-300">Gucci Bag (x1)</p>
                            <p class="text-gray-500 text-sm mt-0.5">Sarah M.</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">₦50,000</p>
                            <p class="text-gray-400 text-xs mt-1">Yesterday</p>
                        </div>
                    </div>
                </div>
            </div>
        </template>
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

<script>
function orderManagement() {
    return {
        activeTab: 'new',
    }
}
</script>
@endsection
