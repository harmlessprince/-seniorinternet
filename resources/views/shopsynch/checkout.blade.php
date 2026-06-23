@extends('shopsynch.layouts.app')

@section('content')
<div x-data="checkout()" class="flex flex-col h-full bg-gray-100 relative">

    <!-- Main Checkout Flow -->
    <div x-show="!paymentSuccessful" x-transition.opacity class="flex-grow overflow-y-auto pb-24">

        <!-- Header / Merchant Info -->
        <div class="bg-white px-6 py-6 border-b border-gray-200 text-center sticky top-0 z-10 shadow-sm">
            <div class="inline-flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 text-blue-600 mb-2">
                <i class="fas fa-store text-xl"></i>
            </div>
            <h1 class="text-lg font-bold text-gray-900">Chukwuemeka Store</h1>
            <p class="text-xs text-green-600 font-medium"><i class="fas fa-check-circle"></i> Verified Merchant</p>
        </div>

        <!-- Product Summary -->
        <div class="px-4 mt-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 flex items-center">
                <div class="h-16 w-16 bg-gray-200 rounded-lg mr-4 flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="font-bold text-gray-900 text-md">AirForce 1 - Size 42</h2>
                    <p class="text-xs text-gray-500 mb-1">Qty: 1</p>
                    <p class="font-bold text-blue-600 text-lg">₦25,000</p>
                </div>
            </div>
        </div>

        <div class="px-4 mt-6 space-y-6">

            <!-- Customer Information -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Your Details</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" x-model="customer.name" placeholder="Enter your full name" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="email" x-model="customer.email" placeholder="you@example.com" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                    </div>
                </div>
            </div>

            <!-- Delivery Information -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200">
                <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Delivery Address</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select x-model="delivery.state" @change="calculateDeliveryFee()" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3">
                            <option value="" disabled selected>Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Ogun">Ogun</option>
                            <option value="Oyo">Oyo</option>
                            <option value="Abuja">Abuja (FCT)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                        <select x-model="delivery.lga" @change="calculateDeliveryFee()" :disabled="!delivery.state" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 disabled:bg-gray-200 disabled:cursor-not-allowed">
                            <option value="" disabled selected>Select LGA</option>
                            <template x-if="delivery.state === 'Lagos'">
                                <optgroup label="Lagos">
                                    <option value="Ikeja">Ikeja (Mainland)</option>
                                    <option value="Surulere">Surulere (Mainland)</option>
                                    <option value="Lekki">Lekki (Island)</option>
                                    <option value="Victoria Island">Victoria Island (Island)</option>
                                </optgroup>
                            </template>
                            <template x-if="delivery.state !== 'Lagos' && delivery.state !== ''">
                                <option value="other">General Area</option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                        <textarea x-model="delivery.address" rows="2" placeholder="Street name, house number..." class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3"></textarea>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Payment Summary Bottom Sheet -->
    <div x-show="!paymentSuccessful" class="absolute bottom-0 w-full bg-white border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] rounded-t-2xl z-20">
        <div class="px-6 py-4">
            <!-- Cost Breakdown -->
            <div class="space-y-2 mb-4 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium" x-text="'₦' + itemPrice.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery</span>
                    <span class="font-medium" x-text="deliveryFee === 0 ? 'Enter address' : '₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-gray-900 font-bold pt-2 border-t border-gray-100 text-lg">
                    <span>Total</span>
                    <span x-text="'₦' + (itemPrice + deliveryFee).toLocaleString()"></span>
                </div>
            </div>

            <!-- Pay Button -->
            <button @click="processPayment()" :disabled="!isFormValid" :class="!isFormValid ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white shadow-md'" class="w-full font-bold rounded-xl text-lg px-5 py-4 text-center transition-colors flex justify-center items-center">
                <span x-show="!isProcessing"><i class="fas fa-lock mr-2"></i> Pay Now</span>
                <span x-show="isProcessing"><i class="fas fa-spinner fa-spin mr-2"></i> Processing...</span>
            </button>

            <!-- Trust Markers -->
            <div class="text-center mt-3 flex items-center justify-center text-xs text-gray-400">
                <i class="fas fa-shield-alt mr-1"></i> Secured by ShopSynch & Paystack
            </div>
        </div>
    </div>

    <!-- Success Screen -->
    <div x-show="paymentSuccessful" x-cloak class="absolute inset-0 z-50 bg-white flex flex-col items-center justify-center p-6 text-center">
        <div class="h-24 w-24 bg-green-100 rounded-full flex items-center justify-center mb-6 shadow-inner">
            <i class="fas fa-check text-5xl text-green-500"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-600 mb-8 max-w-xs">Chukwuemeka Store has received your order and delivery details. You will receive a receipt shortly.</p>

        <div class="bg-gray-50 border border-gray-100 w-full p-4 rounded-xl text-left mb-8 space-y-2">
            <p class="text-sm text-gray-500">Amount Paid: <span class="font-bold text-gray-900 float-right" x-text="'₦' + (itemPrice + deliveryFee).toLocaleString()"></span></p>
            <p class="text-sm text-gray-500">Ref: <span class="font-mono text-gray-900 float-right">SHP-12345678</span></p>
        </div>

        <button @click="returnToChat()" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold rounded-xl text-lg px-5 py-4 text-center transition-colors flex justify-center items-center shadow-md">
            <i class="fab fa-whatsapp text-xl mr-2"></i> Return to Chat
        </button>
    </div>

</div>

<script>
    function checkout() {
        return {
            itemPrice: 25000,
            deliveryFee: 0,
            customer: {
                name: '',
                phone: '',
                email: ''
            },
            delivery: {
                state: '',
                lga: '',
                address: ''
            },
            isProcessing: false,
            paymentSuccessful: false,

            get isFormValid() {
                return this.customer.name !== '' &&
                       this.customer.phone !== '' &&
                       this.delivery.state !== '' &&
                       this.delivery.lga !== '' &&
                       this.delivery.address !== '';
            },

            calculateDeliveryFee() {
                // Mock calculation logic based on settings
                if (!this.delivery.state || !this.delivery.lga) {
                    this.deliveryFee = 0;
                    return;
                }

                if (this.delivery.state === 'Lagos') {
                    if (['Lekki', 'Victoria Island'].includes(this.delivery.lga)) {
                        this.deliveryFee = 4000; // Island
                    } else {
                        this.deliveryFee = 2500; // Mainland
                    }
                } else {
                    this.deliveryFee = 6000; // Outside Lagos
                }
            },

            processPayment() {
                if(this.isFormValid) {
                    this.isProcessing = true;
                    // Simulate Paystack modal delay
                    setTimeout(() => {
                        this.isProcessing = false;
                        this.paymentSuccessful = true;
                    }, 2000);
                }
            },

            returnToChat() {
                // In a real scenario, could try to deep link back
                alert('This would deep link back to WhatsApp: wa.me');
            }
        }
    }
</script>
@endsection