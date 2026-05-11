@extends('layouts.app')

@section('title', 'Checkout - ShopSynch')

@section('content')
<!-- Header/Merchant Info -->
<div class="bg-gray-50 px-4 py-4 border-b border-gray-200 flex items-center justify-center">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
            CO
        </div>
        <span class="font-bold text-gray-900">Chima's Outlet</span>
    </div>
</div>

<div class="px-5 py-6">
    <!-- Product Review Section -->
    <div class="mb-8">
        <div class="flex items-center space-x-4 mb-4">
            <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center overflow-hidden">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">AirForce 1 - Size 42</h2>
                <p class="text-gray-500">Qty: 1</p>
                <p class="text-xl font-bold text-gray-900 mt-1">₦25,000</p>
            </div>
        </div>
    </div>

    <form class="space-y-6" action="{{ route('customer.success', ['linkId' => $linkId]) }}" method="GET">

        <!-- Customer Info Section -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-2">Your Details</h3>
            <div class="space-y-4">
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" id="full_name" required placeholder="e.g. Adebayo Johnson" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" id="phone" required placeholder="08012345678" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" id="email" placeholder="you@example.com" class="block w-full text-base border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                </div>
            </div>
        </div>

        <!-- Logistics Section -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-2">Delivery Address</h3>
            <div class="space-y-4">
                <div class="flex space-x-3">
                    <div class="flex-1">
                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select id="state" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                            <option>Lagos</option>
                            <option>Ogun</option>
                            <option>Oyo</option>
                            <option>Abuja</option>
                        </select>
                    </div>
                    <div class="flex-1">
                        <label for="lga" class="block text-sm font-medium text-gray-700 mb-1">LGA</label>
                        <select id="lga" class="block w-full text-lg border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border">
                            <option>Ikeja</option>
                            <option>Lekki</option>
                            <option>Surulere</option>
                            <option>Yaba</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea id="address" rows="3" required placeholder="e.g. 15 Admiralty Way, off XYZ street" class="block w-full text-base border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 p-3 bg-gray-50 border"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Summary & Payment -->
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 mt-8">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Summary</h3>
            <div class="space-y-2 text-base">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦25,000</span>
                </div>
                <div class="flex justify-between text-gray-600 border-b border-gray-200 pb-2">
                    <span>Delivery Fee</span>
                    <span>₦2,500</span>
                </div>
                <div class="flex justify-between font-bold text-xl text-gray-900 pt-2">
                    <span>Total to Pay</span>
                    <span>₦27,500</span>
                </div>
            </div>

            <button type="submit" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-xl font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mt-6">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Pay ₦27,500 Now
            </button>

            <div class="mt-4 flex justify-center items-center text-sm text-gray-500 space-x-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                <span>Secured by Paystack / ShopSynch</span>
            </div>
        </div>
    </form>
</div>
@endsection
