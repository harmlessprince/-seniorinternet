@extends('shopsynch.layouts.app')

@section('content')
<div x-data="checkoutFlow()" class="h-full flex flex-col bg-gray-50 pb-20">

    <!-- Header with Trust Markers -->
    <div class="bg-white px-4 py-4 shadow-sm border-b border-gray-100 flex items-center justify-center sticky top-0 z-10">
        <i class="fas fa-lock text-green-600 mr-2"></i>
        <span class="text-sm font-semibold text-gray-700">Secured Checkout by ShopSynch</span>
    </div>

    <div class="p-4 flex-1 overflow-y-auto">

        <!-- STEP 1: Capture Info -->
        <div x-show="step === 1" x-transition>
            <!-- Product Review -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6 flex items-center">
                <div class="w-16 h-16 rounded-lg bg-gray-100 flex items-center justify-center mr-4 text-gray-400">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div class="flex-1">
                    <div class="text-xs text-gray-500 mb-1">Selling by <span class="font-bold text-gray-700">Kicks & Co.</span></div>
                    <div class="font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</div>
                    <div class="flex justify-between items-end mt-1">
                        <span class="text-sm text-gray-600">Qty: 1</span>
                        <span class="font-bold text-lg text-blue-600" x-text="formatCurrency(subtotal)"></span>
                    </div>
                </div>
            </div>

            <!-- Customer Details Form -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
                <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Your Details</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                        <input type="text" x-model="name" placeholder="John Doe" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number (WhatsApp)</label>
                        <input type="tel" x-model="phone" placeholder="080..." class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email (Optional)</label>
                        <input type="email" x-model="email" placeholder="john@example.com" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Delivery Form -->
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
                <h3 class="font-bold text-gray-800 mb-4 border-b pb-2">Where should we deliver?</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                        <select x-model="state" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white">
                            <option value="">Select State</option>
                            <option value="lagos">Lagos</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">City / LGA</label>
                        <select x-model="lga" @change="calculateDelivery" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white" :disabled="!state">
                            <option value="">Select LGA</option>
                            <option value="ikeja">Ikeja (Mainland)</option>
                            <option value="lekki">Lekki (Island)</option>
                            <option value="epe">Epe (Outside)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Detailed Street Address</label>
                        <textarea x-model="address" rows="3" placeholder="House number, street name..." class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
            </div>

            <button @click="step = 2" :disabled="!isFormValid" :class="{'opacity-50 cursor-not-allowed': !isFormValid}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
                Continue to Payment
            </button>
        </div>

        <!-- STEP 2: Summary & Pay -->
        <div x-show="step === 2" x-cloak x-transition>
            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-800">Order Summary</h3>
                    <button @click="step = 1" class="text-sm text-blue-600 font-semibold">Edit Details</button>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>AirForce 1 - Size 42 (x1)</span>
                        <span x-text="formatCurrency(subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Delivery Fee (<span x-text="lgaName"></span>)</span>
                        <span x-text="formatCurrency(deliveryFee)"></span>
                    </div>
                    <div class="border-t pt-3 mt-3 flex justify-between font-bold text-gray-900 text-lg">
                        <span>Total to Pay</span>
                        <span x-text="formatCurrency(total)"></span>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl mb-6 flex items-start">
                <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                <p class="text-sm text-blue-800 leading-snug">
                    By clicking pay, your money is securely held in escrow until your item is delivered.
                </p>
            </div>

            <button @click="simulatePayment" :disabled="isPaying" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-green-700 transition flex justify-center items-center mb-4">
                <span x-show="!isPaying">Pay <span x-text="formatCurrency(total)"></span> Now</span>
                <i x-show="isPaying" class="fas fa-spinner fa-spin"></i>
            </button>

            <div class="text-center flex justify-center space-x-4 opacity-60">
                <img src="https://upload.wikimedia.org/wikipedia/commons/1/1f/Paystack_Logo.png" class="h-5 grayscale mix-blend-multiply" alt="Paystack">
            </div>
        </div>

        <!-- STEP 3: Success -->
        <div x-show="step === 3" x-cloak x-transition class="text-center py-10">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 text-green-500 text-5xl shadow-inner">
                <i class="fas fa-check"></i>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-3">Payment Successful!</h2>
            <p class="text-gray-600 mb-8 px-4">
                Kicks & Co. has received your order and delivery details. You will receive a receipt via WhatsApp shortly.
            </p>

            <a href="https://wa.me/" class="block w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-md hover:bg-blue-700 transition">
                <i class="fab fa-whatsapp mr-2 text-lg"></i> Return to Chat
            </a>
        </div>

    </div>
</div>

<script>
    function checkoutFlow() {
        return {
            step: 1,
            subtotal: 21000,
            deliveryFee: 0,

            name: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',

            isPaying: false,

            get lgaName() {
                if (this.lga === 'ikeja') return 'Mainland';
                if (this.lga === 'lekki') return 'Island';
                if (this.lga === 'epe') return 'Outside';
                return '';
            },

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isFormValid() {
                return this.name.length > 2 && this.phone.length > 8 && this.state !== '' && this.lga !== '' && this.address.length > 5;
            },

            formatCurrency(amount) {
                return '₦' + amount.toLocaleString();
            },

            calculateDelivery() {
                if (this.lga === 'ikeja') this.deliveryFee = 2500;
                else if (this.lga === 'lekki') this.deliveryFee = 4000;
                else if (this.lga === 'epe') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            simulatePayment() {
                this.isPaying = true;
                setTimeout(() => {
                    this.isPaying = false;
                    this.step = 3;
                }, 1500);
            }
        }
    }
</script>
@endsection
