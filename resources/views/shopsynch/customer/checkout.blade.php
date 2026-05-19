@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="pb-10">
    <!-- Trust Header -->
    <div class="text-center mb-6">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-200 mb-3 text-gray-600 font-bold text-xl shadow-sm">
            CE
        </div>
        <h1 class="text-xl font-bold text-gray-900">Chuks Enterprises</h1>
        <p class="text-xs text-green-600 font-medium flex items-center justify-center mt-1">
            <i class="fa-solid fa-lock mr-1"></i> Verified Merchant
        </p>
    </div>

    <!-- Order Summary Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-6">
        <div class="p-5 flex items-start bg-gray-50 border-b border-gray-100">
            <div class="w-16 h-16 bg-white rounded-lg flex-shrink-0 flex items-center justify-center border border-gray-200 overflow-hidden shadow-sm">
                <i class="fa-solid fa-shoe-prints text-2xl text-gray-300"></i>
            </div>
            <div class="ml-4 flex-1">
                <h2 class="text-lg font-bold text-gray-800">AirForce 1 - Size 42</h2>
                <div class="mt-1 flex justify-between items-center">
                    <span class="text-sm text-gray-500">Qty: 1</span>
                    <span class="font-bold text-lg text-gray-900">₦ 30,000</span>
                </div>
            </div>
        </div>

        <div class="p-5 space-y-4">
            <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2">Where are we delivering to?</h3>

            <form action="#" class="space-y-4">
                <!-- Personal Info -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base" placeholder="Enter your full name" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base" placeholder="080..." required>
                    <p class="text-[10px] text-gray-500 mt-1">We need this to contact you for delivery.</p>
                </div>

                <!-- Logistics -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base bg-white">
                            <option>Lagos</option>
                            <option>Abuja</option>
                            <option>Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                        <select class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base bg-white">
                            <option>Ikeja</option>
                            <option>Lekki</option>
                            <option>Yaba</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea rows="2" class="block w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 text-base" placeholder="House number and street name" required></textarea>
                </div>
            </form>
        </div>

        <!-- Totals & Pay -->
        <div class="p-5 bg-gray-50 border-t border-gray-100">
            <div class="space-y-2 mb-4">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>₦ 30,000</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Delivery Fee</span>
                    <span>₦ 2,500</span>
                </div>
                <div class="flex justify-between text-lg font-bold text-gray-900 pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span>₦ 32,500</span>
                </div>
            </div>

            <button type="button" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-md text-lg font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                <i class="fa-solid fa-lock mr-2 text-sm"></i> Pay ₦ 32,500
            </button>

            <div class="mt-4 flex items-center justify-center space-x-2 text-xs text-gray-500">
                <i class="fa-solid fa-shield-halved text-gray-400"></i>
                <span>Secured by <strong>ShopSynch</strong> & <strong>Paystack</strong></span>
            </div>
        </div>
    </div>
</div>
@endsection
