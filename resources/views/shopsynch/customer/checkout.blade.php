@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<!-- Top Section: Product Review -->
<div class="bg-white p-6 pb-8 rounded-b-3xl shadow-sm border-b border-gray-100 sticky top-0 z-10">
    <div class="flex items-center space-x-3 mb-6">
        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg">
            SK
        </div>
        <div>
            <p class="text-sm text-gray-500 font-medium">Paying to</p>
            <h2 class="font-bold text-gray-900 leading-tight">Sneaker Kings NG</h2>
        </div>
    </div>

    <div class="flex items-start space-x-4">
        <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 border border-gray-200">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <div class="flex-1">
            <h1 class="text-xl font-bold text-gray-900 mb-1">AirForce 1 - Size 42</h1>
            <p class="text-gray-500 text-sm mb-2">Qty: 1</p>
            <p class="text-2xl font-black text-blue-600">₦40,000</p>
        </div>
    </div>
</div>

<div class="p-6 bg-gray-50">
    <form>
        <!-- Middle Section: Customer Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" placeholder="e.g. Chinedu Okafor" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" placeholder="e.g. 0801 234 5678" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" placeholder="For email receipt" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Logistics -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Delivery Address
            </h3>

            <div class="space-y-4">
                <div class="flex space-x-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                        <select class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                            <option>Lagos</option>
                            <option>Abuja</option>
                            <option>Rivers</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA *</label>
                        <select class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50">
                            <option>Mainland</option>
                            <option>Island</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address *</label>
                    <textarea rows="2" placeholder="House number, street name, nearest bus stop" class="w-full text-lg p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50"></textarea>
                </div>
            </div>
        </div>

        <!-- Summary & Payment -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-blue-100 mb-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-16 h-16 bg-blue-50 rounded-bl-full -mr-4 -mt-4 z-0"></div>

            <h3 class="text-lg font-bold text-gray-800 mb-4 relative z-10">Order Summary</h3>
            <div class="space-y-2 mb-4 text-sm text-gray-600 relative z-10">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="font-medium text-gray-900">₦40,000</span>
                </div>
                <div class="flex justify-between">
                    <span>Delivery Fee (Mainland)</span>
                    <span class="font-medium text-gray-900">₦5,000</span>
                </div>
            </div>
            <div class="flex justify-between items-center border-t border-gray-100 pt-4 relative z-10">
                <span class="font-bold text-gray-900 text-lg">Total</span>
                <span class="font-black text-blue-600 text-2xl">₦45,000</span>
            </div>
        </div>

        <button type="button" onclick="window.location.href='{{ route('shopsynch.customer.success') }}'" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold text-xl py-4 rounded-xl shadow-lg transform hover:-translate-y-1 transition-all duration-200 mb-4 flex justify-center items-center space-x-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span>Pay ₦45,000 Now</span>
        </button>

        <!-- Trust Markers -->
        <div class="flex flex-col items-center justify-center text-gray-400 space-y-2">
            <div class="flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span class="text-xs font-semibold tracking-wide uppercase">Secured by Paystack & ShopSynch</span>
            </div>
        </div>
    </form>
</div>
@endsection
