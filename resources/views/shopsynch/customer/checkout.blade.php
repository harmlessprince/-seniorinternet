@extends('shopsynch.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="flex-grow flex flex-col" x-data="{
    subtotal: 25000,
    deliveryFee: 0,
    state: '',
    lga: '',
    total() {
        return this.subtotal + this.deliveryFee;
    },
    updateDelivery() {
        if(this.state === 'lagos') {
            if(this.lga === 'lekki' || this.lga === 'vi' || this.lga === 'ikoyi') {
                this.deliveryFee = 4000;
            } else if (this.lga !== '') {
                this.deliveryFee = 2500;
            }
        } else if (this.state !== '') {
            this.deliveryFee = 6000;
        } else {
            this.deliveryFee = 0;
        }
    }
}">
    <!-- Header/Trust Banner -->
    <div class="bg-gray-900 text-white p-3 text-center text-xs flex justify-center items-center">
        <i class="fa-solid fa-lock mr-2 text-green-400"></i> Secured by Paystack & ShopSynch
    </div>

    <!-- Scrollable Content -->
    <div class="flex-grow overflow-y-auto pb-48">
        <!-- Top Section: What they are buying -->
        <div class="bg-white p-6 border-b border-gray-100">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                    <i class="fa-solid fa-store text-gray-500"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Paying to</p>
                    <p class="font-bold text-gray-900 text-lg">John's Kicks</p>
                </div>
            </div>

            <div class="flex justify-between items-center bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div class="flex items-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mr-4 text-blue-500">
                        <i class="fa-solid fa-shoe-prints text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">AirForce 1 - Size 42</h2>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                </div>
                <p class="font-bold text-lg">₦25,000</p>
            </div>
        </div>

        <div class="p-6 space-y-8 bg-gray-50">
            <!-- Middle Section: Who they are -->
            <div>
                <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                    <span class="bg-blue-600 text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs mr-2">1</span>
                    Your Information
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" placeholder="e.g. Chinedu Okafor" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                        <input type="tel" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                        <p class="text-xs text-gray-500 mt-1">We need this for delivery</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                        <input type="email" placeholder="you@example.com" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Logistics -->
            <div>
                <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                    <span class="bg-blue-600 text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs mr-2">2</span>
                    Delivery Address
                </h3>
                <div class="space-y-4">
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                            <select x-model="state" @change="lga = ''; updateDelivery()" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                                <option value="">Select State</option>
                                <option value="lagos">Lagos</option>
                                <option value="abuja">Abuja</option>
                                <option value="rivers">Rivers</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">LGA</label>
                            <select x-model="lga" @change="updateDelivery()" :disabled="!state" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white disabled:opacity-50 disabled:bg-gray-100">
                                <option value="">Select LGA</option>
                                <template x-if="state === 'lagos'">
                                    <>
                                        <option value="ikeja">Ikeja</option>
                                        <option value="lekki">Lekki</option>
                                        <option value="vi">Victoria Island</option>
                                        <option value="ikoyi">Ikoyi</option>
                                        <option value="surulere">Surulere</option>
                                    </>
                                </template>
                                <template x-if="state !== 'lagos' && state !== ''">
                                    <option value="other">Main City/Town</option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                        <textarea rows="3" placeholder="e.g. 15 Admiralty Way, Flat 3B" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Summary & Action -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)] z-50">
        <div class="p-4 bg-gray-50 border-b border-gray-200 text-sm">
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium">₦25,000</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Enter address'"></span>
            </div>
            <div class="flex justify-between font-bold text-lg mt-3 pt-3 border-t border-gray-200">
                <span>Total</span>
                <span x-text="'₦' + total().toLocaleString()"></span>
            </div>
        </div>
        <div class="p-4 bg-white">
            <button onclick="window.location.href='{{ route('shopsynch.customer.success') }}'" class="w-full bg-blue-600 text-white font-bold text-xl py-4 rounded-xl shadow-lg hover:bg-blue-700 transition flex justify-center items-center">
                Pay Now <i class="fa-solid fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>
</div>
@endsection
