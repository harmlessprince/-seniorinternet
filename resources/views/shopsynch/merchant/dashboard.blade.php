@extends('shopsynch.layout')

@section('title', 'ShopSynch - Dashboard')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-24">
    <!-- Header/Nav -->
    <div class="bg-white px-6 py-5 shadow-sm flex justify-between items-center z-10 sticky top-0">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Emeka's Store</h1>
            <p class="text-xs text-gray-500">Dashboard</p>
        </div>
        <a href="{{ route('shopsynch.merchant.settings') }}" class="w-10 h-10 rounded-full bg-gray-100 flex justify-center items-center text-gray-600 hover:bg-gray-200">
            <i class="fas fa-cog"></i>
        </a>
    </div>

    <div class="p-6 flex-grow overflow-y-auto">
        <!-- Balance Card -->
        <div class="bg-dark text-white rounded-2xl p-6 shadow-lg mb-8 relative overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full border-4 border-white/10"></div>

            <p class="text-gray-300 text-sm font-medium mb-1">Available Balance</p>
            <div class="flex items-end space-x-2">
                <span class="text-3xl font-bold">₦145,500</span>
                <span class="text-primary text-sm font-medium mb-1"><i class="fas fa-arrow-up mr-1"></i>+12%</span>
            </div>

            <div class="mt-6 flex space-x-3">
                <button class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-lg text-sm font-medium backdrop-blur-sm transition-colors">
                    Withdraw
                </button>
            </div>
        </div>

        <!-- Recent Orders Summary -->
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('shopsynch.merchant.orders') }}" class="text-sm text-primary font-semibold hover:underline">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-123']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:border-primary transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-500">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Nike AirForce 1</p>
                        <p class="text-xs text-gray-500">Just now • Chidi O.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦45,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-[10px] font-bold uppercase tracking-wider mt-1">Pending</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-122']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:border-primary transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-500">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Versace Shirt</p>
                        <p class="text-xs text-gray-500">2 hrs ago • Sarah M.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦15,500</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-700 rounded text-[10px] font-bold uppercase tracking-wider mt-1">Paid</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.merchant.order-details', ['id' => 'ORD-121']) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between hover:border-primary transition-colors">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-500">
                        <i class="fas fa-box"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Rolex Submariner</p>
                        <p class="text-xs text-gray-500">Yesterday • John D.</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-sm">₦85,000</p>
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded text-[10px] font-bold uppercase tracking-wider mt-1">Shipped</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Bottom Nav (Optional context for MVP) -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 px-6 py-3 flex justify-around items-center z-10 pb-6">
        <a href="{{ route('shopsynch.merchant.dashboard') }}" class="flex flex-col items-center text-primary">
            <i class="fas fa-home text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Home</span>
        </a>
        <a href="{{ route('shopsynch.merchant.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
            <i class="fas fa-list-alt text-xl mb-1"></i>
            <span class="text-[10px] font-medium">Orders</span>
        </a>
    </div>

    <!-- Floating Action Button (FAB) -->
    <a href="{{ route('shopsynch.merchant.create-link') }}" class="absolute bottom-20 right-6 w-16 h-16 bg-primary rounded-full shadow-lg flex justify-center items-center text-white hover:bg-emerald-600 hover:scale-105 transition-transform z-20 shadow-emerald-500/30">
        <i class="fas fa-plus text-2xl"></i>
    </a>
</div>
@endsection
