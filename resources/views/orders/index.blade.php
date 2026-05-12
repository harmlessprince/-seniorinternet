@extends('layouts.app')

@section('header')
    <div class="flex items-center">
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>
@endsection

@section('content')
<div class="flex flex-col h-full">
    <!-- Tabs -->
    <div class="border-b border-gray-200 bg-white px-4 sticky top-0 z-10">
        <nav class="-mb-px flex space-x-6 overflow-x-auto no-scrollbar" aria-label="Tabs">
            <a href="#" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                New/Pending <span class="ml-1 bg-blue-100 text-blue-600 py-0.5 px-2 rounded-full text-xs">2</span>
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Shipped
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                Completed
            </a>
        </nav>
    </div>

    <!-- Order List -->
    <div class="p-4 space-y-3 pb-24">
        <!-- Order Card 1 -->
        <a href="/orders/1" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative">
            <div class="absolute top-4 right-4 h-2.5 w-2.5 bg-blue-500 rounded-full"></div>
            <div class="mb-2">
                <span class="text-xs font-mono text-gray-500">ORD-5920</span>
            </div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-600 mt-1">Ngozi Adeleke</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦35,000</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-sm">
                <span class="text-gray-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    2 hours ago
                </span>
                <span class="font-medium text-blue-600 flex items-center">
                    View Details
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
        </a>

        <!-- Order Card 2 -->
        <a href="/orders/2" class="block bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
            <div class="mb-2">
                <span class="text-xs font-mono text-gray-500">ORD-5919</span>
            </div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-gray-900 text-lg">Nike Tech Fleece</p>
                    <p class="text-sm text-gray-600 mt-1">Chukwudi Obi</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900 text-lg">₦28,000</p>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center text-sm">
                <span class="text-gray-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    5 hours ago
                </span>
                <span class="font-medium text-blue-600 flex items-center">
                    View Details
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
        </a>
    </div>
</div>
@endsection

@section('nav')
    <a href="/" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="/orders" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
    <a href="/settings/delivery" class="flex flex-col items-center text-gray-500 hover:text-gray-900">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <span class="text-xs font-medium">Settings</span>
    </a>
@endsection
