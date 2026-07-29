@extends('shopsynch.layouts.app')

@section('title', 'ShopSynch - Order Details')

@section('header')
<header class="p-4 border-b border-gray-100 flex items-center bg-white sticky top-0 z-10">
    <a href="{{ route('shopsynch.orders.index') }}" class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-50 rounded-full transition-colors">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div class="ml-2">
        <h1 class="text-lg font-bold text-gray-900">Order {{ $id ?? 'ORD-1234' }}</h1>
        <p class="text-xs text-gray-500">Placed 2 mins ago</p>
    </div>
</header>
@endsection

@section('content')
<div class="p-6 flex-1 flex flex-col pb-24">

    <!-- Status Banner -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6 flex items-center">
        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mr-3 shrink-0">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div>
            <h3 class="text-sm font-bold text-yellow-800">Action Required</h3>
            <p class="text-xs text-yellow-700 mt-0.5">Please fulfill this order and mark as shipped.</p>
        </div>
    </div>

    <!-- Order Item Summary -->
    <div class="mb-8">
        <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Item Details</h3>
        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-14 h-14 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 mr-4 shrink-0">
                    <i class="fa-regular fa-image text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                </div>
            </div>
            <p class="font-bold text-gray-900">₦25,000</p>
        </div>
    </div>

    <!-- Customer Information -->
    <div class="mb-8">
        <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Customer Details</h3>
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
            <div class="p-4 border-b border-gray-100 flex items-start">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 mt-0.5 shrink-0">
                    <i class="fa-regular fa-user"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Full Name</p>
                    <p class="font-semibold text-gray-900">Sarah Jenkins</p>
                </div>
            </div>
            <div class="p-4 border-b border-gray-100 flex items-start">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 mt-0.5 shrink-0">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div class="flex-1 flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Phone Number</p>
                        <p class="font-semibold text-gray-900">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="text-blue-600 p-2 bg-blue-50 rounded-lg">
                        <i class="fa-solid fa-phone-flip"></i>
                    </a>
                </div>
            </div>
            <div class="p-4 flex items-start bg-blue-50/30">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-3 mt-0.5 shrink-0">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-0.5">Delivery Address</p>
                    <p class="font-semibold text-gray-900">14 Herbert Macaulay Way, Yaba</p>
                    <p class="text-sm text-gray-600 mt-0.5">Lagos Mainland, Lagos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary -->
    <div class="mb-8">
        <h3 class="text-sm font-bold text-gray-900 mb-3 uppercase tracking-wider">Payment Summary</h3>
        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-medium text-gray-900">₦25,000</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Delivery Fee (Lagos Mainland)</span>
                <span class="font-medium text-gray-900">₦2,500</span>
            </div>
            <div class="pt-3 border-t border-gray-200 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total Paid</span>
                <span class="font-bold text-blue-600 text-lg">₦27,500</span>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Bottom Bar -->
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 z-20">
    <button onclick="markAsShipped()" id="shipBtn" class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-xl text-lg px-5 py-4 text-center transition-colors shadow-md flex items-center justify-center">
        <i class="fa-solid fa-truck-fast mr-2"></i> Mark as Shipped
    </button>
</div>

<script>
    function markAsShipped() {
        const btn = document.getElementById('shipBtn');
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Updating...';
        btn.disabled = true;
        btn.classList.add('opacity-75');

        setTimeout(() => {
            window.location.href = "{{ route('shopsynch.orders.index') }}";
        }, 1000);
    }
</script>
@endsection
