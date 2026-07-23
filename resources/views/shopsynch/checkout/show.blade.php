@extends('shopsynch.layouts.main')

@section('title', 'Secure Checkout')

@section('main_classes', 'bg-gray-50 pb-24')

@section('content')
<div x-data="{ state: '', lga: '', deliveryFee: 0, itemPrice: 35000,
    updateDelivery() {
        if(this.state === 'lagos' && this.lga === 'ikeja') this.deliveryFee = 2500;
        else if(this.state === 'lagos' && this.lga === 'lekki') this.deliveryFee = 4000;
        else if(this.state !== '') this.deliveryFee = 6000;
        else this.deliveryFee = 0;
    },
    format(num) {
        return num.toLocaleString('en-US');
    }
}">

    <!-- Top Section: Merchant Info -->
    <div class="bg-white px-4 py-6 border-b border-gray-200 text-center">
        <div class="w-16 h-16 bg-gray-200 rounded-full mx-auto mb-3 overflow-hidden border border-gray-300">
            <img src="https://via.placeholder.com/150/000000/FFFFFF?text=Vendor" class="w-full h-full object-cover">
        </div>
        <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Paying to</h2>
        <h1 class="text-xl font-bold text-gray-900">Premium Kicks NG</h1>
    </div>

    <form action="{{ route('shopsynch.checkout.success') }}" method="GET" class="p-4 space-y-6">

        <!-- Section 1: Order Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-900 text-white p-4 flex justify-between items-center">
                <h3 class="font-bold">Order Summary</h3>
                <span class="text-xs bg-white/20 px-2 py-1 rounded-full"><i class="fa-solid fa-lock text-[10px] mr-1"></i> Secured</span>
            </div>
            <div class="p-4">
                <div class="flex items-start">
                    <img src="https://via.placeholder.com/150/e2e8f0/64748b?text=Sneakers" class="w-16 h-16 rounded-lg object-cover mr-4">
                    <div class="flex-1">
                        <h4 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h4>
                        <p class="text-gray-500 text-sm mt-1">Qty: 1</p>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-gray-900 block" x-text="'₦ ' + format(itemPrice)"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Contact Info -->
        <div>
            <h3 class="text-sm font-bold text-gray-700 mb-3 ml-1">1. Your Details</h3>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                    <input type="text" required placeholder="John Doe" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-base">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone Number</label>
                    <input type="tel" required placeholder="08012345678" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-base">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address (Optional)</label>
                    <input type="email" placeholder="john@example.com" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-base">
                </div>
            </div>
        </div>

        <!-- Section 3: Delivery Info -->
        <div>
            <h3 class="text-sm font-bold text-gray-700 mb-3 ml-1">2. Delivery Address</h3>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">State</label>
                        <select x-model="state" @change="updateDelivery" required class="w-full px-3 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm appearance-none">
                            <option value="">Select State</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja (FCT)</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">LGA / Area</label>
                        <select x-model="lga" @change="updateDelivery" required class="w-full px-3 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm appearance-none" :disabled="!state">
                            <option value="">Select LGA</option>
                            <template x-if="state === 'lagos'">
                                <optgroup label="Lagos">
                                    <option value="ikeja">Ikeja</option>
                                    <option value="lekki">Lekki / Ajah</option>
                                    <option value="surulere">Surulere</option>
                                </optgroup>
                            </template>
                            <template x-if="state !== 'lagos' && state !== ''">
                                <option value="other">Main City Center</option>
                            </template>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Street Address</label>
                    <textarea required rows="2" placeholder="House number and street name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-base resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Payment Bar -->
        <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white border-t border-gray-200 p-4 z-40 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">

            <div class="flex justify-between text-sm text-gray-500 mb-2">
                <span>Subtotal</span>
                <span x-text="'₦ ' + format(itemPrice)"></span>
            </div>

            <div x-show="deliveryFee > 0" class="flex justify-between text-sm text-gray-500 mb-2">
                <span>Delivery Fee</span>
                <span x-text="'₦ ' + format(deliveryFee)"></span>
            </div>

            <div class="flex justify-between items-center mb-4">
                <span class="text-base font-bold text-gray-900">Total to Pay</span>
                <span class="text-xl font-bold text-green-600" x-text="'₦ ' + format(itemPrice + deliveryFee)"></span>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition text-lg flex justify-center items-center">
                Pay Now <i class="fa-solid fa-arrow-right ml-2"></i>
            </button>

            <div class="text-center mt-3 flex items-center justify-center text-xs text-gray-400">
                <i class="fa-solid fa-lock mr-1"></i> Secured by ShopSynch & Paystack
            </div>
        </div>
    </form>
</div>
@endsection
