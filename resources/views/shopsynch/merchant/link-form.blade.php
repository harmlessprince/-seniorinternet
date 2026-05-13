@extends('shopsynch.layout')

@section('title', 'ShopSynch - Create Link')

@section('header')
    <a href="/merchant/dashboard" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-arrow-left"></i></a>
    <h1 class="text-lg font-bold text-gray-800">New Payment Link</h1>
    <div class="w-6"></div> <!-- Spacer for centering -->
@endsection

@section('content')
<div class="p-4">
    <div class="space-y-5">
        <!-- Link Type -->
        <div class="bg-gray-50 p-1 rounded-xl flex">
            <button class="flex-1 bg-white py-2 px-3 rounded-lg shadow-sm text-sm font-bold text-gray-800 border border-gray-200">Single-Use</button>
            <button class="flex-1 py-2 px-3 rounded-lg text-sm font-medium text-gray-500">Reusable</button>
        </div>

        <!-- Product Image (Optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product Image (Optional)</label>
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center bg-gray-50 hover:bg-gray-100 cursor-pointer transition">
                <i class="fa-regular fa-image text-3xl text-gray-400 mb-2"></i>
                <p class="text-sm text-gray-500 font-medium">Tap to upload photo</p>
            </div>
        </div>

        <!-- Item Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">What are you selling?</label>
            <input type="text" placeholder="e.g., AirForce 1 - Size 42" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border text-lg">
        </div>

        <!-- Price & Quantity -->
        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Price (₦)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 font-medium">₦</span>
                    </div>
                    <input type="number" placeholder="0.00" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 pl-8 bg-gray-50 border text-lg font-bold">
                </div>
            </div>
            <div class="w-24">
                <label class="block text-sm font-medium text-gray-700 mb-1">Qty</label>
                <input type="number" value="1" min="1" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 bg-gray-50 border text-center text-lg">
            </div>
        </div>

        <!-- Delivery Notice -->
        <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-xs flex items-start">
            <i class="fa-solid fa-truck-fast mt-0.5 mr-2"></i>
            <p>Delivery fees will be added automatically at checkout based on your <a href="/merchant/settings" class="underline font-bold">Zone Settings</a>.</p>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 pb-8">
    <button onclick="generateLink()" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-transform active:scale-95 text-lg">
        Generate Link
    </button>
</div>

<!-- Success Drawer (Hidden by default) -->
<div id="success-drawer" class="fixed inset-0 z-50 hidden flex flex-col justify-end">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeDrawer()"></div>

    <!-- Drawer Content -->
    <div class="relative bg-white rounded-t-3xl p-6 pb-10 transform transition-transform duration-300 translate-y-full" id="drawer-content">
        <div class="w-12 h-1.5 bg-gray-300 rounded-full mx-auto mb-6"></div>

        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fa-solid fa-check text-3xl text-green-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Link Generated!</h2>
            <p class="text-gray-500 text-sm mt-1">Ready to share with your customer.</p>
        </div>

        <div class="bg-gray-100 p-4 rounded-xl flex items-center justify-between mb-6">
            <span class="text-gray-800 font-medium truncate mr-2" id="generated-url">shopsyn.ch/p/xyz123</span>
            <button onclick="copyLink()" class="bg-white p-2 rounded-lg shadow-sm text-gray-600 hover:text-green-600 transition" id="copy-btn">
                <i class="fa-regular fa-copy"></i>
            </button>
        </div>

        <div class="space-y-3">
            <a href="https://wa.me/?text=Pay%20securely%20for%20your%20order%20here:%20https://shopsyn.ch/p/xyz123" target="_blank" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 px-4 rounded-xl shadow-md flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-xl"></i> Share to WhatsApp
            </a>
            <a href="/merchant/dashboard" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-4 px-4 rounded-xl flex items-center justify-center">
                Back to Dashboard
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function generateLink() {
        const drawer = document.getElementById('success-drawer');
        const content = document.getElementById('drawer-content');

        drawer.classList.remove('hidden');
        // Small delay to allow display:block to apply before animation
        setTimeout(() => {
            content.classList.remove('translate-y-full');
        }, 10);
    }

    function closeDrawer() {
        const content = document.getElementById('drawer-content');
        content.classList.add('translate-y-full');

        setTimeout(() => {
            document.getElementById('success-drawer').classList.add('hidden');
        }, 300);
    }

    function copyLink() {
        // Mock copy functionality
        const btn = document.getElementById('copy-btn');
        btn.innerHTML = '<i class="fa-solid fa-check text-green-600"></i>';
        setTimeout(() => {
            btn.innerHTML = '<i class="fa-regular fa-copy"></i>';
        }, 2000);
    }
</script>
@endsection