@extends('shopsynch.layout')

@section('title', 'Orders')

@section('header')
    <h1 class="text-xl font-bold text-gray-900">Orders</h1>
@endsection

@section('content')
<!-- Tabs -->
<div class="flex border-b border-gray-200 mb-4 sticky top-0 bg-gray-100 z-10 pt-2">
    <button class="flex-1 py-3 text-center border-b-2 border-blue-600 font-bold text-blue-600 text-sm">New (2)</button>
    <button class="flex-1 py-3 text-center border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 text-sm">Shipped</button>
    <button class="flex-1 py-3 text-center border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700 text-sm">Completed</button>
</div>

<!-- Order List -->
<div class="space-y-4">
    <!-- Order Card 1 -->
    <a href="{{ url('/shopsynch/order-details') }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:bg-gray-50 transition-colors">
        <div class="flex justify-between items-start mb-3">
            <div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
            </div>
            <span class="font-bold text-lg text-gray-900">₦45,000</span>
        </div>

        <div class="border-t border-gray-100 pt-3 flex items-center justify-between text-sm">
            <div class="flex items-center text-gray-600">
                <ion-icon name="person-outline" class="mr-1"></ion-icon>
                <span>Chinedu Okafor</span>
            </div>
            <div class="flex items-center text-gray-500 text-xs">
                <ion-icon name="time-outline" class="mr-1"></ion-icon>
                <span>10 mins ago</span>
            </div>
        </div>
    </a>

    <!-- Order Card 2 -->
    <a href="{{ url('/shopsynch/order-details') }}" class="block bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:bg-gray-50 transition-colors">
        <div class="flex justify-between items-start mb-3">
            <div>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">Pending Fulfillment</span>
                <h3 class="font-bold text-gray-900">AirPods Pro</h3>
            </div>
            <span class="font-bold text-lg text-gray-900">₦120,000</span>
        </div>

        <div class="border-t border-gray-100 pt-3 flex items-center justify-between text-sm">
            <div class="flex items-center text-gray-600">
                <ion-icon name="person-outline" class="mr-1"></ion-icon>
                <span>Sarah Lin</span>
            </div>
            <div class="flex items-center text-gray-500 text-xs">
                <ion-icon name="time-outline" class="mr-1"></ion-icon>
                <span>2 hours ago</span>
            </div>
        </div>
    </a>
</div>
@endsection

@section('bottom-nav')
    <a href="{{ url('/shopsynch/dashboard') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="home-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="{{ url('/shopsynch/orders') }}" class="flex flex-col items-center text-blue-600">
        <ion-icon name="list" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="{{ url('/shopsynch/delivery-settings') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
        <ion-icon name="bus-outline" class="text-xl mb-1"></ion-icon>
        <span class="text-[10px] font-medium">Delivery</span>
    </a>
@endsection