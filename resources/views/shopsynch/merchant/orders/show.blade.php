@extends('shopsynch.layouts.main')

@section('title', 'Order Details')

@section('header')
    <div class="flex items-center space-x-3 w-full">
        <a href="{{ route('shopsynch.merchant.orders.index') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-lg font-bold text-gray-800 tracking-tight flex-1 text-center pr-10">Order #8A9B2C</h1>
    </div>
@endsection

@section('content')
<div x-data="{ markingAsShipped: false, shipped: false }" class="space-y-6 pb-6">

    <!-- Status Banner -->
    <div :class="shipped ? 'bg-blue-50 border-blue-200' : 'bg-yellow-50 border-yellow-200'" class="p-4 rounded-xl border flex items-center space-x-3 transition-colors duration-300">
        <div :class="shipped ? 'bg-blue-100 text-blue-600' : 'bg-yellow-100 text-yellow-600'" class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 transition-colors duration-300">
            <i x-show="!shipped" class="fa-solid fa-box-open"></i>
            <i x-show="shipped" style="display:none;" class="fa-solid fa-truck-fast"></i>
        </div>
        <div>
            <h2 class="font-bold text-gray-900 text-sm" x-text="shipped ? 'Order Shipped' : 'Pending Fulfillment'"></h2>
            <p class="text-xs text-gray-600 mt-0.5" x-text="shipped ? 'Customer has been notified.' : 'Customer has paid. Ready to pack.'"></p>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
        <h3 class="font-bold text-gray-900 border-b border-gray-50 pb-2">Order Summary</h3>

        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden shrink-0">
                <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-gray-900 text-sm">Nike Air Force 1</h4>
                <p class="text-xs text-gray-500 mb-1">Qty: 1</p>
                <p class="font-bold text-indigo-600">₦ 35,000</p>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-50 space-y-2 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span>₦ 35,000</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Delivery Fee</span>
                <span>₦ 2,500</span>
            </div>
            <div class="flex justify-between font-bold text-gray-900 pt-2 border-t border-gray-50">
                <span>Total Paid</span>
                <span>₦ 37,500</span>
            </div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
        <div class="flex justify-between items-center border-b border-gray-50 pb-2">
            <h3 class="font-bold text-gray-900">Customer Details</h3>
            <a href="https://wa.me/2348000000000" target="_blank" class="text-green-600 text-xs font-bold flex items-center space-x-1 hover:underline">
                <i class="fa-brands fa-whatsapp"></i>
                <span>Chat</span>
            </a>
        </div>

        <div class="space-y-3">
            <div class="flex items-start space-x-3">
                <i class="fa-regular fa-user mt-1 text-gray-400 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Name</p>
                    <p class="text-sm font-semibold text-gray-900">Ibrahim Musa</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fa-solid fa-phone mt-1 text-gray-400 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Phone Number</p>
                    <p class="text-sm font-semibold text-gray-900">0800 000 0000</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fa-solid fa-location-dot mt-1 text-gray-400 w-5 text-center"></i>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider font-medium">Delivery Address</p>
                    <p class="text-sm font-semibold text-gray-900 leading-relaxed">
                        15 Computer Village Road,<br>
                        Ikeja,<br>
                        Lagos State.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div x-show="!shipped" class="pt-4">
        <button @click="markingAsShipped = true; setTimeout(() => { markingAsShipped = false; shipped = true; }, 1000)"
                :disabled="markingAsShipped"
                class="w-full text-white bg-gray-900 hover:bg-black focus:ring-4 focus:ring-gray-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95 flex items-center justify-center space-x-2">
            <span x-show="!markingAsShipped">Mark as Shipped</span>
            <span x-show="markingAsShipped" style="display:none;"><i class="fa-solid fa-circle-notch fa-spin"></i> Updating...</span>
        </button>
    </div>
</div>
@endsection
