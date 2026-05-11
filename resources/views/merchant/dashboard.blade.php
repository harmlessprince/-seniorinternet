@extends('layouts.app')

@section('title', 'Dashboard - ShopSynch')

@section('content')
<!-- Header -->
<div class="bg-white px-6 py-6 border-b border-gray-200 sticky top-0 z-10">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Store</h1>
            <p class="text-sm text-green-600 font-medium">Balance: ₦145,000</p>
        </div>
        <a href="{{ route('merchant.delivery_settings') }}" class="text-gray-500 hover:text-gray-700">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        </a>
    </div>
</div>

<div class="px-6 py-8">
    <!-- Primary Action: Create Payment Link -->
    <a href="{{ route('merchant.link_create') }}" class="block w-full bg-blue-600 text-white rounded-xl shadow-lg p-6 mb-8 transform transition hover:scale-105 active:scale-95 text-center">
        <svg class="w-10 h-10 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
        <span class="block text-xl font-bold">Create Payment Link</span>
        <span class="block text-blue-100 text-sm mt-1">Get paid via WhatsApp/Insta instantly</span>
    </a>

    <!-- Recent Orders Summary -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold text-gray-900">Recent Orders</h2>
        <a href="{{ route('merchant.orders') }}" class="text-blue-600 text-sm font-medium hover:underline">View All</a>
    </div>

    <div class="space-y-4">
        <!-- Order Card -->
        <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-2 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Chima Okoro • 2 mins ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
        </div>

        <!-- Order Card -->
        <div class="bg-white border border-gray-100 rounded-xl p-4 shadow-sm flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-2 rounded-full">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="font-bold text-gray-900">Samsung S20 Case</p>
                    <p class="text-sm text-gray-500">Bisi Adeyemi • 1 hour ago</p>
                </div>
            </div>
            <div class="text-right">
                <p class="font-bold text-gray-900">₦4,500</p>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Navigation (Fixed) -->
<div class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-gray-200 flex justify-around py-3 pb-6 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
    <a href="#" class="flex flex-col items-center text-blue-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-xs font-medium">Home</span>
    </a>
    <a href="{{ route('merchant.orders') }}" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        <span class="text-xs font-medium">Orders</span>
    </a>
</div>
@endsection
