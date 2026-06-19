@extends('shopsynch.layouts.app')

@section('title', 'Secure Checkout')

@section('content')
<div x-data="checkout()" class="h-full bg-gray-50 flex flex-col">

    <!-- Header (Trust Marker) -->
    <div class="bg-white p-4 shadow-sm border-b border-gray-100 flex items-center justify-center space-x-2 z-10">
        <i class="fas fa-lock text-green-600"></i>
        <span class="text-sm font-bold text-gray-700">Secured Checkout</span>
    </div>

    <div class="flex-1 overflow-y-auto pb-24 relative">
        <!-- Step 1: Info Capture -->
        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0" class="p-6 space-y-6">

            <!-- Product Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full mx-auto mb-3 flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <h2 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500 mb-2">Sold by <span class="font-bold text-gray-700">JOHN DOE MERCHANDISE</span></p>
                <p class="font-bold text-blue-600 text-xl">₦ 25,000</p>
            </div>

            <!-- Customer Details Form -->
            <form id="customerForm" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 space-y-4">
                <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2 mb-4">Your Details</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" required class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" required placeholder="08012345678" class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" x-model="customer.email" class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                </div>

                <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-2 mt-6 mb-4">Delivery Address</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" required class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Local Government Area</label>
                    <!-- Selecting LGA triggers delivery fee calculation -->
                    <select x-model="customer.lga" required @change="calculateDelivery" class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                        <option value="">Select LGA</option>
                        <option value="Ikeja">Ikeja (Mainland)</option>
                        <option value="Eti-Osa">Eti-Osa (Island)</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="customer.address" required rows="2" class="w-full border-gray-300 rounded-lg p-3 border focus:ring-blue-500 focus:border-blue-500 bg-gray-50"></textarea>
                </div>
            </form>
        </div>

        <!-- Step 2: Summary & Payment -->
        <div x-show="step === 2" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0" class="p-6 space-y-6">

            <button @click="step = 1" class="text-blue-600 text-sm font-bold flex items-center space-x-1 mb-4">
                <i class="fas fa-arrow-left"></i> <span>Back to Details</span>
            </button>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-900 text-white p-5 text-center">
                    <p class="text-sm text-gray-400 mb-1">Total to Pay</p>
                    <h2 class="text-4xl font-bold">₦ <span x-text="total.toLocaleString()"></span></h2>
                </div>

                <div class="p-5 space-y-4">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Item Subtotal</span>
                        <span class="font-bold text-gray-800">₦ 25,000</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-600">Delivery Fee (<span x-text="customer.lga"></span>)</span>
                        <span class="font-bold text-gray-800">₦ <span x-text="deliveryFee.toLocaleString()"></span></span>
                    </div>
                    <div class="border-t border-gray-100 pt-4 mt-2">
                        <div class="flex items-start space-x-3 bg-blue-50 p-3 rounded-lg border border-blue-100">
                            <i class="fas fa-map-marker-alt text-blue-500 mt-1"></i>
                            <div>
                                <p class="text-xs text-blue-800 font-bold">Delivering to:</p>
                                <p class="text-sm text-blue-900 leading-tight" x-text="customer.address"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Provider Trust Badges -->
            <div class="flex justify-center items-center space-x-4 opacity-50 py-4">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Secured By</span>
                <i class="fab fa-cc-visa text-2xl"></i>
                <i class="fab fa-cc-mastercard text-2xl"></i>
                <i class="fas fa-shield-alt text-xl"></i>
            </div>
        </div>

        <!-- Step 3: Success -->
        <div x-show="step === 3" style="display: none;" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100" class="p-6 h-full flex flex-col justify-center items-center text-center space-y-6 mt-10">
            <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center shadow-inner">
                <i class="fas fa-check text-5xl"></i>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h2>
                <p class="text-gray-600">JOHN DOE MERCHANDISE has received your order and delivery details.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 w-full">
                <p class="text-sm text-gray-500 mb-1">Receipt Number</p>
                <p class="font-mono font-bold text-gray-800">RCPT-8492-XYZ</p>
            </div>
        </div>

    </div>

    <!-- Fixed Bottom Actions -->
    <div class="absolute bottom-6 left-0 right-0 px-6 z-20">
        <!-- Step 1 Button -->
        <button x-show="step === 1" @click="goToStep2" :disabled="!isStep1Valid" :class="{'opacity-50 cursor-not-allowed': !isStep1Valid}" class="w-full bg-blue-600 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-blue-700 transition duration-200 text-lg">
            Continue to Payment
        </button>

        <!-- Step 2 Button (Mock Payment Trigger) -->
        <button x-show="step === 2" style="display:none;" @click="processPayment" class="w-full bg-green-600 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-green-700 transition duration-200 text-lg flex items-center justify-center space-x-2">
            <i class="fas fa-lock"></i>
            <span>Pay ₦ <span x-text="total.toLocaleString()"></span> Now</span>
        </button>

        <!-- Step 3 Button -->
        <button x-show="step === 3" style="display:none;" onclick="window.location.href='https://wa.me'" class="w-full bg-gray-900 text-white font-bold rounded-xl py-4 shadow-xl hover:bg-black transition duration-200 text-lg">
            Return to Chat
        </button>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkout', () => ({
            step: 1,
            itemPrice: 25000,
            deliveryFee: 0,
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            get isStep1Valid() {
                return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
            },

            calculateDelivery() {
                // Mock dynamic delivery calculation based on LGA
                if (this.customer.lga === 'Ikeja') {
                    this.deliveryFee = 2500; // Mainland
                } else if (this.customer.lga === 'Eti-Osa') {
                    this.deliveryFee = 4000; // Island
                } else {
                    this.deliveryFee = 6000; // Outside/Other
                }
            },

            goToStep2() {
                if (this.isStep1Valid) {
                    this.step = 2;
                }
            },

            processPayment() {
                // Mock payment processing delay
                let btn = event.currentTarget;
                let originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                btn.disabled = true;

                setTimeout(() => {
                    this.step = 3;
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 1500);
            }
        }))
    })
</script>
@endpush
