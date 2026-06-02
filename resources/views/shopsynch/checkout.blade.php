@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutFlow()" class="h-full bg-white relative">

    <!-- Top Merchant Info Banner -->
    <div class="bg-gray-50 border-b border-gray-200 p-4 flex items-center justify-center gap-3">
        <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-bold text-lg shadow-sm">
            E
        </div>
        <div>
            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">You are paying</p>
            <p class="font-bold text-gray-900">Emeka's Sneaker Hub</p>
        </div>
    </div>

    <!-- Multi-step Form Container -->
    <div class="p-5 pb-24">

        <!-- Step 1: Info Capture -->
        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-6">

            <!-- Product Snapshot -->
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm flex items-center gap-4">
                <div class="w-16 h-16 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-lg">Nike AirForce 1 - Size 42</h2>
                    <p class="font-bold text-primary">₦45,000 <span class="text-xs text-gray-500 font-normal">x 1</span></p>
                </div>
            </div>

            <!-- Customer Details Form -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                    <span class="bg-gray-100 text-gray-600 rounded-full w-6 h-6 flex items-center justify-center text-xs mr-2">1</span>
                    Your Details
                </h3>
                <div class="space-y-4 bg-gray-50 p-4 rounded-xl border border-gray-200">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name *</label>
                        <input type="text" x-model="customer.name" placeholder="E.g. Chioma Adeyemi" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number *</label>
                        <input type="tel" x-model="customer.phone" placeholder="080..." class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="font-normal text-gray-500">(Optional for receipt)</span></label>
                        <input type="email" x-model="customer.email" placeholder="name@example.com" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm">
                    </div>
                </div>
            </div>

            <!-- Delivery Details Form -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-3 flex items-center">
                    <span class="bg-gray-100 text-gray-600 rounded-full w-6 h-6 flex items-center justify-center text-xs mr-2">2</span>
                    Where should we deliver?
                </h3>
                <div class="space-y-4 bg-gray-50 p-4 rounded-xl border border-gray-200">

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">State *</label>
                            <select x-model="delivery.state" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm">
                                <option value="">Select State</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Abuja">Abuja (FCT)</option>
                                <option value="Rivers">Rivers</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">LGA / Zone *</label>
                            <select x-model="delivery.zone" @change="updateDeliveryFee" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm">
                                <option value="">Select Zone</option>
                                <option value="2500">Mainland (₦2,500)</option>
                                <option value="4000">Island (₦4,000)</option>
                                <option value="6000">Outskirts (₦6,000)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Street Address *</label>
                        <textarea x-model="delivery.address" rows="2" placeholder="E.g. 12 Allen Avenue, beside GTBank" class="w-full border-gray-300 rounded-xl p-3 text-base focus:ring-primary focus:border-primary bg-white border shadow-sm"></textarea>
                    </div>
                </div>
            </div>

        </div>

        <!-- Step 2: Summary & Payment -->
        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300 delay-100" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" style="display: none;" class="space-y-6">

            <button @click="step = 1" class="text-sm font-semibold text-gray-500 flex items-center mb-4 hover:text-gray-800">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Back to details
            </button>

            <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Order Summary</h3>

                <div class="space-y-3 mb-4">
                    <div class="flex justify-between text-gray-600">
                        <span>Nike AirForce 1 (x1)</span>
                        <span class="font-medium text-gray-900">₦45,000</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery Fee</span>
                        <span class="font-medium text-gray-900" x-text="'₦' + parseInt(deliveryFee).toLocaleString()"></span>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 flex justify-between items-center">
                    <span class="text-lg font-bold text-gray-900">Total to Pay</span>
                    <span class="text-2xl font-bold text-primary" x-text="'₦' + (45000 + parseInt(deliveryFee)).toLocaleString()"></span>
                </div>
            </div>

            <!-- Trust Markers -->
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 flex flex-col items-center justify-center text-center space-y-2">
                <div class="flex items-center text-green-700 font-semibold gap-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    100% Secure Payment
                </div>
                <p class="text-xs text-gray-500">Secured by Paystack • Buyer Protection Active</p>
                <!-- Mock Paystack Badge -->
                <div class="flex items-center gap-1 mt-1 opacity-70">
                    <span class="text-[10px] font-bold text-[#0ba4db]">Paystack</span>
                </div>
            </div>

        </div>

        <!-- Step 3: Success Screen -->
        <div x-show="step === 3" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" style="display: none;" class="text-center py-10 space-y-6">

            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto text-primary relative">
                <!-- Checkmark SVG -->
                <svg class="w-12 h-12 absolute z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                <!-- Ping animation -->
                <div class="absolute inset-0 rounded-full border-4 border-green-200 animate-ping opacity-75"></div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
                <p class="text-gray-500 px-4">Emeka's Sneaker Hub has received your order and delivery details. You will receive a receipt via WhatsApp shortly.</p>
            </div>

            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 inline-block text-left w-full mt-4">
                <p class="text-sm text-gray-500 mb-1">Amount Paid</p>
                <p class="text-xl font-bold text-gray-900" x-text="'₦' + (45000 + parseInt(deliveryFee)).toLocaleString()"></p>
                <div class="h-px bg-gray-200 my-3"></div>
                <p class="text-sm text-gray-500 mb-1">Transaction Ref</p>
                <p class="font-mono text-xs font-bold text-gray-700">SHP-SYNC-98A7B2C</p>
            </div>

            <button onclick="window.close()" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 rounded-xl transition duration-200 mt-6">
                Return to Chat
            </button>
        </div>

    </div>

    <!-- Fixed Bottom Sticky Button Container -->
    <div x-show="step < 3" class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20">

        <button x-show="step === 1" @click="proceedToSummary()" :disabled="!isStep1Valid" :class="!isStep1Valid ? 'opacity-50 cursor-not-allowed' : ''" class="w-full bg-primary hover:bg-primaryDark text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg flex items-center justify-center gap-2">
            Continue to Payment
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </button>

        <button x-show="step === 2" @click="simulatePayment()" style="display: none;" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-lg transition duration-200 text-lg flex items-center justify-center gap-2">
            <template x-if="isProcessing">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </template>
            <span x-text="isProcessing ? 'Processing...' : 'Pay ₦' + (45000 + parseInt(deliveryFee)).toLocaleString()"></span>
        </button>
    </div>

</div>

<script>
    function checkoutFlow() {
        return {
            step: 1,
            customer: { name: '', phone: '', email: '' },
            delivery: { state: '', zone: '', address: '' },
            deliveryFee: 0,
            isProcessing: false,

            get isStep1Valid() {
                return this.customer.name !== '' &&
                       this.customer.phone !== '' &&
                       this.delivery.state !== '' &&
                       this.delivery.zone !== '' &&
                       this.delivery.address !== '';
            },

            updateDeliveryFee() {
                this.deliveryFee = this.delivery.zone ? parseInt(this.delivery.zone) : 0;
            },

            proceedToSummary() {
                if(this.isStep1Valid) {
                    this.step = 2;
                    window.scrollTo(0,0);
                }
            },

            simulatePayment() {
                this.isProcessing = true;
                // Mock payment gateway delay
                setTimeout(() => {
                    this.isProcessing = false;
                    this.step = 3;
                    window.scrollTo(0,0);
                }, 2000);
            }
        }
    }
</script>
@endsection
