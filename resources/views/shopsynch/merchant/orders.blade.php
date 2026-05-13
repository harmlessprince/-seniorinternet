@extends('shopsynch.layout')

@section('title', 'ShopSynch - Orders')

@section('header')
    <a href="/merchant/dashboard" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-arrow-left"></i></a>
    <h1 class="text-lg font-bold text-gray-800">Manage Orders</h1>
    <div class="w-6"></div>
@endsection

@section('content')
<div class="p-0">
    <!-- Tabs -->
    <div class="flex border-b border-gray-200 bg-white sticky top-[60px] z-10 px-2">
        <button class="flex-1 py-4 text-sm font-bold text-green-600 border-b-2 border-green-600">New (2)</button>
        <button class="flex-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-800">Shipped</button>
        <button class="flex-1 py-4 text-sm font-medium text-gray-500 hover:text-gray-800">Completed</button>
    </div>

    <!-- Order List -->
    <div class="p-4 space-y-4">

        <a href="/merchant/order-details" class="block bg-white p-4 rounded-xl shadow-sm border border-l-4 border-l-yellow-400 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-xs font-bold text-gray-400 mb-1">ORDER #8924</p>
                    <h3 class="font-bold text-gray-800 text-base">AirForce 1 - Size 42</h3>
                </div>
                <p class="font-bold text-green-600 text-lg">₦25,000</p>
            </div>

            <hr class="my-3 border-gray-100">

            <div class="flex justify-between items-center text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fa-regular fa-user mr-2 text-gray-400"></i> Chukwudi N.
                </div>
                <div class="text-gray-500 text-xs">2 hours ago</div>
            </div>
            <div class="flex items-center text-gray-600 text-sm mt-1">
                <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Ikeja, Lagos
            </div>
        </a>

        <a href="/merchant/order-details" class="block bg-white p-4 rounded-xl shadow-sm border border-l-4 border-l-yellow-400 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <p class="text-xs font-bold text-gray-400 mb-1">ORDER #8923</p>
                    <h3 class="font-bold text-gray-800 text-base">Gucci Belt</h3>
                </div>
                <p class="font-bold text-green-600 text-lg">₦45,000</p>
            </div>

            <hr class="my-3 border-gray-100">

            <div class="flex justify-between items-center text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fa-regular fa-user mr-2 text-gray-400"></i> Amina S.
                </div>
                <div class="text-gray-500 text-xs">5 hours ago</div>
            </div>
            <div class="flex items-center text-gray-600 text-sm mt-1">
                <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Lekki Phase 1, Lagos
            </div>
        </a>

    </div>
</div>
@endsection