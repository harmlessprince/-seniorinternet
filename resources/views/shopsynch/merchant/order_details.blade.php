@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen relative pb-24" x-data="{ status: 'pending' }">
    <!-- Header -->
    <header class="bg-white p-6 border-b border-gray-100 flex items-center gap-4 sticky top-0 z-10">
        <a href="{{ route('shopsynch.merchant.orders') }}" class="text-gray-800 hover:text-black">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order #{{ $id ?? '1045' }}</h1>
    </header>

    <div class="p-6 space-y-6">

        <!-- Status Banner -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center justify-between" x-show="status === 'pending'">
            <div class="flex items-center gap-3">
                <div class="bg-yellow-100 p-2 rounded-full text-yellow-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-yellow-800 text-sm">Action Required</p>
                    <p class="text-xs text-yellow-700">Needs fulfillment & shipping</p>
                </div>
            </div>
        </div>

        <div class="bg-green-50 border border-green-200 rounded-xl p-4 flex items-center justify-between" x-show="status === 'shipped'" style="display: none;">
            <div class="flex items-center gap-3">
                <div class="bg-green-100 p-2 rounded-full text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-green-800 text-sm">Order Shipped</p>
                    <p class="text-xs text-green-700">On its way to the customer</p>
                </div>
            </div>
        </div>

        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Customer Details</h2>

            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div class="bg-gray-100 p-2 rounded-full text-gray-500 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 text-lg">Jane Doe</p>
                        <p class="text-sm text-gray-500">+234 801 234 5678</p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="bg-gray-100 p-2 rounded-full text-gray-500 mt-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">Delivery Address</p>
                        <p class="text-sm text-gray-600 mt-1">15 Admiralty Way, Lekki Phase 1<br>Eti-Osa LGA, Lagos State</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Order Summary</h2>

            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-gray-100 h-12 w-12 rounded-lg flex items-center justify-center text-gray-400 font-bold">1x</div>
                    <div>
                        <p class="font-bold text-gray-900">AirForce 1 - Size 42</p>
                    </div>
                </div>
                <p class="font-bold text-gray-900">₦45,000</p>
            </div>

            <div class="border-t border-gray-100 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-gray-500">
                    <span>Subtotal</span>
                    <span>₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-500">
                    <span>Delivery Fee (Lagos - Lekki)</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-900 pt-2 border-t border-gray-100">
                    <span>Total Paid</span>
                    <span>₦47,500</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Bottom Action -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 p-6 z-40" x-show="status === 'pending'">
        <button @click="status = 'shipped'" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg transition-transform active:scale-95 text-lg">
            Mark as Shipped
        </button>
    </div>
</div>
@endsection