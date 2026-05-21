@extends('shopsynch.layout')

@section('title', 'Order Details')

@section('content')
<div class="h-full flex flex-col bg-gray-50">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center sticky top-0 z-10">
        <a href="/shopsynch/orders" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Order #10024</h1>
    </header>

    <main class="flex-1 p-6 overflow-y-auto space-y-6">

        <!-- Transaction Summary -->
        <section class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Transaction Summary</h2>
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-800 font-medium">AirForce 1 - Size 42 (x1)</span>
                <span class="text-gray-900 font-bold">₦35,000</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-500">Delivery (Lagos Mainland)</span>
                <span class="text-gray-900 font-medium">₦2,500</span>
            </div>
            <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                <span class="text-lg font-bold text-gray-900">Total Paid</span>
                <span class="text-xl font-black text-green-600">₦37,500</span>
            </div>
        </section>

        <!-- Customer Info -->
        <section class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div>
                    <p class="text-xs text-gray-400 mb-1">Name</p>
                    <p class="font-semibold text-gray-900 text-lg">Chinedu Okeke</p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Phone Number</p>
                    <div class="flex justify-between items-center">
                        <p class="font-semibold text-gray-900 text-lg">0801 234 5678</p>
                        <a href="tel:08012345678" class="text-blue-600 bg-blue-50 p-2 rounded-full">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-400 mb-1">Delivery Address</p>
                    <p class="font-medium text-gray-800 leading-relaxed">
                        14 Awolowo Way,<br>
                        Ikeja, Lagos State.
                    </p>
                </div>
            </div>
        </section>

    </main>

    <!-- Action Button -->
    <div class="p-6 bg-white border-t border-gray-100">
        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg text-xl transition duration-150">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection
