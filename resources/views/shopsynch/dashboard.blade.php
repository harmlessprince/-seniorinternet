@extends('shopsynch.layout')

@section('title', 'Dashboard')

@section('header')
    <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold">
        JS
    </div>
@endsection

@section('content')
<!-- Welcome / Summary Card -->
<div class="bg-blue-600 text-white rounded-xl p-5 mb-6 shadow-md">
    <p class="text-blue-100 text-sm mb-1">Total Sales</p>
    <h2 class="text-3xl font-bold mb-4">₦145,000</h2>

    <div class="flex justify-between items-center text-sm border-t border-blue-500 pt-3 mt-2">
        <div>
            <span class="block text-blue-100 text-xs">Orders</span>
            <span class="font-semibold">12</span>
        </div>
        <div>
            <span class="block text-blue-100 text-xs">Pending</span>
            <span class="font-semibold">₦12,500</span>
        </div>
    </div>
</div>

<!-- Main Call to Action -->
<div class="mb-8">
    <a href="{{ url('/shopsynch/create-link') }}" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-green-600 hover:bg-green-700">
        <ion-icon name="link-outline" class="mr-2 text-2xl"></ion-icon>
        Create Payment Link
    </a>
    <p class="text-center text-gray-500 text-xs mt-2">Share on WhatsApp & Instagram</p>
</div>

<!-- Recent Orders -->
<div>
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
        <a href="{{ url('/shopsynch/orders') }}" class="text-sm text-blue-600 font-medium">View All</a>
    </div>

    <div class="space-y-3">
        <!-- Order Item -->
        <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <div class="h-10 w-10 rounded bg-gray-100 flex items-center justify-center text-gray-500 mr-3">
                    <ion-icon name="shirt-outline"></ion-icon>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">AirForce 1 - Size 42</h4>
                    <p class="text-xs text-gray-500">Just now • Chinedu Okafor</p>
                </div>
            </div>
            <div class="text-right">
                <span class="block text-sm font-bold text-gray-900">₦45,000</span>
                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800">Paid</span>
            </div>
        </div>

        <!-- Order Item -->
        <div class="bg-white p-4 rounded-lg border border-gray-100 shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <div class="h-10 w-10 rounded bg-gray-100 flex items-center justify-center text-gray-500 mr-3">
                    <ion-icon name="headset-outline"></ion-icon>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-gray-900">AirPods Pro</h4>
                    <p class="text-xs text-gray-500">2 hours ago • Sarah Lin</p>
                </div>
            </div>
            <div class="text-right">
                <span class="block text-sm font-bold text-gray-900">₦120,000</span>
                <span class="inline-block px-2 py-0.5 rounded text-[10px] font-medium bg-green-100 text-green-800">Paid</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom-nav')
    <a href="{{ url('/shopsynch/dashboard') }}" class="flex flex-col items-center text-blue-600">
        <ion-icon name="home" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ url('/shopsynch/orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="list-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ url('/shopsynch/delivery-settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="bus-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
@endsection

@section('floating-action')
    <a href="{{ url('/shopsynch/create-link') }}" class="h-14 w-14 bg-blue-600 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
        <ion-icon name="add" class="text-3xl"></ion-icon>
    </a>
@endsection