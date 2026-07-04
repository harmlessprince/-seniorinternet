@extends('shopsynch.layout')

@section('content')
<div x-data="checkout()" class="flex-grow flex flex-col relative min-h-screen bg-gray-50">

    <!-- Screen 1: Information Capture -->
    <div x-show="step === 1" x-transition class="flex-grow flex flex-col pb-24">

        <!-- Header / Product Info -->
        <div class="bg-white p-6 border-b border-gray-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <i class="fa-solid fa-store text-6xl"></i>
            </div>
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center font-bold">JS</div>
                <div>
                    <p class="font-bold text-gray-800 leading-tight">Jules Store</p>
                    <p class="text-xs text-gray-500"><i class="fa-solid fa-lock mr-1 text-green-500"></i>Verified Merchant</p>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 mb-1">AirForce 1 - Size 42</h1>
            <div class="flex items-end justify-between">
                <p class="text-3xl font-bold text-gray-800">₦45,000</p>
                <p class="text-sm text-gray-500">Qty: 1</p>
            </div>
        </div>

        <!-- Form -->
        <div class="p-6 space-y-6">

            <!-- Personal Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="font-bold text-gray-800 border-b pb-2">Your Details</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="Enter your full name" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="font-bold text-gray-800 border-b pb-2">Delivery Address</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                    </select>
                </div>

                <div x-show="customer.state === 'Lagos'" x-transition>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Zone</label>
                    <select x-model="customer.lga" @change="updateDeliveryFee" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white">
                        <option value="">Select Zone</option>
                        <option value="Mainland">Mainland (₦2,500)</option>
                        <option value="Island">Island (₦4,000)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="customer.address" rows="2" placeholder="House number and street name" class="w-full border border-gray-300 rounded-lg p-3 text-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Action -->
        <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <button @click="step = 2" :disabled="!isStep1Valid" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center disabled:opacity-50">
                Continue to Payment
            </button>
        </div>
    </div>

    <!-- Screen 2: Summary & Payment -->
    <div x-show="step === 2" x-transition style="display: none;" class="flex-grow flex flex-col pb-32">
        <div class="flex items-center p-4 border-b border-gray-100 bg-white">
            <button @click="step = 1" class="w-10 h-10 flex items-center justify-center text-gray-800">
                <i class="fa-solid fa-arrow-left text-xl"></i>
            </button>
            <h1 class="text-xl font-bold ml-2">Order Summary</h1>
        </div>

        <div class="p-6 space-y-6">
            <!-- Summary Card -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-center border-b pb-4 mb-4">
                    <div>
                        <p class="font-bold text-gray-800">AirForce 1 - Size 42</p>
                        <p class="text-sm text-gray-500">Qty: 1</p>
                    </div>
                    <p class="font-bold text-gray-800">₦45,000</p>
                </div>

                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Subtotal</span>
                        <span>₦45,000</span>
                    </div>
                    <div class="flex justify-between text-gray-600 text-sm">
                        <span>Delivery Fee (<span x-text="customer.lga"></span>)</span>
                        <span>₦<span x-text="deliveryFee.toLocaleString()"></span></span>
                    </div>
                </div>

                <div class="flex justify-between items-end border-t pt-4">
                    <span class="font-bold text-gray-800">Total</span>
                    <span class="text-2xl font-bold text-gray-800">₦<span x-text="(45000 + deliveryFee).toLocaleString()"></span></span>
                </div>
            </div>

            <div class="flex items-center justify-center space-x-2 text-gray-500 text-sm">
                <i class="fa-solid fa-lock"></i>
                <span>Payments are secured by ShopSynch</span>
            </div>
        </div>

        <!-- Sticky Bottom Action -->
        <div class="absolute bottom-0 left-0 right-0 p-6 bg-white border-t border-gray-100 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <button @click="processPayment()" :disabled="isPaying" class="w-full bg-[#092243] text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center shadow-lg transition-transform active:scale-95 disabled:opacity-75">
                <span x-show="!isPaying">Pay ₦<span x-text="(45000 + deliveryFee).toLocaleString()"></span></span>
                <i x-show="isPaying" class="fa-solid fa-spinner fa-spin"></i>
            </button>
            <div class="flex justify-center mt-3 space-x-2">
                <!-- Mock Paystack logos -->
                <div class="text-xs font-bold text-gray-400">PAYSTACK</div>
                <div class="text-xs font-bold text-gray-400">|</div>
                <div class="text-xs font-bold text-gray-400">FLUTTERWAVE</div>
            </div>
        </div>
    </div>

    <!-- Screen 3: Success -->
    <div x-show="step === 3" x-transition style="display: none;" class="flex-grow flex flex-col items-center justify-center p-6 bg-white h-screen">
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-6 animate-bounce">
            <i class="fa-solid fa-check text-5xl"></i>
        </div>

        <h2 class="text-3xl font-bold text-gray-800 mb-2">Payment Successful!</h2>
        <p class="text-center text-gray-500 mb-8 leading-relaxed">
            Jules Store has received your order and delivery details.<br>
            Your receipt has been sent via WhatsApp.
        </p>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-5 w-full mb-8">
            <p class="text-sm text-gray-500 text-center mb-1">Amount Paid</p>
            <p class="text-3xl font-bold text-center text-gray-800">₦<span x-text="(45000 + deliveryFee).toLocaleString()"></span></p>
        </div>

        <a href="https://wa.me/" class="w-full bg-black text-white font-bold text-lg py-4 rounded-xl flex justify-center items-center">
            Return to WhatsApp
        </a>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkout', () => ({
            step: 1,
            deliveryFee: 0,
            isPaying: false,
            customer: {
                name: '',
                phone: '',
                state: '',
                lga: '',
                address: ''
            },

            get isStep1Valid() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.customer.state !== '' &&
                       (this.customer.state !== 'Lagos' || this.customer.lga !== '') &&
                       this.customer.address.trim() !== '';
            },

            updateDeliveryFee() {
                if (this.customer.lga === 'Mainland') this.deliveryFee = 2500;
                else if (this.customer.lga === 'Island') this.deliveryFee = 4000;
                else this.deliveryFee = 0;
            },

            processPayment() {
                this.isPaying = true;

                // Simulate payment gateway delay
                setTimeout(() => {
                    this.isPaying = false;
                    this.step = 3;
                }, 2000);
            }
        }))
    })
</script>
@endsection