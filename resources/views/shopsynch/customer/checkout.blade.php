@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col relative pb-24 overflow-y-auto" x-data="checkoutFlow()">

    <!-- Step 1: Checkout Form -->
    <div x-show="step === 1" x-transition.opacity>
        <!-- Merchant Header -->
        <div class="bg-white px-4 py-6 shadow-sm border-b border-gray-100 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-lg">
                    S
                </div>
                <div>
                    <h1 class="text-sm font-bold text-gray-900">SneakerHub NG</h1>
                    <p class="text-xs text-gray-500 flex items-center"><i class="fa-solid fa-lock text-green-500 mr-1"></i> Secured by ShopSynch</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-semibold text-gray-400 uppercase">Total to pay</p>
                <p class="font-bold text-indigo-600" x-text="'₦' + total.toLocaleString()"></p>
            </div>
        </div>

        <form @submit.prevent="processPayment" class="px-4 py-6 space-y-8">

            <!-- Order Summary -->
            <div>
                <h2 class="text-xs font-bold text-gray-900 mb-3 uppercase tracking-wider pl-1">Order Summary</h2>
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                            <i class="fa-solid fa-shoe-prints text-xl"></i>
                        </div>
                        <div class="flex-grow">
                            <h3 class="font-bold text-gray-900">AirForce 1 - Size 42</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Qty: 1</p>
                            <p class="font-bold text-gray-900 mt-1">₦25,000</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Details -->
            <div>
                <h2 class="text-xs font-bold text-gray-900 mb-3 uppercase tracking-wider pl-1">Your Details</h2>
                <div class="space-y-4">
                    <div>
                        <input type="text" required x-model="form.name" class="block w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-white text-sm" placeholder="Full Name">
                    </div>
                    <div>
                        <input type="tel" required x-model="form.phone" class="block w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-white text-sm" placeholder="Phone Number (e.g. 08012345678)">
                    </div>
                    <div>
                        <input type="email" x-model="form.email" class="block w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-white text-sm" placeholder="Email Address (Optional)">
                    </div>
                </div>
            </div>

            <!-- Delivery Details -->
            <div>
                <h2 class="text-xs font-bold text-gray-900 mb-3 uppercase tracking-wider pl-1">Delivery Address</h2>
                <div class="space-y-4">
                    <div class="relative">
                        <select required x-model="form.state" class="block w-full pl-4 pr-10 py-3.5 border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl bg-white border appearance-none">
                            <option value="" disabled selected>Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                            <option value="Rivers">Rivers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <div class="relative">
                        <select required x-model="form.lga" @change="calculateDelivery" class="block w-full pl-4 pr-10 py-3.5 border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-xl bg-white border appearance-none disabled:bg-gray-100" :disabled="!form.state">
                            <option value="" disabled selected>Select LGA / Area</option>
                            <!-- Mock LGAs for Lagos -->
                            <template x-for="lga in lgasForState" :key="lga.value">
                                <option :value="lga.value" x-text="lga.label"></option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <div>
                        <textarea required x-model="form.address" class="block w-full px-4 py-3.5 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 bg-white text-sm h-24" placeholder="Detailed Street Address (House number, street name, bus stop)"></textarea>
                    </div>
                </div>
            </div>

            <!-- Cost Breakdown -->
            <div class="bg-gray-100 rounded-2xl p-5 space-y-3 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span x-text="'₦' + subtotal.toLocaleString()"></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span x-text="deliveryFee === 0 ? 'Select Area' : '₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="flex justify-between font-bold text-lg text-gray-900 pt-3 border-t border-gray-200 mt-2">
                    <span>Total</span>
                    <span x-text="'₦' + total.toLocaleString()"></span>
                </div>
            </div>

            <!-- Fake Paystack Trust Badge -->
            <div class="flex items-center justify-center space-x-2 text-gray-400 pb-10">
                <i class="fa-solid fa-lock text-sm"></i>
                <span class="text-[10px] font-semibold uppercase tracking-wider">Secured by Paystack</span>
            </div>

            <!-- Floating Pay Button -->
            <div class="absolute bottom-0 left-0 w-full bg-white border-t border-gray-200 px-4 py-4 z-30 pb-8 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
                <button type="submit" :disabled="loading || !isFormValid" class="w-full flex justify-center items-center py-4 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-[#011B33] hover:bg-gray-800 transition-colors disabled:opacity-50">
                    <span x-show="!loading" x-text="'Pay ₦' + total.toLocaleString()"></span>
                    <span x-show="loading"><i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Processing...</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Step 2: Success Screen -->
    <div x-show="step === 2" style="display: none;" class="flex-grow flex flex-col items-center justify-center px-6 py-12 text-center bg-white h-full relative z-40">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 mx-auto">
            <i class="fa-solid fa-check text-4xl text-green-500"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-3">Payment Successful!</h2>
        <p class="text-gray-500 mb-8 leading-relaxed">
            SneakerHub NG has received your order and delivery details. You will receive a receipt via WhatsApp shortly.
        </p>

        <div class="w-full bg-gray-50 rounded-2xl p-5 text-left mb-8 border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-2">Order Reference</p>
            <p class="font-mono text-gray-900 font-bold mb-4">SH-892-KJH</p>

            <p class="text-xs text-gray-500 uppercase tracking-wider font-bold mb-2">Amount Paid</p>
            <p class="text-lg font-bold text-indigo-600" x-text="'₦' + total.toLocaleString()"></p>
        </div>

        <button @click="returnToChat" class="w-full flex justify-center items-center space-x-2 py-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-green-500 hover:bg-green-600 transition-colors">
            <i class="fa-brands fa-whatsapp text-lg"></i>
            <span>Return to Chat</span>
        </button>
    </div>

</div>

<script>
    function checkoutFlow() {
        return {
            step: 1,
            loading: false,
            subtotal: 25000,
            deliveryFee: 0,

            form: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get lgasForState() {
                if (this.form.state === 'Lagos') {
                    return [
                        { value: 'Ikeja', label: 'Ikeja (Mainland)' },
                        { value: 'Yaba', label: 'Yaba (Mainland)' },
                        { value: 'Lekki', label: 'Lekki (Island)' },
                        { value: 'Victoria Island', label: 'Victoria Island (Island)' }
                    ];
                }
                return [];
            },

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isFormValid() {
                return this.form.name && this.form.phone && this.form.state && this.form.lga && this.form.address;
            },

            calculateDelivery() {
                if (['Ikeja', 'Yaba'].includes(this.form.lga)) {
                    this.deliveryFee = 2500; // Mainland
                } else if (['Lekki', 'Victoria Island'].includes(this.form.lga)) {
                    this.deliveryFee = 4000; // Island
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                if (!this.isFormValid) return;

                this.loading = true;

                // Simulate payment gateway delay
                setTimeout(() => {
                    this.loading = false;
                    this.step = 2; // Show success screen
                    window.scrollTo(0,0);
                }, 1500);
            },

            returnToChat() {
                // In a real app, this would use a deep link intent to go back to the chat
                alert("Redirecting back to WhatsApp...");
            }
        }
    }
</script>
@endsection