@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="{
    step: 1, // 1: Details, 2: Summary, 3: Success

    // Product details (Simulated payload from the link)
    product: {
        name: 'AirForce 1 - Size 42',
        price: 25000,
        merchantName: 'Kicks by JD',
        merchantInitial: 'K'
    },

    // Customer Input
    customerName: '',
    phone: '',
    email: '',
    state: '',
    lga: '',
    address: '',

    // Simulated Delivery Zones based on LGA
    deliveryFee: 0,
    calculateDelivery() {
        if (this.lga === 'lekki' || this.lga === 'vi') {
            this.deliveryFee = 4000;
        } else if (this.lga !== '') {
            this.deliveryFee = 2500;
        } else {
            this.deliveryFee = 0;
        }
    },

    get total() {
        return this.product.price + this.deliveryFee;
    },

    goToSummary() {
        if(this.customerName && this.phone && this.lga && this.address) {
            this.step = 2;
        } else {
            alert('Please fill all required fields');
        }
    },

    payNow() {
        // Simulate payment gateway loading then success
        let btn = document.getElementById('payBtn');
        let originalText = btn.innerHTML;
        btn.innerHTML = 'Processing...';
        btn.disabled = true;

        setTimeout(() => {
            this.step = 3;
        }, 1500);
    }
}">

    <!-- Merchant Header -->
    <header class="bg-white border-b border-gray-100 p-4 flex items-center shadow-sm sticky top-0 z-20">
        <div class="w-10 h-10 rounded-full bg-gray-200 text-gray-700 flex items-center justify-center font-bold text-lg mr-3">
            <span x-text="product.merchantInitial"></span>
        </div>
        <div>
            <h1 class="text-sm font-semibold text-gray-500">Buying from</h1>
            <p class="text-lg font-bold text-gray-800 leading-tight" x-text="product.merchantName"></p>
        </div>
    </header>

    <div class="p-4 space-y-6">

        <!-- Screen 1: Product Review & Capture -->
        <div x-show="step === 1" class="space-y-6 pb-6">
            <!-- Product Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-1" x-text="product.name"></h2>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                    <p class="text-xl font-bold text-gray-900" x-text="'₦' + product.price.toLocaleString()"></p>
                </div>
            </div>

            <!-- Customer Details Form -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="text-md font-bold text-gray-800 border-b border-gray-100 pb-2">Your Details</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" x-model="customerName" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" x-model="phone" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" x-model="email" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>
            </div>

            <!-- Delivery Details Form -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="text-md font-bold text-gray-800 border-b border-gray-100 pb-2">Where to deliver?</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                    <select x-model="state" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        <option value="">Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                    </select>
                </div>

                <div x-show="state === 'lagos'">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA *</label>
                    <select x-model="lga" @change="calculateDelivery" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        <option value="">Select Area</option>
                        <option value="ikeja">Ikeja (Mainland)</option>
                        <option value="yaba">Yaba (Mainland)</option>
                        <option value="lekki">Lekki (Island)</option>
                        <option value="vi">Victoria Island</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address *</label>
                    <textarea x-model="address" rows="3" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-blue-500 focus:border-blue-500 bg-gray-50" placeholder="Street name, house number..."></textarea>
                </div>
            </div>

            <button @click="goToSummary" class="w-full bg-black text-white font-bold py-4 px-4 rounded-xl shadow-lg transition duration-150 text-lg flex justify-center items-center">
                Continue to Payment
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <!-- Screen 2: Summary & Payment -->
        <div x-show="step === 2" style="display: none;" class="space-y-6 pb-6">
            <button @click="step = 1" class="text-sm text-gray-500 flex items-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Back to details
            </button>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-2">Order Summary</h2>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span x-text="'₦' + product.price.toLocaleString()"></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery Fee</span>
                        <span x-text="'₦' + deliveryFee.toLocaleString()"></span>
                    </div>
                    <div class="border-t border-gray-100 pt-3 flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-800">Total to Pay</span>
                        <span class="text-2xl font-black text-gray-900" x-text="'₦' + total.toLocaleString()"></span>
                    </div>
                </div>

                <div class="bg-blue-50 text-blue-800 p-3 rounded-lg text-sm mb-6 flex items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 mt-0.5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <p>Delivering to: <span class="font-semibold" x-text="address + ', ' + lga.toUpperCase() + ', ' + state.toUpperCase()"></span></p>
                </div>

                <button id="payBtn" @click="payNow" class="w-full bg-green-600 text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-green-700 transition duration-150 text-lg flex justify-center items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                    Pay ₦<span x-text="total.toLocaleString()"></span>
                </button>
            </div>

            <div class="flex justify-center items-center space-x-2 text-gray-400">
                <svg class="h-6 w-auto grayscale opacity-50" viewBox="0 0 162 33" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M26.4 16.5c0-4.8-3.4-8.4-8.3-8.4-4.8 0-8.2 3.6-8.2 8.4 0 4.8 3.4 8.5 8.2 8.5 4.9 0 8.3-3.7 8.3-8.5zm-22.1 0c0-7.8 5.6-13.8 13.8-13.8 8.2 0 13.9 6 13.9 13.8 0 7.7-5.7 13.8-13.9 13.8-8.2 0-13.8-6.1-13.8-13.8zm53 15.9V13c0-3.3-1.6-5.1-4.7-5.1-2.9 0-4.9 1.9-5.4 4.5v20H41.6V3.3h5.5v3.9c1.6-2.5 4.5-4.4 8.2-4.4 5.3 0 8.9 3.4 8.9 9.3v20.3h-5.9zM73.2 21l-8.6-8.6v19.9h-5.6V3.3h5.6v11.7l8.2-11.7h6.6L69.6 16l10.4 16.3h-6.8z" fill="#000"/></svg>
                <span class="text-xs">Secured Payments</span>
            </div>
        </div>

        <!-- Screen 3: Success -->
        <div x-show="step === 3" style="display: none;" class="flex flex-col items-center justify-center py-12 text-center h-full">
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-green-100 mb-6 border-4 border-green-50">
                <svg class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
            <p class="text-gray-600 mb-8 max-w-xs mx-auto">
                <span class="font-bold text-gray-800" x-text="product.merchantName"></span> has received your order and delivery details.
            </p>

            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm w-full mb-8 text-left">
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Receipt Number</p>
                <p class="font-mono font-bold text-gray-800 mb-4">#SHP-983021</p>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Amount Paid</p>
                <p class="font-bold text-green-600 text-lg" x-text="'₦' + total.toLocaleString()"></p>
            </div>

            <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:bg-[#128C7E] transition text-lg flex justify-center items-center">
                <svg class="w-6 h-6 mr-2 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                Return to Chat
            </a>
        </div>
    </div>
</div>
@endsection
