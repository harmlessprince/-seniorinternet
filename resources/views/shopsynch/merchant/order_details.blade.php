@extends('shopsynch.layout')

@section('content')
<div x-data="{ status: '{{ $id == 1 ? 'Pending' : 'Shipped' }}', updating: false }" class="flex-grow flex flex-col relative h-screen bg-gray-50">
    <!-- Header -->
    <div class="flex items-center p-4 border-b border-gray-100 bg-white sticky top-0 z-10">
        <a href="{{ route('shopsynch.orders') }}" class="w-10 h-10 flex items-center justify-center text-gray-800">
            <i class="fa-solid fa-arrow-left text-xl"></i>
        </a>
        <h1 class="text-xl font-bold ml-2">Order #102{{ 5-$id }}</h1>
    </div>

    <div class="flex-grow overflow-y-auto p-4 pb-32 space-y-4">

        <!-- Status Banner -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
            <span class="text-gray-500 font-medium">Status</span>
            <span :class="status === 'Pending' ? 'text-yellow-600 bg-yellow-100' : 'text-green-600 bg-green-100'" class="px-3 py-1 rounded-full text-sm font-bold" x-text="status"></span>
        </div>

        <!-- Product Details -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Item Details</h3>
            <div class="flex items-center space-x-4 mb-4">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-shoe-prints text-gray-400 text-2xl"></i>
                </div>
                <div>
                    <p class="font-bold text-gray-800 text-lg">{{ $id == 1 ? 'AirForce 1 - Size 42' : 'Gucci Bag' }}</p>
                    <p class="text-gray-500">Qty: 1</p>
                </div>
            </div>
            <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Subtotal</span>
                <span class="font-medium">{{ $id == 1 ? '₦43,000' : '₦115,000' }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600 mb-3 border-b pb-3">
                <span>Delivery Fee</span>
                <span class="font-medium">{{ $id == 1 ? '₦2,000' : '₦5,000' }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-gray-800">
                <span>Total Paid</span>
                <span>{{ $id == 1 ? '₦45,000' : '₦120,000' }}</span>
            </div>
        </div>

        <!-- Customer & Delivery Info -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Delivery Information</h3>

            <div class="space-y-4">
                <div>
                    <span class="block text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Customer Name</span>
                    <p class="font-bold text-gray-800 text-lg">{{ $id == 1 ? 'John Doe' : 'Sarah Smith' }}</p>
                </div>

                <div>
                    <span class="block text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Phone Number</span>
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-gray-800 text-lg">0801 234 5678</p>
                        <a href="tel:08012345678" class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-phone"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <span class="block text-xs text-gray-500 font-medium uppercase tracking-wider mb-1">Address</span>
                    <p class="text-gray-800 font-medium leading-relaxed">
                        {{ $id == 1 ? '14 Awolowo Road, Ikeja' : 'Plot 4, Maitama District' }}<br>
                        {{ $id == 1 ? 'Lagos State' : 'Abuja, FCT' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Action -->
    <div x-show="status === 'Pending'" class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button @click="updating = true; setTimeout(() => { status = 'Shipped'; updating = false; }, 1000)" :disabled="updating" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center">
            <span x-show="!updating">Mark as Shipped</span>
            <i x-show="updating" class="fa-solid fa-spinner fa-spin"></i>
        </button>
    </div>
</div>
@endsection