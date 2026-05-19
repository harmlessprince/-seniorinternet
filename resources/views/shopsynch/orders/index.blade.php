@extends('shopsynch.layout')

@section('title', 'Orders')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Orders</h1>
@endsection

@section('content')
<div class="mt-2 h-full flex flex-col">
    <!-- Tabs -->
    <div class="border-b border-gray-200 mb-4 sticky top-0 bg-gray-50 z-10 pt-2">
        <nav class="-mb-px flex space-x-4" aria-label="Tabs">
            <!-- Current: "border-blue-500 text-blue-600", Default: "border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" -->
            <a href="#" class="border-blue-500 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm w-1/3 text-center" aria-current="page">
                New
                <span class="bg-blue-100 text-blue-600 ml-1 py-0.5 px-2 rounded-full text-xs">2</span>
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm w-1/3 text-center">
                Shipped
            </a>
            <a href="#" class="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm w-1/3 text-center">
                Completed
            </a>
        </nav>
    </div>

    <!-- Orders List -->
    <div class="space-y-3 pb-20">
        <!-- Order Item -->
        <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 transition relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-yellow-400"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Ord. #1042 • 10 mins ago</p>
                    <p class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</p>
                    <p class="text-sm font-medium text-gray-600 mt-1">
                        <i class="fa-regular fa-user mr-1"></i> Ngozi Adeleke
                    </p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-lg">₦ 32,500</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mt-2">
                        Pending
                    </span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center text-sm text-gray-500">
                <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Ikeja, Lagos
            </div>
        </a>

        <!-- Order Item -->
        <a href="#" class="block bg-white p-4 rounded-xl shadow-sm border border-gray-100 hover:bg-gray-50 transition relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-yellow-400"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Ord. #1041 • 2 hours ago</p>
                    <p class="font-bold text-gray-800 text-lg">Samsung S22 Ultra Case</p>
                    <p class="text-sm font-medium text-gray-600 mt-1">
                        <i class="fa-regular fa-user mr-1"></i> Chinedu Okafor
                    </p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600 text-lg">₦ 8,000</p>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 mt-2">
                        Pending
                    </span>
                </div>
            </div>
            <div class="mt-4 pt-3 border-t border-gray-100 flex items-center text-sm text-gray-500">
                <i class="fa-solid fa-location-dot mr-2 text-gray-400"></i> Lekki Phase 1, Lagos
            </div>
        </a>
    </div>
</div>
@endsection

@section('footer')
<div class="flex justify-around items-center">
    <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-house text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Home</span>
    </a>
    <a href="#" class="flex flex-col items-center text-blue-600">
        <i class="fa-solid fa-clipboard-list text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Orders</span>
    </a>
    <a href="#" class="flex flex-col items-center text-gray-400 hover:text-gray-600">
        <i class="fa-solid fa-gear text-xl mb-1"></i>
        <span class="text-[10px] font-medium">Settings</span>
    </a>
</div>
@endsection
