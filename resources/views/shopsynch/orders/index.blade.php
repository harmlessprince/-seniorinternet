@extends('shopsynch.layouts.app')

@section('content')
<div x-data="orders()" class="flex-grow flex flex-col relative pb-20">
    <div class="bg-black text-white p-6 pt-10 rounded-b-3xl shadow-md">
        <h1 class="text-2xl font-bold mb-4">Orders</h1>

        <!-- Tabs -->
        <div class="flex space-x-2 overflow-x-auto hide-scrollbar">
            <button @click="tab = 'new'" :class="tab === 'new' ? 'bg-white text-black' : 'bg-gray-800 text-gray-300'" class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                New (2)
            </button>
            <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-white text-black' : 'bg-gray-800 text-gray-300'" class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                Shipped
            </button>
            <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white text-black' : 'bg-gray-800 text-gray-300'" class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition-colors">
                Completed
            </button>
        </div>
    </div>

    <!-- Order List -->
    <div class="p-6 flex-grow overflow-y-auto space-y-4 hide-scrollbar">
        <!-- New Orders Tab -->
        <template x-if="tab === 'new'">
            <div>
                <a href="{{ route('shopsynch.orders.show', 'ord_123') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-gray-900">AirForce 1 - Size 42</p>
                            <p class="text-sm text-gray-500">Chukwuemeka O.</p>
                        </div>
                        <p class="font-bold text-green-600">₦45,000</p>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span><i class="fa-regular fa-clock mr-1"></i> 2h ago</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 font-bold rounded">PENDING</span>
                    </div>
                </a>

                <a href="{{ route('shopsynch.orders.show', 'ord_124') }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-gray-900">Nike Shorts (Pack of 3)</p>
                            <p class="text-sm text-gray-500">Bisi Adeyemi</p>
                        </div>
                        <p class="font-bold text-green-600">₦15,000</p>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span><i class="fa-regular fa-clock mr-1"></i> 5h ago</span>
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 font-bold rounded">PENDING</span>
                    </div>
                </a>
            </div>
        </template>

        <!-- Shipped Orders Tab -->
        <template x-if="tab === 'shipped'">
            <div>
                <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-4">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <p class="font-semibold text-gray-900">Gucci Bag - Black</p>
                            <p class="text-sm text-gray-500">Sarah M.</p>
                        </div>
                        <p class="font-bold text-green-600">₦85,000</p>
                    </div>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span><i class="fa-regular fa-calendar mr-1"></i> Yesterday</span>
                        <span class="px-2 py-1 bg-blue-100 text-blue-800 font-bold rounded">SHIPPED</span>
                    </div>
                </a>
            </div>
        </template>

        <!-- Completed Orders Tab -->
        <template x-if="tab === 'completed'">
            <div class="text-center py-10">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                    <i class="fa-solid fa-check-double text-2xl"></i>
                </div>
                <p class="text-gray-500">No completed orders yet.</p>
            </div>
        </template>
    </div>

    <!-- Bottom Navigation -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 flex justify-around py-4 pb-6 px-2 shadow-[0_-5px_15px_-10px_rgba(0,0,0,0.1)]">
        <a href="{{ route('shopsynch.dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-house mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.orders.index') }}" class="flex flex-col items-center text-blue-600">
            <i class="fa-solid fa-clipboard-list mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
        <a href="{{ route('shopsynch.settings.delivery') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fa-solid fa-truck mb-1"></i>
            <span class="text-[10px] font-medium">Delivery</span>
        </a>
    </div>
</div>

<script>
    function orders() {
        return {
            tab: 'new'
        }
    }
</script>
@endsection
