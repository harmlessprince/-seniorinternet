@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('header')
    <div class="flex justify-between items-center w-full">
        <h1 class="text-xl font-bold text-gray-800">ShopSynch</h1>
        <div class="flex items-center space-x-3">
            <a href="#" class="text-gray-500 hover:text-gray-700">
                <i class="fa-solid fa-gear"></i>
            </a>
            <div class="w-8 h-8 bg-blue-600 rounded-full text-white flex items-center justify-center font-bold text-sm">
                CE
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="pb-20"> <!-- Padding for floating action button -->
    <!-- Quick Stats -->
    <div class="bg-blue-600 rounded-xl p-5 text-white mb-6 shadow-md">
        <p class="text-blue-100 text-sm font-medium">Total Balance</p>
        <h2 class="text-3xl font-bold mt-1">₦ 45,500<span class="text-xl text-blue-200">.00</span></h2>
        <div class="mt-4 flex justify-between items-center">
            <p class="text-xs text-blue-100"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +₦12,000 this week</p>
            <button class="bg-white text-blue-600 text-xs font-bold py-1.5 px-3 rounded-full hover:bg-gray-100 transition">
                Withdraw
            </button>
        </div>
    </div>

    <!-- Core Action -->
    <div class="mb-8 flex justify-center">
        <a href="#" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl p-4 shadow-lg flex items-center justify-center transition-transform transform hover:scale-105 active:scale-95">
            <div class="bg-white/20 rounded-full p-2 mr-3">
                <i class="fa-solid fa-link text-xl"></i>
            </div>
            <div>
                <p class="font-bold text-lg">Create Payment Link</p>
                <p class="text-xs text-indigo-100">Takes less than 10 seconds</p>
            </div>
        </a>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-end mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="#" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Item -->
            <a href="#" class="block bg-white p-4 rounded-lg shadow-sm border border-gray-100 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500 mt-0.5">Ngozi Adeleke</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">₦ 32,500</p>
                        <p class="text-xs text-gray-400 mt-1">10 mins ago</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                        Pending Fulfillment
                    </span>
                </div>
            </a>

            <!-- Order Item -->
            <a href="#" class="block bg-white p-4 rounded-lg shadow-sm border border-gray-100 hover:bg-gray-50 transition">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-gray-800">Gucci Bag Replica</p>
                        <p class="text-sm text-gray-500 mt-0.5">Tunde Bakare</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">₦ 15,000</p>
                        <p class="text-xs text-gray-400 mt-1">Yesterday</p>
                    </div>
                </div>
                <div class="mt-3 flex items-center">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                        Shipped
                    </span>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Success Modal / Drawer Overlay (Hidden by default, shown for demonstration) -->
<div class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" aria-hidden="true"></div>

    <div class="bg-white rounded-t-2xl sm:rounded-xl shadow-xl transform transition-all max-w-md w-full p-6 pb-8 text-center relative z-10 animate-slide-up sm:animate-fade-in">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6 sm:hidden"></div>

        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
            <i class="fa-solid fa-check text-2xl text-green-600"></i>
        </div>

        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-2">Link Generated Successfully!</h3>
        <p class="text-sm text-gray-500 mb-6">Your payment link is ready to be shared with your customer.</p>

        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between mb-6">
            <span class="text-sm font-mono text-gray-800 truncate mr-2">shopsyn.ch/p/xyz123</span>
            <button class="text-blue-600 hover:text-blue-800 flex-shrink-0 p-2">
                <i class="fa-regular fa-copy text-lg"></i>
            </button>
        </div>

        <button type="button" class="w-full inline-flex justify-center items-center rounded-lg border border-transparent shadow-sm px-4 py-3.5 bg-[#25D366] text-base font-medium text-white hover:bg-[#128C7E] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#25D366] sm:text-sm transition-colors">
            <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Share directly to WhatsApp
        </button>

        <button type="button" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-3 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:text-sm transition-colors">
            Done
        </button>
    </div>
</div>

<style>
    @keyframes slide-up {
        from { transform: translateY(100%); }
        to { transform: translateY(0); }
    }
    .animate-slide-up {
        animation: slide-up 0.3s ease-out forwards;
    }
</style>
@endsection

@section('footer')
<div class="flex justify-around items-center">
    <a href="#" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-clipboard-list text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-gear text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection
