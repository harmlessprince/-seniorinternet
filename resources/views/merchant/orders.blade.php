@extends('layouts.shopsynch')

@section('title', '| Orders')

@section('content')
<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Header -->
    <div class="bg-white px-6 py-4 shadow-sm flex items-center sticky top-0 z-10">
        <a href="/merchant/dashboard" class="mr-4 p-2 bg-gray-100 rounded-full text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    <!-- Tabs -->
    <div class="flex bg-white px-6 border-b border-gray-200">
        <button class="flex-1 py-4 font-bold text-blue-600 border-b-2 border-blue-600 text-sm">New (2)</button>
        <button class="flex-1 py-4 font-medium text-gray-500 text-sm">Shipped</button>
        <button class="flex-1 py-4 font-medium text-gray-500 text-sm">Completed</button>
    </div>

    <!-- Orders List -->
    <div class="p-6 space-y-4">
        <!-- Order Item 1 -->
        <a href="/merchant/orders/1" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <span class="text-2xl">👟</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500 mt-0.5">Sarah O. • 08012345678</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="font-bold text-lg">₦45,000</p>
                <p class="text-xs text-gray-400">2 mins ago</p>
            </div>
        </a>

        <!-- Order Item 2 -->
        <a href="/merchant/orders/2" class="block bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start mb-3">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-xl flex items-center justify-center mr-4">
                        <span class="text-2xl">👗</span>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">Summer Dress</p>
                        <p class="text-sm text-gray-500 mt-0.5">Joy A. • 09098765432</p>
                    </div>
                </div>
            </div>
            <div class="flex justify-between items-center pt-3 border-t border-gray-50">
                <p class="font-bold text-lg">₦15,000</p>
                <p class="text-xs text-gray-400">1 hr ago</p>
            </div>
        </a>
    </div>

    <!-- Bottom Nav -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 flex justify-around items-center py-3 px-6 z-20">
        <a href="/merchant/dashboard" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-[10px] font-medium mt-1">Home</span>
        </a>
        <a href="/merchant/orders" class="flex flex-col items-center text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Orders</span>
        </a>
        <a href="/merchant/settings" class="flex flex-col items-center text-gray-400 hover:text-gray-900">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span class="text-[10px] font-medium mt-1">Settings</span>
        </a>
    </div>
</div>
@endsection