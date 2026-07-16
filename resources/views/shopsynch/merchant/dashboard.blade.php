@extends('shopsynch.layouts.app')

@section('header')
    <div class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
            JD
        </div>
        <div>
            <h1 class="text-lg font-bold text-gray-900 leading-tight">JD Sneakers</h1>
            <p class="text-xs text-gray-500">Dashboard</p>
        </div>
    </div>
    <button class="text-gray-400 hover:text-gray-600">
        <i class="fas fa-bell text-xl"></i>
    </button>
@endsection

@section('content')
<div class="px-4 py-6 pb-24" x-data="{ showCopiedToast: false }">

    <!-- Balance Card -->
    <div class="bg-gray-900 rounded-2xl p-5 text-white shadow-lg mb-8 relative overflow-hidden">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-white opacity-10"></div>

        <p class="text-gray-300 text-sm mb-1">Total Earnings (30 Days)</p>
        <h2 class="text-3xl font-bold mb-4">₦145,500</h2>

        <div class="flex justify-between items-end">
            <div class="text-sm">
                <p class="text-gray-400">Next Payout</p>
                <p class="font-semibold">Tomorrow, 9:00 AM</p>
            </div>
            <a href="{{ route('shopsynch.merchant.settings.delivery') }}" class="text-blue-300 text-sm flex items-center hover:text-blue-200">
                <i class="fas fa-cog mr-1"></i> Settings
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Quick Actions</h3>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <a href="{{ route('shopsynch.merchant.link.create') }}" class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex flex-col items-center justify-center text-center hover:bg-blue-100 transition shadow-sm">
                <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white mb-3 shadow-md">
                    <i class="fas fa-link text-lg"></i>
                </div>
                <span class="font-semibold text-blue-900 text-sm">Create Link</span>
            </a>

            <a href="{{ route('shopsynch.merchant.orders.index') }}" class="bg-gray-50 border border-gray-200 rounded-xl p-4 flex flex-col items-center justify-center text-center hover:bg-gray-100 transition shadow-sm relative">
                <!-- Notification Badge -->
                <div class="absolute top-3 right-3 w-3 h-3 bg-red-500 rounded-full border-2 border-white"></div>

                <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 mb-3">
                    <i class="fas fa-box text-lg"></i>
                </div>
                <span class="font-semibold text-gray-800 text-sm">View Orders</span>
            </a>
        </div>
    </div>

    <!-- Recent Links -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Recent Links</h3>
            <button class="text-sm text-blue-600 font-medium">View All</button>
        </div>

        <div class="space-y-3">
            <!-- Link Item 1 -->
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
                <div class="flex items-center flex-1 min-w-0 mr-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500 mr-3 flex-shrink-0">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <div class="truncate">
                        <h4 class="font-semibold text-gray-900 text-sm truncate">AirForce 1 - Size 42</h4>
                        <p class="text-xs text-gray-500">₦45,000 • 3 Sales</p>
                    </div>
                </div>
                <button
                    @click="
                        navigator.clipboard.writeText('shopsyn.ch/p/af1-42');
                        showCopiedToast = true;
                        setTimeout(() => showCopiedToast = false, 2000);
                    "
                    class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-200 flex-shrink-0 border border-gray-200"
                >
                    <i class="far fa-copy text-sm"></i>
                </button>
            </div>

            <!-- Link Item 2 -->
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex justify-between items-center">
                <div class="flex items-center flex-1 min-w-0 mr-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-500 mr-3 flex-shrink-0">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="truncate">
                        <h4 class="font-semibold text-gray-900 text-sm truncate">Vintage Graphic Tee</h4>
                        <p class="text-xs text-gray-500">₦12,000 • 1 Sale</p>
                    </div>
                </div>
                <button
                    @click="
                        navigator.clipboard.writeText('shopsyn.ch/p/tee-vtg');
                        showCopiedToast = true;
                        setTimeout(() => showCopiedToast = false, 2000);
                    "
                    class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-600 hover:bg-gray-200 flex-shrink-0 border border-gray-200"
                >
                    <i class="far fa-copy text-sm"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Action Button (FAB) inside the mobile container -->
    <a href="{{ route('shopsynch.merchant.link.create') }}" class="absolute bottom-6 right-6 w-14 h-14 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-blue-700 transition z-20 focus:outline-none focus:ring-4 focus:ring-blue-300">
        <i class="fas fa-plus text-xl"></i>
    </a>

    <!-- Toast Notification (Absolute to container) -->
    <div
        x-show="showCopiedToast"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform translate-y-2"
        x-transition:enter-end="opacity-100 transform translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 transform translate-y-0"
        x-transition:leave-end="opacity-0 transform translate-y-2"
        class="absolute bottom-24 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white px-4 py-2 rounded-full text-sm font-medium shadow-lg z-30 whitespace-nowrap"
        style="display: none;"
    >
        <i class="fas fa-check-circle mr-2 text-green-400"></i> Link copied!
    </div>
</div>
@endsection
