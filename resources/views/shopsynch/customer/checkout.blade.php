@extends('shopsynch.layout')

@section('title', 'ShopSynch - Secure Checkout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50 pb-safe" x-data="{
    step: 'checkout',
    lga: '',
    deliveryFee: 0,
    subtotal: 45000,
    calculateDelivery() {
        if (this.lga === 'ikeja' || this.lga === 'surulere') {
            this.deliveryFee = 2500;
        } else if (this.lga === 'lekki' || this.lga === 'vi') {
            this.deliveryFee = 4000;
        } else if (this.lga) {
            this.deliveryFee = 3500;
        } else {
            this.deliveryFee = 0;
        }
    },
    processPayment() {
        // Simulate payment processing
        setTimeout(() => {
            this.step = 'success';
        }, 1500);
    }
}">

    <!-- Checkout Flow -->
    <div x-show="step === 'checkout'" class="flex-1 flex flex-col" x-transition.opacity>
        <!-- Header -->
        <header class="bg-white px-5 pt-6 pb-4 border-b border-gray-100 z-10 sticky top-0 shadow-sm flex items-center justify-between">
            <div class="flex items-center">
                <div class="h-10 w-10 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold mr-3 shadow-sm">
                    M
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-900 leading-tight">Merchant Store</h1>
                    <p class="text-xs text-gray-500 flex items-center">
                        <svg class="w-3 h-3 text-green-500 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Verified Seller
                    </p>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 overflow-y-auto">

            <!-- Product Summary Card -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6 flex">
                <div class="h-20 w-20 bg-gray-100 rounded-xl mr-4 flex-shrink-0 flex items-center justify-center border border-gray-200">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex flex-col justify-center">
                    <h2 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="font-bold text-shopsynch-600 text-lg">₦45,000</p>
                </div>
            </div>

            <!-- Checkout Form -->
            <form id="checkoutForm" @submit.prevent="processPayment" class="space-y-8">

                <!-- Section 1: Customer Details -->
                <section>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">1. Your Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Full Name</label>
                            <input type="text" required placeholder="John Doe"
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Phone Number</label>
                            <input type="tel" required placeholder="08012345678"
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="email" placeholder="john@example.com"
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border text-base">
                        </div>
                    </div>
                </section>

                <!-- Section 2: Delivery Address -->
                <section>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-200 pb-2">2. Delivery Address</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">State</label>
                            <select required class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border appearance-none text-base">
                                <option value="lagos">Lagos</option>
                                <option value="abuja">Abuja</option>
                                <option value="rivers">Rivers</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">City / LGA</label>
                            <select required x-model="lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3.5 px-4 bg-white border appearance-none text-base">
                                <option value="">Select LGA...</option>
                                <option value="ikeja">Ikeja</option>
                                <option value="surulere">Surulere</option>
                                <option value="lekki">Lekki</option>
                                <option value="vi">Victoria Island</option>
                                <option value="yaba">Yaba</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1.5">Detailed Street Address</label>
                            <textarea required rows="3" placeholder="e.g. 12 Bode Thomas St..."
                                class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch-500 focus:ring-shopsynch-500 py-3 px-4 bg-white border text-base"></textarea>
                        </div>
                    </div>
                </section>

                <!-- Section 3: Summary -->
                <section class="bg-gray-900 text-white rounded-2xl p-6 shadow-xl mb-6 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-white opacity-5 rounded-full"></div>
                    <h3 class="text-sm font-bold uppercase tracking-wider mb-4 opacity-80 border-b border-gray-700 pb-2">Order Summary</h3>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-sm">
                            <p class="opacity-80">Subtotal</p>
                            <p class="font-medium" x-text="'₦' + subtotal.toLocaleString()"></p>
                        </div>
                        <div class="flex justify-between text-sm">
                            <p class="opacity-80">Delivery Fee</p>
                            <p class="font-medium" x-text="deliveryFee === 0 ? 'Select Location' : '₦' + deliveryFee.toLocaleString()"></p>
                        </div>
                    </div>

                    <div class="border-t border-gray-700 pt-4 flex justify-between items-end">
                        <p class="text-base opacity-80">Total to Pay</p>
                        <p class="font-bold text-3xl text-shopsynch-100" x-text="'₦' + (subtotal + deliveryFee).toLocaleString()"></p>
                    </div>

                    <button type="submit" class="w-full bg-shopsynch-500 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-shopsynch-600 transition active:scale-95 text-lg mt-6 flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Pay Now
                    </button>

                    <div class="mt-4 flex items-center justify-center space-x-2 opacity-60">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        <span class="text-xs font-medium tracking-wide">Secured by Paystack</span>
                    </div>
                </section>
            </form>
        </main>
    </div>

    <!-- Success Screen -->
    <div x-show="step === 'success'" class="flex-1 flex flex-col justify-center items-center px-6 bg-white" x-transition.opacity style="display: none;">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-3 text-center">Payment Successful!</h2>

        <div class="bg-gray-50 border border-gray-100 rounded-2xl p-5 mb-8 w-full">
            <p class="text-gray-600 text-center text-sm leading-relaxed">
                <strong class="text-gray-900">Merchant Store</strong> has received your order and delivery details.
            </p>
            <p class="text-gray-500 text-center text-xs mt-3">
                Your receipt has been sent to your WhatsApp.
            </p>
        </div>

        <a href="#" class="w-full bg-[#25D366] text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-[#20bd5a] transition active:scale-95 text-lg flex justify-center items-center">
            Return to Chat
        </a>
    </div>

</div>
@endsection