@extends('layouts.shopsynch')

@section('content')
<!-- Header (Minimal for Trust) -->
<header class="bg-white px-6 py-4 border-b border-gray-100 flex items-center justify-between sticky top-0 z-10 shadow-sm">
    <div class="flex items-center">
        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs mr-2">
            CA
        </div>
        <span class="font-bold text-gray-900">Chukwuma Adebayo</span>
    </div>
    <div class="flex items-center text-green-600 text-xs font-bold bg-green-50 px-2 py-1 rounded">
        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        Verified Seller
    </div>
</header>

<div class="flex-1 overflow-y-auto pb-24 p-0">
    <!-- Product Info (Top) -->
    <div class="bg-white p-6 border-b border-gray-100">
        <div class="flex space-x-4">
            <div class="w-24 h-24 bg-gray-100 rounded-xl flex-shrink-0 border border-gray-200 flex items-center justify-center">
                <!-- Mock Image Placeholder -->
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex flex-col justify-center">
                <h1 class="text-xl font-bold text-gray-900 mb-1">AirForce 1 - Size 42</h1>
                <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
                    <span>Qty: 1</span>
                </div>
                <p class="text-2xl font-extrabold text-gray-900">₦35,000</p>
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <form action="{{ route('customer.summary') }}" method="GET" class="p-6 space-y-8 bg-gray-50">

        <!-- Who they are (Middle) -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Contact Info</h2>

            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" id="full_name" name="full_name" required placeholder="e.g., Toluwani Ojo" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-base shadow-sm">
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                <input type="tel" id="phone" name="phone" required placeholder="080..." class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-base shadow-sm font-mono">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" id="email" name="email" placeholder="For receipt" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-base shadow-sm">
            </div>
        </div>

        <hr class="border-gray-200">

        <!-- Where it's going (Bottom) -->
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-2">Delivery Details</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select id="state" name="state" class="block w-full px-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-xl bg-white border shadow-sm">
                        <option>Lagos</option>
                        <option>Abuja</option>
                        <option>Ogun</option>
                        <option>Oyo</option>
                        <option>Rivers</option>
                    </select>
                </div>
                <div>
                    <label for="lga" class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                    <select id="lga" name="lga" class="block w-full px-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-xl bg-white border shadow-sm">
                        <option>Ikeja</option>
                        <option>Surulere</option>
                        <option>Lekki</option>
                        <option>Yaba</option>
                        <option>Victoria Island</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea id="address" name="address" rows="3" required placeholder="House number, street name..." class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-blue-500 focus:border-blue-500 bg-white text-base shadow-sm"></textarea>
            </div>
        </div>

        <!-- Floating Action Button -->
        <div class="fixed bottom-0 left-1/2 transform -translate-x-1/2 w-full max-w-md p-4 bg-white border-t border-gray-100 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] z-20">
            <button type="submit" class="w-full flex items-center justify-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 transition-colors">
                Continue to Payment
            </button>
        </div>
    </form>
</div>
@endsection
