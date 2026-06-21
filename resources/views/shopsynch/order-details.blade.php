@extends('shopsynch.layout', ['hideNav' => true])

@section('title', 'Order Details')

@section('content')
<div x-data="{ status: '{{ $id == '123' ? 'pending' : 'shipped' }}' }" class="h-full flex flex-col bg-gray-50 pb-24">
    <!-- Header -->
    <header class="bg-white px-6 py-4 shadow-sm z-10 sticky top-0 flex items-center gap-4">
        <button onclick="window.history.back()" class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div>
            <h1 class="text-lg font-bold text-gray-900">Order #ORD-{{ $id }}</h1>
            <p class="text-xs text-gray-500">Paid • Today, 2:30 PM</p>
        </div>
    </header>

    <!-- Content -->
    <div class="p-6 space-y-6 flex-1 overflow-y-auto">

        <!-- Status Banner -->
        <div class="rounded-xl p-4 flex items-center gap-3"
             :class="status === 'pending' ? 'bg-yellow-50 border border-yellow-200' : 'bg-blue-50 border border-blue-200'">
            <div class="w-10 h-10 rounded-full flex items-center justify-center"
                 :class="status === 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-blue-100 text-blue-600'">
                 <i class="fas" :class="status === 'pending' ? 'fa-clock' : 'fa-truck'"></i>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wide"
                   :class="status === 'pending' ? 'text-yellow-700' : 'text-blue-700'"
                   x-text="status === 'pending' ? 'Pending Fulfillment' : 'Shipped'"></p>
                <p class="text-sm text-gray-600" x-text="status === 'pending' ? 'Customer is waiting for this order.' : 'Order is on its way to the customer.'"></p>
            </div>
        </div>

        <!-- Customer & Delivery -->
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-4 border-b pb-2">Customer & Delivery</h3>
            <div class="space-y-4">
                <div class="flex gap-3 items-start">
                    <i class="fas fa-user text-gray-400 mt-1"></i>
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="font-bold text-gray-900">Ngozi Adeleke</p>
                    </div>
                </div>
                <div class="flex gap-3 items-start">
                    <i class="fas fa-phone text-gray-400 mt-1"></i>
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-bold text-gray-900">0801 234 5678</p>
                    </div>
                    <a href="tel:08012345678" class="ml-auto w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-phone-alt"></i>
                    </a>
                </div>
                <div class="flex gap-3 items-start">
                    <i class="fas fa-map-marker-alt text-gray-400 mt-1"></i>
                    <div>
                        <p class="text-sm text-gray-500">Delivery Address</p>
                        <p class="font-bold text-gray-900">14 Admiralty Way</p>
                        <p class="text-sm text-gray-800">Lekki Phase 1, Lagos</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Order Summary -->
        <section class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-bold text-gray-800 mb-4 border-b pb-2">Order Summary</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-shoe-prints text-gray-500"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                            <p class="text-xs text-gray-500">Qty: 1</p>
                        </div>
                    </div>
                    <p class="font-bold text-gray-900">₦25,000</p>
                </div>
            </div>

            <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="text-gray-900 font-medium">₦25,000</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Delivery Fee (Lekki)</span>
                    <span class="text-gray-900 font-medium">₦2,500</span>
                </div>
                <div class="flex justify-between text-lg font-bold mt-2 pt-2 border-t border-gray-100">
                    <span class="text-gray-900">Total Paid</span>
                    <span class="text-blue-600">₦27,500</span>
                </div>
            </div>
        </section>

    </div>

    <!-- Sticky Action Button -->
    <div class="absolute bottom-0 left-0 w-full bg-white p-4 border-t border-gray-200 z-20" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg transition duration-200">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
