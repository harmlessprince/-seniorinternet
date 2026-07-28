@extends('shopsynch.layout')

@section('content')
<div x-data="{ isMarkingShipped: false, status: 'new' }" class="flex-grow flex flex-col h-screen overflow-hidden bg-gray-50">

    <!-- Header -->
    <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-white z-10 sticky top-0">
        <div class="flex items-center">
            <a href="{{ route('shopsynch.orders') }}" class="text-gray-600 mr-4">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-lg font-bold">Order #1042</h1>
        </div>
        <span x-show="status === 'new'" class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2 py-1 rounded-md">NEW</span>
        <span x-show="status === 'shipped'" class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded-md" style="display:none;">SHIPPED</span>
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow overflow-y-auto p-4 space-y-4 pb-28">

        <!-- Product Summary -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Item Purchased</h2>
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4 text-gray-500">
                    <i class="fas fa-image"></i>
                </div>
                <div class="flex-grow">
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦25,000</p>
                </div>
            </div>
            <div class="border-t border-gray-100 mt-4 pt-3 flex justify-between text-sm">
                <span class="text-gray-500">Delivery Fee</span>
                <span class="font-medium">₦2,500</span>
            </div>
            <div class="flex justify-between text-base font-bold mt-2">
                <span>Total Paid</span>
                <span class="text-green-600">₦27,500</span>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Customer Details</h2>

            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="w-8 flex justify-center text-gray-400 mt-0.5"><i class="fas fa-user"></i></div>
                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="font-medium text-gray-900">Chukwudi Nnamdi</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="w-8 flex justify-center text-gray-400 mt-0.5"><i class="fas fa-phone-alt"></i></div>
                    <div class="flex-grow">
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="font-medium text-gray-900">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-lg text-sm"><i class="fas fa-phone"></i> Call</a>
                </div>

                <div class="flex items-start">
                    <div class="w-8 flex justify-center text-gray-400 mt-0.5"><i class="fab fa-whatsapp"></i></div>
                    <div class="flex-grow">
                        <p class="text-xs text-gray-500">WhatsApp</p>
                        <p class="font-medium text-gray-900">0801 234 5678</p>
                    </div>
                    <a href="https://wa.me/2348012345678" class="text-green-600 bg-green-50 p-2 rounded-lg text-sm"><i class="fas fa-comment"></i> Chat</a>
                </div>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
            <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Address</h2>
            <div class="flex items-start">
                <div class="w-8 flex justify-center text-red-400 mt-0.5"><i class="fas fa-map-marker-alt"></i></div>
                <div>
                    <p class="font-medium text-gray-900">12, Allen Avenue</p>
                    <p class="text-sm text-gray-600">Ikeja</p>
                    <p class="text-sm text-gray-600">Lagos State</p>
                </div>
            </div>
            <button class="w-full mt-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-gray-50 hover:bg-gray-100 transition flex items-center justify-center">
                <i class="far fa-copy mr-2"></i> Copy Full Address
            </button>
        </div>

    </div>

    <!-- Fixed Bottom Action -->
    <div x-show="status === 'new'" class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button @click="isMarkingShipped = true; setTimeout(() => { status = 'shipped'; isMarkingShipped = false; }, 1000)" class="w-full bg-black text-white font-semibold py-4 rounded-lg flex justify-center items-center transition disabled:opacity-50" :disabled="isMarkingShipped">
            <span x-show="!isMarkingShipped">Mark as Shipped</span>
            <i x-show="isMarkingShipped" class="fas fa-spinner fa-spin" style="display: none;"></i>
        </button>
    </div>
</div>
@endsection
