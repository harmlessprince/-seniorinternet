@extends('layouts.shopsynch')

@section('content')
<!-- Navigation Bar -->
<nav class="bg-white border-b border-gray-200 fixed top-0 w-full max-w-[430px] z-10">
    <div class="px-4 py-3 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-gray-900 mr-4"><i class="fa-solid fa-arrow-left text-lg"></i></a>
            <h1 class="text-xl font-bold text-gray-900">Order #1042</h1>
        </div>
        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-800">
            Pending
        </span>
    </div>
</nav>

<div class="pt-20 pb-24 px-4 h-full min-h-screen">

    <!-- Order Items Summary -->
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 mb-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Items Ordered</h3>
        <div class="flex justify-between items-center mb-3">
            <div>
                <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Qty: 1</p>
            </div>
            <p class="font-medium">₦25,000</p>
        </div>
        <div class="pt-3 border-t border-gray-100 space-y-2 text-sm">
            <div class="flex justify-between text-gray-500">
                <span>Subtotal</span>
                <span>₦25,000</span>
            </div>
            <div class="flex justify-between text-gray-500">
                <span>Delivery Fee (Ikeja)</span>
                <span>₦2,500</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 text-base pt-2">
                <span>Total Paid</span>
                <span class="text-green-600">₦27,500</span>
            </div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 mb-4">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Information</h3>
        <div class="space-y-4 text-sm">
            <div class="flex items-start">
                <i class="fa-solid fa-user text-gray-400 mt-1 w-6"></i>
                <div>
                    <p class="font-medium text-gray-900">Chinedu Okafor</p>
                </div>
            </div>
            <div class="flex items-start">
                <i class="fa-brands fa-whatsapp text-green-500 mt-1 w-6 text-lg"></i>
                <div>
                    <p class="font-medium text-gray-900">+234 801 234 5678</p>
                    <a href="https://wa.me/2348012345678" class="text-xs text-green-600 font-medium">Message on WhatsApp</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Delivery Address -->
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 mb-8">
        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Address</h3>
        <div class="flex items-start text-sm">
            <i class="fa-solid fa-location-dot text-red-500 mt-1 w-6"></i>
            <div>
                <p class="font-medium text-gray-900">15 Allen Avenue,</p>
                <p class="text-gray-600">Opposite Shoprite,</p>
                <p class="text-gray-600">Ikeja, Lagos State.</p>
            </div>
        </div>
    </div>

</div>

<!-- Action Bottom Bar -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 p-4 pb-safe z-10" style="padding-bottom: env(safe-area-inset-bottom, 16px);">
    <button class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-gray-900 hover:bg-black focus:outline-none">
        <i class="fa-solid fa-check mr-2"></i> Mark as Shipped
    </button>
</div>
@endsection
