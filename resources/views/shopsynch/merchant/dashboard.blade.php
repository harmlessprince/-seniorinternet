@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Header -->
<div class="bg-white p-4 shadow-sm flex justify-between items-center z-10 sticky top-0">
    <div class="font-bold text-xl text-primary">ShopSynch</div>
    <div class="flex space-x-4 text-gray-500">
        <a href="{{ route('shopsynch.orders') }}"><i class="fas fa-box"></i></a>
        <a href="{{ route('shopsynch.settings.delivery') }}"><i class="fas fa-cog"></i></a>
    </div>
</div>

<div class="p-4 flex-grow overflow-y-auto pb-32">
    <!-- Welcome & Balance Summary -->
    <div class="bg-primary text-white rounded-xl p-5 shadow-md mb-6">
        <p class="text-sm opacity-90">Available Balance</p>
        <h2 class="text-3xl font-bold mt-1">₦ 45,500</h2>
        <div class="mt-4 flex justify-between items-center text-sm border-t border-white/20 pt-3">
            <span>Next payout: Today</span>
            <a href="#" class="font-medium underline opacity-90">View Payouts</a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-gray-800 text-lg">Recent Money In</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-primary text-sm font-medium">See all</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <a href="{{ route('shopsynch.orders.show', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">AirForce 1</p>
                        <p class="text-xs text-gray-500">Just now • Oluwaseun</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">+₦ 25,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="{{ route('shopsynch.orders.show', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Human Hair Wig</p>
                        <p class="text-xs text-gray-500">2 hours ago • Amaka</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">+₦ 120,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">Shipped</span>
                </div>
            </a>

             <!-- Order Item -->
             <a href="{{ route('shopsynch.orders.show', 3) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between active:bg-gray-50">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-green-100 text-green-600 flex items-center justify-center mr-3">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Delivery Fee (Lekki)</p>
                        <p class="text-xs text-gray-500">Yesterday • Tunde</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">+₦ 4,500</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Completed</span>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Floating Action Button for Core Action -->
<div class="absolute bottom-6 w-full px-6 flex justify-center z-20">
    <a href="{{ route('shopsynch.link.create') }}" class="w-full bg-primary hover:bg-primary_dark text-white font-bold py-4 rounded-full shadow-lg flex items-center justify-center transition-transform transform active:scale-95 text-lg">
        <i class="fas fa-plus mr-2"></i> Create Payment Link
    </a>
</div>

@endsection
