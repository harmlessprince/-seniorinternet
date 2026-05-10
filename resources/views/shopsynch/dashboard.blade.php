@extends('layouts.shopsynch')

@section('content')
<!-- Navigation Bar (Mobile) -->
<nav class="bg-white border-b border-gray-200 fixed top-0 w-full max-w-[430px] z-10">
    <div class="px-4 py-3 flex justify-between items-center">
        <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
        <div class="flex space-x-4">
            <a href="{{ route('settings') }}" class="text-gray-500 hover:text-gray-900"><i class="fa-solid fa-gear text-lg"></i></a>
        </div>
    </div>
</nav>

<div class="pt-16 pb-24 px-4 h-full min-h-screen">
    <!-- Quick Stats -->
    <div class="bg-gray-900 text-white rounded-xl p-5 mb-6 shadow-md mt-2">
        <p class="text-sm text-gray-300 mb-1">Today's Sales</p>
        <h2 class="text-3xl font-bold mb-4">₦45,000</h2>
        <div class="flex justify-between items-center text-sm border-t border-gray-700 pt-3">
            <span>3 Orders Pending</span>
            <a href="{{ route('orders.index') }}" class="text-green-400 font-medium">View Orders <i class="fa-solid fa-arrow-right ml-1"></i></a>
        </div>
    </div>

    <!-- Create Quick Link Form -->
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 mb-8">
        <h3 class="text-lg font-semibold mb-4">Create Payment Link</h3>

        <form id="create-link-form" class="space-y-4" onsubmit="event.preventDefault(); showSuccessModal();">
            <!-- Link Type Toggle -->
            <div class="flex p-1 bg-gray-100 rounded-lg">
                <button type="button" class="w-1/2 py-2 text-sm font-medium bg-white shadow-sm rounded-md text-gray-900">Single-Use</button>
                <button type="button" class="w-1/2 py-2 text-sm font-medium text-gray-500 hover:text-gray-900">Reusable</button>
            </div>

            <!-- Item Name -->
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Item Name</label>
                <input type="text" required placeholder="e.g. AirForce 1 - Size 42" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
            </div>

            <!-- Price & Qty Row -->
            <div class="flex space-x-3">
                <div class="w-2/3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Price (₦)</label>
                    <input type="number" required placeholder="0.00" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                </div>
                <div class="w-1/3">
                    <label class="block text-xs font-medium text-gray-700 mb-1">Qty</label>
                    <input type="number" value="1" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm">
                </div>
            </div>

            <!-- Add Image -->
            <div>
                <button type="button" class="w-full py-3 border-2 border-dashed border-gray-300 rounded-lg text-sm text-gray-500 flex items-center justify-center hover:bg-gray-50">
                    <i class="fa-solid fa-camera mr-2"></i> Add Product Image (Optional)
                </button>
            </div>

            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mt-2">
                Generate Link
            </button>
        </form>
    </div>

    <!-- Recent Orders -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
            <a href="{{ route('orders.index') }}" class="text-sm text-gray-500 hover:text-gray-900">See All</a>
        </div>

        <div class="space-y-3">
            <!-- Order Card 1 -->
            <a href="{{ route('orders.show', 1) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold mr-3">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-xs text-gray-500">Chinedu Okafor • 2m ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-green-600">+₦25,000</p>
                    <p class="text-[10px] text-gray-400">Paid</p>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('orders.show', 2) }}" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold mr-3">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Samsung S21 Case</p>
                        <p class="text-xs text-gray-500">Aisha Bello • 1h ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-green-600">+₦5,000</p>
                    <p class="text-[10px] text-gray-400">Paid</p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Bottom Navigation -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 flex justify-around items-center pb-safe pt-2 px-2 z-10" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center p-2 text-green-600">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ route('orders.index') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-box text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ route('settings') }}" class="flex flex-col items-center p-2 text-gray-400 hover:text-gray-900">
        <i class="fa-solid fa-truck-fast text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
</div>

<!-- Success Modal Overlay (Hidden by default) -->
<div id="success-modal" class="fixed inset-0 z-50 hidden max-w-[430px] mx-auto">
    <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" onclick="hideSuccessModal()"></div>

    <div class="absolute bottom-0 w-full bg-white rounded-t-3xl shadow-xl transform transition-transform translate-y-0 p-6 flex flex-col items-center">
        <div class="w-12 h-1 bg-gray-300 rounded-full mb-6"></div>

        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
            <i class="fa-solid fa-check text-3xl text-green-600"></i>
        </div>

        <h3 class="text-xl font-bold text-gray-900 mb-2">Link Generated!</h3>
        <p class="text-sm text-gray-500 text-center mb-6">Share this link with your customer on WhatsApp.</p>

        <div class="w-full bg-gray-50 p-3 rounded-lg flex items-center justify-between border border-gray-200 mb-6">
            <span class="text-sm text-gray-800 font-medium truncate mr-2" id="generated-link">shopsyn.ch/p/xyz123</span>
            <button onclick="copyLink()" id="copy-btn" class="text-gray-500 hover:text-gray-900 p-2">
                <i class="fa-regular fa-copy text-lg"></i>
            </button>
        </div>

        <a href="https://wa.me/?text=Pay%20for%20your%20order%20securely%20here:%20https://shopsyn.ch/p/xyz123" target="_blank" class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#25D366] hover:bg-green-600 focus:outline-none mb-3">
            <i class="fa-brands fa-whatsapp text-lg mr-2"></i> Share to WhatsApp
        </a>

        <button onclick="hideSuccessModal()" class="w-full py-3 text-sm font-medium text-gray-500 hover:text-gray-900">
            Done
        </button>
    </div>
</div>

<script>
    function showSuccessModal() {
        document.getElementById('success-modal').classList.remove('hidden');
    }

    function hideSuccessModal() {
        document.getElementById('success-modal').classList.add('hidden');
    }

    function copyLink() {
        const linkText = document.getElementById('generated-link').innerText;
        navigator.clipboard.writeText(linkText).then(() => {
            const btn = document.getElementById('copy-btn');
            btn.innerHTML = '<i class="fa-solid fa-check text-green-600 text-lg"></i>';
            setTimeout(() => {
                btn.innerHTML = '<i class="fa-regular fa-copy text-lg"></i>';
            }, 2000);
        });
    }
</script>
@endsection
