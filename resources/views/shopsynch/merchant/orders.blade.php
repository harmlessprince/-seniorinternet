@extends('shopsynch.layouts.mobile')

@section('header_title', 'Orders')

@section('header_actions')
<a href="{{ route('shopsynch.dashboard') }}" class="text-white hover:text-gray-200">
    <i class="fas fa-home text-xl"></i>
</a>
@endsection

@section('content')
<div x-data="{ tab: 'new' }" class="pb-6">
    <!-- Tabs -->
    <div class="flex bg-gray-100 rounded-lg p-1 mb-6">
        <button @click="tab = 'new'" :class="tab === 'new' ? 'bg-white shadow text-blue-600 font-bold' : 'text-gray-600'" class="flex-1 py-2 rounded-md text-sm transition-all">New</button>
        <button @click="tab = 'shipped'" :class="tab === 'shipped' ? 'bg-white shadow text-blue-600 font-bold' : 'text-gray-600'" class="flex-1 py-2 rounded-md text-sm transition-all">Shipped</button>
        <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white shadow text-blue-600 font-bold' : 'text-gray-600'" class="flex-1 py-2 rounded-md text-sm transition-all">Completed</button>
    </div>

    <!-- New Orders -->
    <div x-show="tab === 'new'" class="space-y-3">
        <a href="{{ route('shopsynch.order_details', 1) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-l-4 border-l-blue-500 border-gray-100 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-blue-100 text-blue-600 rounded-full h-10 w-10 flex items-center justify-center mr-3 font-bold">CE</div>
                <div>
                    <div class="font-bold text-gray-800">Chinedu Eze</div>
                    <div class="text-xs text-gray-500">AirForce 1 - Size 42 (x1)</div>
                    <div class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> 2 hours ago</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-gray-800">₦25,000</div>
                <div class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded-md mt-1 inline-block">Paid</div>
            </div>
        </a>
    </div>

    <!-- Shipped Orders -->
    <div x-show="tab === 'shipped'" class="space-y-3" style="display: none;">
        <a href="{{ route('shopsynch.order_details', 2) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-l-4 border-l-yellow-500 border-gray-100 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-purple-100 text-purple-600 rounded-full h-10 w-10 flex items-center justify-center mr-3 font-bold">AO</div>
                <div>
                    <div class="font-bold text-gray-800">Aisha O.</div>
                    <div class="text-xs text-gray-500">Gucci Bag (x1)</div>
                    <div class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> Yesterday</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-bold text-gray-800">₦15,000</div>
                <div class="text-xs bg-yellow-100 text-yellow-600 px-2 py-1 rounded-md mt-1 inline-block">Shipped</div>
            </div>
        </a>
    </div>

    <!-- Completed Orders -->
    <div x-show="tab === 'completed'" class="space-y-3" style="display: none;">
        <div class="text-center text-gray-500 py-10">
            <i class="fas fa-box-open text-4xl mb-3 text-gray-300"></i>
            <p>No completed orders yet.</p>
        </div>
    </div>
</div>
@endsection
