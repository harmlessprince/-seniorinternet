@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex items-center justify-between">
    <div class="flex items-center">
        <a href="{{ route('shopsynch.orders.index') }}" class="text-gray-500 hover:text-indigo-600 mr-4">
            <i class="fa-solid fa-arrow-left text-lg"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-800">Order #ORD-9921</h1>
    </div>
    <span class="text-xs font-bold bg-yellow-100 text-yellow-700 px-2 py-1 rounded">PENDING</span>
</div>
@endsection

@section('content')
<div class="p-6 bg-gray-50 min-h-full pb-32" x-data="orderManager()">
    <!-- Order Summary -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-6">
        <h2 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Items</h2>
        <div class="flex justify-between items-center mb-3">
            <div>
                <p class="font-bold text-gray-800 text-lg">Samsung Galaxy S22</p>
                <p class="text-gray-500 text-sm">Qty: 1</p>
            </div>
            <p class="font-bold text-gray-800">₦450,000</p>
        </div>

        <div class="border-t border-gray-100 pt-3 mt-3">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-gray-500">Subtotal</span>
                <span class="text-gray-800 font-medium">₦450,000</span>
            </div>
            <div class="flex justify-between text-sm mb-3">
                <span class="text-gray-500">Delivery Fee (Lekki)</span>
                <span class="text-gray-800 font-medium">₦4,000</span>
            </div>
            <div class="flex justify-between text-lg font-bold">
                <span class="text-gray-800">Total Paid</span>
                <span class="text-green-600">₦454,000</span>
            </div>
            <div class="mt-2 text-xs text-gray-400 text-right">Paid via Paystack on Oct 24, 2:30 PM</div>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 mb-6">
        <h2 class="text-sm font-bold text-gray-500 mb-4 uppercase tracking-wider">Customer Info</h2>

        <div class="mb-4">
            <p class="text-xs text-gray-400 mb-1">Name</p>
            <p class="font-bold text-gray-800">Sarah Johnson</p>
        </div>

        <div class="mb-4 flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-400 mb-1">Phone Number</p>
                <p class="font-bold text-gray-800 text-lg">08012345678</p>
            </div>
            <a href="tel:08012345678" class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-phone"></i>
            </a>
        </div>

        <div class="mb-4">
            <p class="text-xs text-gray-400 mb-1">Email</p>
            <p class="font-bold text-gray-800">sarah.j@example.com</p>
        </div>

        <div>
            <p class="text-xs text-gray-400 mb-1">Delivery Address</p>
            <p class="font-bold text-gray-800 leading-relaxed">
                No 15, Admiralty Way,<br>
                Lekki Phase 1,<br>
                Lagos State.
            </p>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="bg-white border-t border-gray-200 p-4 z-10 sticky bottom-0 mt-auto w-full shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-data="orderManager()">
    <button @click="markShipped" :disabled="isUpdating" :class="{'opacity-50 cursor-not-allowed': isUpdating}" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition duration-200 text-lg relative">
        <span x-show="!isUpdating">Mark as Shipped</span>
        <span x-show="isUpdating"><i class="fa-solid fa-spinner fa-spin"></i> Updating...</span>
    </button>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('orderManager', () => ({
            isUpdating: false,

            markShipped() {
                this.isUpdating = true;
                setTimeout(() => {
                    // Navigate back to orders shipped tab ideally
                    window.location.href = "{{ route('shopsynch.orders.index') }}";
                }, 1000);
            }
        }))
    })
</script>
@endsection
