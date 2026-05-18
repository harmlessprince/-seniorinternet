@extends('shopsynch.layout')

@section('title', 'ShopSynch - Checkout')

@section('content')
<div class="flex-grow flex flex-col bg-gray-50">
    <!-- Top Section (What they are buying) -->
    <div class="bg-white p-6 pb-8 rounded-b-3xl shadow-sm z-10 border-b border-gray-100">
        <div class="flex items-center mb-6">
            <div class="h-10 w-10 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold mr-3 shadow-inner">
                JS
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Buying from</p>
                <h2 class="font-bold text-gray-900 leading-tight">John's Sneakers</h2>
            </div>
        </div>

        <div class="flex items-center bg-gray-50 p-4 rounded-2xl border border-gray-100">
            <div class="w-20 h-20 bg-gray-200 rounded-xl mr-4 flex-shrink-0 flex items-center justify-center text-gray-400 overflow-hidden">
                 <!-- Placeholder for Product Image -->
                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-grow">
                <h3 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h3>
                <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                <p class="font-bold text-indigo-600 text-xl">₦ 45,000</p>
            </div>
        </div>
    </div>

    <!-- Scrollable Form Area -->
    <div class="flex-grow overflow-y-auto px-6 pt-6 pb-32">
        <form id="checkout-form" class="space-y-8">

            <!-- Middle Section (Who they are) -->
            <section>
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">1. Your Details</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" placeholder="John Doe" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" placeholder="08012345678" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base" required>
                        <p class="text-xs text-gray-500 mt-1 pl-1">Required for delivery updates.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                        <input type="email" placeholder="john@example.com" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base">
                    </div>
                </div>
            </section>

            <!-- Bottom Section (Where it's going) -->
            <section>
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">2. Delivery Address</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                            <select class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base appearance-none" required>
                                <option value="lagos">Lagos</option>
                                <option value="abuja">Abuja</option>
                                <option value="ph">Port Harcourt</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                            <select id="lga-select" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base appearance-none" required>
                                <option value="" disabled selected>Select Area</option>
                                <option value="island">Lekki / Island</option>
                                <option value="mainland">Ikeja / Mainland</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                        <textarea rows="3" placeholder="e.g. 15 Admiralty Way, Phase 1" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-4 bg-white border text-base" required></textarea>
                    </div>
                </div>
            </section>

            <!-- Padding to ensure user can scroll past the fixed bottom bar -->
            <div class="h-10"></div>
        </form>
    </div>

    <!-- Fixed Bottom Summary & Payment Section -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] p-4 rounded-t-2xl z-20">
        <div class="mb-4 space-y-1">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span>₦ 45,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500">
                <span>Delivery Fee</span>
                <span id="delivery-fee">₦ 0</span>
            </div>
            <div class="flex justify-between font-bold text-lg text-gray-900 pt-2 border-t border-gray-100 mt-2">
                <span>Total</span>
                <span id="total-price">₦ 45,000</span>
            </div>
        </div>

        <a href="/shopsynch/customer/success" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center font-bold py-4 px-4 rounded-xl shadow-lg transition-colors text-lg mb-3">
            Pay ₦ <span id="btn-total">45,000</span>
        </a>

        <!-- Trust Markers -->
        <div class="flex items-center justify-center space-x-2 text-xs text-gray-400">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
            <span>Secured by <strong>ShopSynch</strong> & Paystack</span>
        </div>
    </div>
</div>

<script>
    // Mock delivery fee calculation based on LGA
    document.getElementById('lga-select').addEventListener('change', function(e) {
        let fee = 0;
        if(e.target.value === 'island') fee = 4000;
        if(e.target.value === 'mainland') fee = 2500;

        const subtotal = 45000;
        const total = subtotal + fee;

        document.getElementById('delivery-fee').innerText = '₦ ' + fee.toLocaleString();
        document.getElementById('total-price').innerText = '₦ ' + total.toLocaleString();
        document.getElementById('btn-total').innerText = total.toLocaleString();
    });
</script>
@endsection