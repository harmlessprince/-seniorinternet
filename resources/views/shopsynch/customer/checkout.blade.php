@extends('shopsynch.layouts.mobile')

@section('header_title', 'Checkout')

@section('content')
<div class="h-full flex flex-col" x-data="checkoutForm()">

    <!-- Main Scrollable Area -->
    <div class="flex-grow overflow-y-auto pb-48">
        <!-- Merchant & Product Info -->
        <div class="text-center mb-6 mt-4">
            <div class="h-16 w-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm border border-blue-200 text-2xl font-bold">
                CH
            </div>
            <h2 class="text-sm text-gray-500 font-semibold uppercase tracking-wider">Buying from</h2>
            <h1 class="text-xl font-bold text-gray-800">Chinedu's Emporium</h1>
        </div>

        <!-- Product Card -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-gray-100 rounded-lg h-16 w-16 flex items-center justify-center mr-4">
                    <i class="fas fa-shoe-prints text-gray-400 text-2xl"></i>
                </div>
                <div>
                    <div class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</div>
                    <div class="text-sm text-gray-500">Qty: 1</div>
                </div>
            </div>
            <div class="font-bold text-xl text-gray-800" x-text="'₦' + itemPrice.toLocaleString()"></div>
        </div>

        <!-- Customer Details Form -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2"><i class="far fa-user-circle mr-2 text-blue-500"></i> Your Details</h3>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="name" placeholder="John Doe" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
            </div>

            <div class="mb-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="text-xs text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="email" placeholder="john@example.com" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg">
            </div>
        </div>

        <!-- Delivery Logistics Form -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
            <h3 class="font-bold text-gray-800 mb-4 border-b pb-2"><i class="fas fa-truck mr-2 text-blue-500"></i> Where should we deliver?</h3>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                <select x-model="state" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-lg">
                    <option value="">Select State</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Abuja">Abuja</option>
                    <option value="Ogun">Ogun</option>
                </select>
            </div>

            <div class="mb-4" x-show="state === 'Lagos'">
                <label class="block text-sm font-semibold text-gray-700 mb-1">LGA / Area</label>
                <select x-model="lga" @change="calculateDelivery" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-lg">
                    <option value="">Select Area</option>
                    <option value="mainland">Mainland (Yaba, Surulere, Ikeja) - ₦2,500</option>
                    <option value="island">Island (Lekki, VI, Ikoyi) - ₦4,000</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Detailed Street Address</label>
                <textarea x-model="address" placeholder="14 Awolowo Road..." rows="2" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg"></textarea>
            </div>
        </div>
    </div>

    <!-- Summary & Trust Footer - Absolute positioned to the bottom of the layout -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-20" style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="p-4">
            <div class="flex justify-between items-center mb-1">
                <div class="text-gray-500 text-sm font-semibold">Subtotal</div>
                <div class="font-bold text-gray-800" x-text="'₦' + itemPrice.toLocaleString()"></div>
            </div>
            <div class="flex justify-between items-center mb-3">
                <div class="text-gray-500 text-sm font-semibold">Delivery</div>
                <div class="font-bold text-gray-800" x-text="deliveryFee === 0 ? 'Calculated at next step' : '₦' + deliveryFee.toLocaleString()"></div>
            </div>

            <button @click="payNow" :disabled="!isFormValid()" :class="!isFormValid() ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 shadow-lg'" class="w-full text-white font-bold py-4 rounded-xl transition-all flex items-center justify-between px-6">
                <span class="text-lg">Pay Now</span>
                <span class="text-xl font-black" x-text="'₦' + total.toLocaleString()"></span>
            </button>

            <div class="text-center mt-3 flex items-center justify-center text-xs text-gray-400 font-semibold pb-2">
                <i class="fas fa-lock mr-1"></i> Secured by Paystack
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div x-show="isPaying" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70" style="display: none;">
        <div class="text-center">
            <i class="fas fa-spinner fa-spin text-white text-5xl mb-4"></i>
            <p class="text-white font-bold text-lg">Processing payment...</p>
        </div>
    </div>
</div>

<script>
    function checkoutForm() {
        return {
            itemPrice: 25000,
            name: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',
            deliveryFee: 0,
            isPaying: false,

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            calculateDelivery() {
                if (this.state === 'Lagos') {
                    if (this.lga === 'mainland') this.deliveryFee = 2500;
                    else if (this.lga === 'island') this.deliveryFee = 4000;
                    else this.deliveryFee = 0;
                } else if (this.state) {
                    this.deliveryFee = 6000; // Flat fee outside Lagos
                } else {
                    this.deliveryFee = 0;
                }
            },

            isFormValid() {
                return this.name.length > 2 && this.phone.length > 9 && this.state && this.address.length > 5;
            },

            payNow() {
                if (!this.isFormValid()) return;
                this.isPaying = true;

                // Mock payment processing and redirect to success
                setTimeout(() => {
                    this.isPaying = false;
                    window.location.href = "{{ route('shopsynch.checkout.success') }}";
                }, 2000);
            }
        }
    }
</script>
@endsection
