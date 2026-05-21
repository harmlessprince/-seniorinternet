@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="h-full bg-white flex flex-col">
    <!-- Merchant Header -->
    <header class="bg-gray-50 p-6 border-b border-gray-100 flex items-center justify-between sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold mr-3">
                J
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-bold">Buying from</p>
                <h1 class="text-lg font-black text-gray-900">John Doe Enterprises</h1>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 overflow-y-auto">
        <form action="/shopsynch/p/xyz123/summary" method="GET" class="space-y-8 pb-8">

            <!-- What they are buying -->
            <section class="flex bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-20 h-20 bg-gray-100 rounded-lg mr-4 flex-shrink-0 flex items-center justify-center text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex flex-col justify-center">
                    <h2 class="text-lg font-bold text-gray-900">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500">Qty: 1</p>
                    <p class="text-green-600 font-black text-lg mt-1">₦35,000</p>
                </div>
            </section>

            <!-- Who they are -->
            <section>
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Your Details
                </h3>
                <div class="space-y-4">
                    <input type="text" placeholder="Full Name" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                    <input type="tel" placeholder="Phone Number" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                    <input type="email" placeholder="Email Address (Optional)" class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                </div>
            </section>

            <!-- Where it's going -->
            <section>
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-4 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Delivery Address
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <select class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                            <option value="">State</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja</option>
                        </select>
                        <select class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500">
                            <option value="">LGA</option>
                            <option value="ikeja">Ikeja</option>
                            <option value="lekki">Lekki</option>
                        </select>
                    </div>
                    <textarea placeholder="Detailed Street Address" rows="3" required class="w-full border-gray-300 rounded-lg shadow-sm text-lg py-3 px-4 bg-gray-50 border focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
            </section>

            <!-- Security Badge -->
            <div class="flex items-center justify-center text-sm text-gray-500 mt-6">
                <svg class="w-4 h-4 mr-1 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                Secured by Paystack
            </div>

            <!-- Fixed Bottom Action -->
            <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-bold py-4 rounded-xl shadow-lg text-xl transition duration-150">
                    Continue to Payment
                </button>
            </div>

            <!-- Spacer for fixed bottom bar -->
            <div class="h-16"></div>
        </form>
    </main>
</div>
@endsection
