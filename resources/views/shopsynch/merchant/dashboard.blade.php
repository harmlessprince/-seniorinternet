@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative pb-24 bg-gray-50">
    <!-- Header -->
    <div class="bg-white p-6 rounded-b-3xl shadow-sm border-b border-gray-100">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-gray-800">Hi, Jules Store</h1>
            <a href="{{ route('shopsynch.settings.delivery') }}" class="text-gray-500 hover:text-black">
                <i class="fa-solid fa-gear text-xl"></i>
            </a>
        </div>
        <div class="bg-black text-white rounded-2xl p-5 shadow-md">
            <p class="text-sm text-gray-300 mb-1">Available Balance</p>
            <h2 class="text-3xl font-bold">₦450,500.00</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="{{ route('shopsynch.orders') }}" class="text-blue-600 text-sm font-semibold">View All</a>
        </div>

        <div class="space-y-4">
            <!-- Order Card 1 -->
            <a href="{{ route('shopsynch.order_details', ['id' => 1]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-box text-gray-400"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">John Doe • 2 mins ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦45,000</p>
                    <span class="text-xs font-semibold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full">Pending</span>
                </div>
            </a>

            <!-- Order Card 2 -->
            <a href="{{ route('shopsynch.order_details', ['id' => 2]) }}" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-box text-gray-400"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Gucci Bag</p>
                        <p class="text-sm text-gray-500">Sarah Smith • 1 hr ago</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-800">₦120,000</p>
                    <span class="text-xs font-semibold text-green-600 bg-green-100 px-2 py-1 rounded-full">Shipped</span>
                </div>
            </a>
        </div>
    </div>

    <!-- FAB -->
    <a href="{{ route('shopsynch.link.create') }}" class="absolute bottom-8 right-6 bg-black text-white w-16 h-16 rounded-full flex justify-center items-center shadow-xl hover:bg-gray-800 transition-transform transform hover:scale-105 z-50">
        <i class="fa-solid fa-plus text-2xl"></i>
    </a>
</div>
@endsection