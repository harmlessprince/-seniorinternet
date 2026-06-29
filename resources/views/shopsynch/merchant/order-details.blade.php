@extends('shopsynch.layout')

@section('content')
<div x-data="orderDetails()" class="flex flex-col h-full bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm flex items-center border-b border-gray-100 z-10 sticky top-0">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-600 mr-4">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #ORD-9823</h1>
        <span class="ml-auto inline-block px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full uppercase tracking-wider" x-show="status === 'pending'">Unfulfilled</span>
        <span x-cloak class="ml-auto inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full uppercase tracking-wider" x-show="status === 'shipped'">Shipped</span>
    </div>

    <div class="p-6 space-y-6 pb-32">
        <!-- Transaction Summary -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Transaction Summary</h2>
            <div class="flex justify-between items-start mb-4">
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-gray-500 text-sm mt-1">Quantity: 1</p>
                </div>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>

            <div class="border-t border-gray-100 pt-3 space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee (Ikeja)</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-gray-900 pt-2">
                    <span>Total Paid</span>
                    <span>₦27,500</span>
                </div>
            </div>
        </div>

        <!-- Customer Info & Logistics -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 mr-3 shrink-0">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="font-bold text-gray-900">Emmanuel Okorie</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 mr-3 shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-bold text-gray-900">08012345678</p>
                        <a href="tel:08012345678" class="text-blue-600 text-sm font-medium mt-1 inline-block">Call Customer</a>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-500 mr-3 shrink-0">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Delivery Address</p>
                        <p class="font-bold text-gray-900 leading-snug">14 Allen Avenue,<br>Ikeja,<br>Lagos State</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Action Button -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-100 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20" x-show="status === 'pending'">
        <button @click="markAsShipped" class="w-full bg-black text-white font-bold py-4 rounded-lg text-lg hover:bg-gray-800 transition-colors flex items-center justify-center">
            <span x-show="!isProcessing">Mark as Shipped</span>
            <i x-show="isProcessing" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>
</div>

<script>
function orderDetails() {
    return {
        status: 'pending',
        isProcessing: false,

        markAsShipped() {
            this.isProcessing = true;
            // Simulate API call
            setTimeout(() => {
                this.isProcessing = false;
                this.status = 'shipped';
                // Could trigger a toast notification here
            }, 800);
        }
    }
}
</script>
@endsection
