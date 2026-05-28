@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutFlow()" class="min-h-screen relative flex flex-col bg-gray-50 pb-safe">

    <!-- Step 1: Capture & Step 2: Summary/Payment -->
    <div x-show="step === 1 || step === 2" class="flex-grow flex flex-col">

        <!-- Trust Header -->
        <div class="bg-gray-900 text-white px-6 py-4 flex justify-between items-center shadow-md z-10 sticky top-0">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                <span class="text-sm font-semibold tracking-wide">SECURE CHECKOUT</span>
            </div>
            <div class="text-xs text-gray-400">Powered by ShopSynch</div>
        </div>

        <div class="p-4 flex-grow overflow-y-auto">

            <!-- Merchant Info & Product -->
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-6">
                <div class="flex items-center space-x-3 mb-4 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold">
                        JS
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">Jules Store</h2>
                        <p class="text-xs text-green-600 flex items-center"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg> Verified Merchant</p>
                    </div>
                </div>

                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                        <p class="text-gray-500 text-sm mt-1">Quantity: 1</p>
                    </div>
                    <p class="font-bold text-xl text-gray-900">₦ 25,000</p>
                </div>
            </div>

            <!-- Forms (Step 1) -->
            <div x-show="step === 1" x-transition.opacity class="space-y-6">

                <!-- Personal Info -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">1</span>
                        Your Details
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                            <input type="text" x-model="customer.name" placeholder="e.g. Chinedu Okafor" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                            <input type="tel" x-model="customer.phone" placeholder="0800 000 0000" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="email" x-model="customer.email" placeholder="For receipt" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base">
                        </div>
                    </div>
                </div>

                <!-- Delivery Info -->
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center">
                        <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">2</span>
                        Delivery Address
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                            <select x-model="customer.state" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base bg-white">
                                <option value="" disabled>Select State</option>
                                <option value="lagos">Lagos</option>
                                <option value="abuja">Abuja (FCT)</option>
                                <option value="rivers">Rivers</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA *</label>
                            <select x-model="customer.lga" @change="calculateDelivery()" class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base bg-white" :disabled="!customer.state">
                                <option value="" disabled>Select Area</option>
                                <option value="island">Lagos Island / Lekki (₦4,000)</option>
                                <option value="mainland">Lagos Mainland (₦2,500)</option>
                                <option value="outside">Outside Lagos (₦6,000)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address *</label>
                            <textarea x-model="customer.address" rows="3" placeholder="House number, street name, close..." class="w-full border-gray-300 border rounded-lg px-4 py-3 focus:ring-blue-500 focus:border-blue-500 text-base"></textarea>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Summary (Step 2) -->
            <div x-show="step === 2" x-transition.opacity class="space-y-6" style="display: none;">

                <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Payment Summary</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-gray-900">₦ 25,000</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Delivery Fee</span>
                            <span class="font-medium text-gray-900" x-text="formatCurrency(deliveryFee)"></span>
                        </div>
                        <div class="pt-4 mt-4 border-t border-dashed border-gray-200 flex justify-between items-center">
                            <span class="font-bold text-gray-900 text-lg">Total to Pay</span>
                            <span class="font-bold text-2xl text-blue-600" x-text="formatCurrency(25000 + deliveryFee)"></span>
                        </div>
                    </div>
                </div>

                <!-- Review Details -->
                <div class="bg-gray-100 rounded-xl p-4 text-sm">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-semibold text-gray-700">Delivering to:</span>
                        <button @click="step = 1" class="text-blue-600 font-medium">Edit</button>
                    </div>
                    <p class="text-gray-600 font-medium" x-text="customer.name"></p>
                    <p class="text-gray-500 truncate" x-text="customer.address + ', ' + customer.lga + ', ' + customer.state"></p>
                    <p class="text-gray-500" x-text="customer.phone"></p>
                </div>

            </div>

        </div>

        <!-- Sticky Bottom Actions -->
        <div class="bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] sticky bottom-0 z-20">
            <button
                x-show="step === 1"
                @click="goToSummary()"
                :disabled="!isFormValid()"
                class="w-full bg-gray-900 text-white rounded-xl py-4 font-bold text-lg shadow-lg disabled:opacity-50 transition-colors focus:outline-none focus:ring-4 focus:ring-gray-300">
                Continue to Payment
            </button>

            <div x-show="step === 2" style="display: none;" class="space-y-3">
                <button
                    @click="processPayment()"
                    class="w-full bg-green-600 text-white rounded-xl py-4 font-bold text-lg shadow-lg hover:bg-green-700 transition-colors flex justify-center items-center focus:outline-none focus:ring-4 focus:ring-green-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Pay <span x-text="formatCurrency(25000 + deliveryFee)" class="ml-1"></span>
                </button>
                <div class="flex justify-center items-center space-x-2 text-gray-400 text-xs">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                    <span>Secured by Paystack</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 3" x-transition.opacity style="display: none;" class="flex-grow flex flex-col items-center justify-center p-6 bg-white z-30 fixed inset-0 mobile-container">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 animate-bounce">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 mb-3 text-center">Payment Successful!</h2>
        <p class="text-gray-500 text-center mb-8 px-4 leading-relaxed">
            Jules Store has received your order and delivery details.
            <span x-show="!customer.email" class="block mt-2 font-medium text-gray-700">A receipt has been sent to your WhatsApp.</span>
        </p>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 w-full mb-8">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-500 text-sm">Amount Paid</span>
                <span class="font-bold text-gray-900" x-text="formatCurrency(25000 + deliveryFee)"></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Order Reference</span>
                <span class="font-mono text-gray-900 font-medium text-sm">#ORD-4921-X</span>
            </div>
        </div>

        <button @click="returnToChat()" class="w-full bg-[#25D366] text-white rounded-xl py-4 font-bold text-lg shadow-lg flex justify-center items-center">
            Return to WhatsApp
        </button>
    </div>

</div>

<script>
    function checkoutFlow() {
        return {
            step: 1,
            deliveryFee: 0,
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            isFormValid() {
                return this.customer.name.length > 2 &&
                       this.customer.phone.length > 8 &&
                       this.customer.state !== '' &&
                       this.customer.lga !== '' &&
                       this.customer.address.length > 5;
            },

            calculateDelivery() {
                if (this.customer.lga === 'island') this.deliveryFee = 4000;
                else if (this.customer.lga === 'mainland') this.deliveryFee = 2500;
                else if (this.customer.lga === 'outside') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            goToSummary() {
                if (this.isFormValid()) {
                    this.step = 2;
                    window.scrollTo(0,0);
                }
            },

            formatCurrency(amount) {
                return '₦ ' + amount.toLocaleString();
            },

            processPayment() {
                // Mock payment processing
                const btn = event.currentTarget;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...';

                setTimeout(() => {
                    this.step = 3;
                    window.scrollTo(0,0);
                }, 1500);
            },

            returnToChat() {
                alert("Redirecting to WhatsApp deep link...");
            }
        }
    }
</script>
@endsection
