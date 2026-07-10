@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50 pb-24 relative overflow-y-auto hide-scrollbar">

    <!-- Header -->
    <div class="bg-white px-6 pt-12 pb-4 shadow-sm sticky top-0 z-10 flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('shopsynch.orders') }}" class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-xl font-bold text-gray-800">Order #8839</h1>
        </div>
        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-full">PENDING</span>
    </div>

    <!-- Content -->
    <div class="p-6 space-y-6">

        <!-- Summary Card -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-xs uppercase font-bold text-gray-400 tracking-wider mb-4">Item Details</h2>
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                    <i class="fa-solid fa-shoe-prints text-2xl"></i>
                </div>
                <div class="flex-grow">
                    <h3 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-gray-500 text-sm">Qty: 1</p>
                    <p class="font-bold text-green-600 text-lg mt-1">₦35,000</p>
                </div>
            </div>

            <hr class="my-4 border-gray-100">

            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-500">Delivery Fee</span>
                <span class="font-medium text-gray-800">₦2,500</span>
            </div>
            <div class="flex justify-between text-sm font-bold">
                <span class="text-gray-800">Total Paid</span>
                <span class="text-gray-800">₦37,500</span>
            </div>
        </div>

        <!-- Customer Card -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-xs uppercase font-bold text-gray-400 tracking-wider mb-4">Customer Info</h2>

            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-regular fa-user"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="font-bold text-gray-800">Chidi Okeke</p>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-50 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <a href="tel:08012345678" class="font-bold text-gray-800 underline decoration-gray-300">080 1234 5678</a>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Delivery Address</p>
                        <p class="font-bold text-gray-800 leading-tight">14 Herbert Macaulay Way, Yaba<br>Lagos State</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Action Footer -->
    <div x-data="{ isMarking: false }" class="absolute bottom-0 w-full p-6 bg-gradient-to-t from-white via-white to-transparent pt-12">
        <button
            @click="isMarking = true; setTimeout(() => { window.location.href = '{{ route('shopsynch.orders') }}' }, 1000)"
            class="w-full bg-gray-900 text-white font-bold text-lg py-4 rounded-xl shadow-lg transition duration-200 flex items-center justify-center hover:bg-black">

            <template x-if="!isMarking">
                <span>Mark as Shipped</span>
            </template>
            <template x-if="isMarking">
                <span><i class="fa-solid fa-spinner fa-spin mr-2"></i> Updating...</span>
            </template>
        </button>
    </div>
</div>
@endsection