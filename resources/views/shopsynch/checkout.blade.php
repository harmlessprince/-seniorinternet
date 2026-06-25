@extends('shopsynch.layout')

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="checkoutData()">
    <!-- Header: Trust Marker -->
    <div class="bg-white border-b border-gray-200 py-3 px-5 flex items-center justify-between sticky top-0 z-10">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold mr-2">
                JD
            </div>
            <span class="font-bold text-gray-800 text-sm">John Doe Store</span>
        </div>
        <div class="flex items-center text-[10px] text-gray-500 font-medium">
            <i class="fa-solid fa-lock text-green-500 mr-1"></i> Secured by ShopSynch
        </div>
    </div>

    <!-- Step 1: Info & Logistics -->
    <div x-show="step === 1" x-transition.in class="flex-1 overflow-y-auto pb-24">
        <!-- Product Summary (Top) -->
        <div class="bg-white p-5 border-b border-gray-100 mb-2 shadow-sm">
            <div class="flex items-start">
                <div class="w-20 h-20 bg-gray-100 rounded-lg mr-4 flex-shrink-0 overflow-hidden border border-gray-200 flex items-center justify-center text-gray-400">
                    <i class="fa-solid fa-shoe-prints text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h2 class="font-bold text-gray-800 text-lg mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="font-bold text-blue-600 text-xl">₦25,000</p>
                </div>
            </div>
        </div>

        <div class="p-5">
            <!-- Customer Details (Middle) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fa-solid fa-user text-blue-500 mr-2"></i> Your Details
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" x-model="customer.name" placeholder="E.g. Ibrahim Musa" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                        <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800" inputmode="numeric">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                        <input type="email" x-model="customer.email" placeholder="For your receipt" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                    </div>
                </div>
            </div>

            <!-- Logistics (Bottom) -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fa-solid fa-location-dot text-blue-500 mr-2"></i> Delivery Address
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                        <select x-model="customer.state" @change="updateDeliveryFee" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 appearance-none">
                            <option value="">Select State</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja (FCT)</option>
                            <option value="rivers">Rivers</option>
                            <option value="other">Other States</option>
                        </select>
                    </div>

                    <div x-show="customer.state === 'lagos'">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA *</label>
                        <select x-model="customer.lga" @change="updateDeliveryFee" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 appearance-none">
                            <option value="">Select Area</option>
                            <option value="mainland">Mainland (Ikeja, Surulere, etc)</option>
                            <option value="island">Island (Lekki, VI, Ikoyi)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address *</label>
                        <textarea x-model="customer.address" rows="2" placeholder="House number and street name" class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 resize-none"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sticky Footer for Step 1 -->
        <div class="fixed bottom-0 max-w-md w-full bg-white border-t border-gray-100 p-5 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
            <button
                @click="step = 2"
                :disabled="!isStep1Valid"
                :class="isStep1Valid ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'"
                class="w-full py-3.5 rounded-lg font-semibold text-base transition-colors duration-200 flex justify-center items-center">
                Continue to Payment
            </button>
        </div>
    </div>

    <!-- Step 2: Summary & Payment -->
    <div x-show="step === 2" x-transition.in style="display: none;" class="flex-1 flex flex-col p-5">
        <button @click="step = 1" class="text-gray-500 mb-4 hover:text-gray-800 flex items-center text-sm font-medium">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Details
        </button>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-5 flex-1">
            <h2 class="font-bold text-gray-800 text-lg mb-6 border-b border-gray-100 pb-3">Order Summary</h2>

            <div class="space-y-4 mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-medium text-gray-800">AirForce 1 - Size 42 (x1)</p>
                    </div>
                    <p class="font-medium text-gray-800">₦25,000</p>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <p class="text-gray-600">Delivery Fee</p>
                    <p class="font-medium text-gray-800" x-text="deliveryFee > 0 ? '₦' + formatNumber(deliveryFee) : 'TBD'"></p>
                </div>
            </div>

            <div class="border-t border-dashed border-gray-200 pt-4 mb-6 flex justify-between items-center">
                <p class="font-bold text-gray-800">Total to Pay</p>
                <p class="font-bold text-blue-600 text-2xl" x-text="'₦' + formatNumber(25000 + deliveryFee)"></p>
            </div>

            <!-- Trust Badges -->
            <div class="bg-gray-50 rounded-lg p-4 mb-2">
                <div class="flex items-center justify-center space-x-3 mb-2">
                    <i class="fa-solid fa-lock text-gray-400"></i>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Secure Payment via</p>
                </div>
                <div class="flex justify-center space-x-4 opacity-70">
                    <span class="font-bold text-blue-900">Paystack</span>
                    <span class="text-gray-300">|</span>
                    <span class="font-bold text-yellow-600">Flutterwave</span>
                </div>
            </div>
        </div>

        <button
            @click="processPayment"
            :disabled="isProcessing"
            class="w-full bg-green-500 hover:bg-green-600 text-white shadow-lg shadow-green-500/30 py-4 rounded-xl font-bold text-lg transition-colors duration-200 flex justify-center items-center mt-auto">
            <span x-show="!isProcessing">Pay ₦<span x-text="formatNumber(25000 + deliveryFee)"></span> Now</span>
            <span x-show="isProcessing"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Processing...</span>
        </button>
    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 3" x-transition.in style="display: none;" class="flex-1 flex flex-col items-center justify-center p-6 text-center bg-white">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 text-5xl mb-6 shadow-sm">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h1>
        <p class="text-gray-500 mb-8 max-w-[280px]">
            John Doe Store has received your order and delivery details.
        </p>

        <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 w-full mb-8 text-left">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Transaction Ref</p>
            <p class="font-medium text-gray-800 text-sm font-mono" x-text="'REF-' + Math.random().toString(36).substring(2, 10).toUpperCase()"></p>
        </div>

        <button onclick="window.location.href='/shopsynch/dashboard'" class="w-full bg-[#25D366] hover:bg-[#1DA851] text-white py-4 rounded-xl font-bold text-base transition-colors flex justify-center items-center shadow-md">
            <i class="fa-brands fa-whatsapp text-xl mr-2"></i> Return to Chat
        </button>

        <p class="text-xs text-gray-400 mt-6">
            A receipt has been sent to your <span x-text="customer.email ? 'email' : 'WhatsApp'"></span>.
        </p>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutData', () => ({
            step: 1,
            deliveryFee: 0,
            isProcessing: false,
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get isStep1Valid() {
                const baseValid = this.customer.name.trim() !== '' &&
                                  this.customer.phone.trim() !== '' &&
                                  this.customer.state !== '' &&
                                  this.customer.address.trim() !== '';

                if (this.customer.state === 'lagos') {
                    return baseValid && this.customer.lga !== '';
                }
                return baseValid;
            },

            updateDeliveryFee() {
                if (this.customer.state === 'lagos') {
                    if (this.customer.lga === 'mainland') this.deliveryFee = 2500;
                    else if (this.customer.lga === 'island') this.deliveryFee = 4000;
                    else this.deliveryFee = 0;
                } else if (this.customer.state === 'abuja' || this.customer.state === 'rivers') {
                    this.deliveryFee = 6000;
                } else if (this.customer.state === 'other') {
                    this.deliveryFee = 8000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            formatNumber(num) {
                return num.toLocaleString('en-US');
            },

            processPayment() {
                this.isProcessing = true;

                // Simulate payment gateway modal delay
                setTimeout(() => {
                    this.isProcessing = false;
                    this.step = 3;
                }, 1500);
            }
        }));
    });
</script>
@endsection
