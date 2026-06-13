@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-20" x-data="{ showModal: false, link: '' }">
    <!-- Header -->
    <div class="bg-white p-6 shadow-sm">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <a href="/shopsynch/settings/delivery" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </a>
        </div>
        <div class="mt-4 bg-blue-50 rounded-xl p-4 border border-blue-100">
            <p class="text-sm text-blue-800 font-medium mb-1">Today's Sales</p>
            <h2 class="text-3xl font-bold text-blue-900">₦45,000</h2>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="p-6">
        <div class="flex justify-between items-end mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Orders</h3>
            <a href="/shopsynch/orders" class="text-sm text-blue-600 font-medium">View All</a>
        </div>

        <div class="space-y-3">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer" onclick="window.location.href='/shopsynch/orders/1'">
                <div>
                    <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    <p class="text-sm text-gray-500">Chinedu Okafor • 2 mins ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-green-600">₦25,000</p>
                    <span class="inline-block px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full font-medium">Pending</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center cursor-pointer" onclick="window.location.href='/shopsynch/orders/2'">
                <div>
                    <p class="font-bold text-gray-900">Gucci Bag</p>
                    <p class="text-sm text-gray-500">Amina Bello • 1 hour ago</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">₦20,000</p>
                    <span class="inline-block px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">Shipped</span>
                </div>
            </div>
        </div>
    </div>

    <!-- FAB -->
    <button @click="showModal = true" class="absolute bottom-6 right-6 bg-blue-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center hover:bg-blue-700 transition z-10 focus:outline-none">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    <!-- Create Link Modal -->
    <div x-show="showModal" style="display: none;" class="absolute inset-0 z-50 flex items-end sm:items-center bg-black bg-opacity-50">
        <div @click.away="showModal = false" class="bg-white w-full h-[85%] sm:h-auto sm:max-h-[90%] rounded-t-3xl sm:rounded-3xl p-6 flex flex-col shadow-2xl overflow-y-auto"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform translate-y-full opacity-0"
             x-transition:enter-end="transform translate-y-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0 opacity-100"
             x-transition:leave-end="transform translate-y-full opacity-0">

            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-gray-900">Create Payment Link</h3>
                <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div x-show="!link" class="space-y-4 flex-1 flex flex-col">
                <div class="flex bg-gray-100 rounded-lg p-1">
                    <button class="flex-1 py-2 bg-white rounded shadow-sm text-sm font-medium text-gray-900">Single-Use Invoice</button>
                    <button class="flex-1 py-2 text-sm font-medium text-gray-500">Reusable Link</button>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Item Name</label>
                    <input type="text" class="w-full border border-gray-300 rounded-lg p-3" placeholder="e.g. AirForce 1 - Size 42">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">₦</span>
                        </div>
                        <input type="number" class="w-full border border-gray-300 rounded-lg p-3 pl-8" placeholder="0.00">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" value="1" class="w-full border border-gray-300 rounded-lg p-3" placeholder="1">
                </div>

                <button @click="link = 'shopsyn.ch/p/xyz123'" class="w-full bg-blue-600 text-white rounded-lg p-4 font-bold text-lg hover:bg-blue-700 mt-auto">
                    Generate Link
                </button>
            </div>

            <!-- Success State -->
            <div x-show="link" class="flex-1 flex flex-col items-center justify-center text-center pb-8" style="display: none;">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Link Generated!</h3>
                <p class="text-gray-600 mb-6">Your payment link is ready to be shared.</p>

                <div class="w-full bg-gray-100 p-4 rounded-lg flex items-center justify-between mb-6">
                    <span class="text-blue-600 font-medium truncate mr-4" x-text="link"></span>
                    <button class="text-gray-500 hover:text-gray-700">Copy</button>
                </div>

                <div class="w-full space-y-3">
                    <button class="w-full bg-[#25D366] text-white rounded-lg p-4 font-bold flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                        Share directly to WhatsApp
                    </button>
                    <button @click="showModal = false; link = ''" class="w-full bg-white border-2 border-gray-200 text-gray-700 rounded-lg p-4 font-bold">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
