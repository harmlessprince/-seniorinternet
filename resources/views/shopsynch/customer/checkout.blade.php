@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('header')
    <div class="flex items-center justify-center w-full">
        <i class="fa-solid fa-lock text-green-600 mr-2"></i>
        <span class="text-sm font-bold text-gray-500 uppercase tracking-widest">Secure Checkout</span>
    </div>
@endsection

@section('content')
<div class="p-0">
    <!-- Merchant Info & Product Summary -->
    <div class="bg-gradient-to-b from-gray-50 to-white px-5 py-6 border-b border-gray-100">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-bold text-lg mr-3 shadow-md">
                S
            </div>
            <div>
                <p class="text-xs text-gray-500 font-medium">You are buying from</p>
                <h2 class="font-bold text-gray-800 text-lg">SneakerHead NG</h2>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
            <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center">
                <i class="fa-solid fa-shoe-prints text-2xl text-gray-400"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h3>
                <p class="text-green-600 font-bold text-lg">₦25,000 <span class="text-gray-400 text-sm font-normal ml-1">x 1</span></p>
            </div>
        </div>
    </div>

    <!-- Customer Details Form -->
    <div class="p-5 space-y-6">
        <div>
            <h3 class="text-sm font-bold text-gray-400 mb-3 uppercase tracking-wider flex items-center">
                <span class="bg-gray-200 text-gray-600 w-5 h-5 rounded-full inline-flex items-center justify-center text-xs mr-2">1</span>
                Contact Info
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" placeholder="John Doe" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp / Phone Number</label>
                    <input type="tel" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional for receipts)</span></label>
                    <input type="email" placeholder="john@example.com" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base">
                </div>
            </div>
        </div>

        <hr class="border-gray-100">

        <div>
            <h3 class="text-sm font-bold text-gray-400 mb-3 uppercase tracking-wider flex items-center">
                <span class="bg-gray-200 text-gray-600 w-5 h-5 rounded-full inline-flex items-center justify-center text-xs mr-2">2</span>
                Delivery Address
            </h3>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base">
                            <option value="" disabled selected>Select</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                        <select class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base">
                            <option value="" disabled selected>Select</option>
                            <option value="ikeja">Ikeja</option>
                            <option value="lekki">Lekki</option>
                            <option value="surulere">Surulere</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea rows="2" placeholder="House number and street name" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 p-3.5 bg-gray-50 border text-base"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom_nav')
<div class="absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 pb-8">
    <a href="/customer/summary" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 px-4 rounded-xl shadow-2xl transition-transform active:scale-95 text-lg flex justify-between items-center">
        <span>Continue to Payment</span>
        <i class="fa-solid fa-arrow-right"></i>
    </a>
</div>
@endsection