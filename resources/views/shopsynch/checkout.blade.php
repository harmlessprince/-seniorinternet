@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutData()" class="flex flex-col h-full bg-white flex-grow relative">

    <!-- Trust Header -->
    <header class="py-4 px-6 bg-white border-b border-gray-100 flex items-center justify-between sticky top-0 z-10 shadow-sm">
        <div class="flex items-center">
            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mr-3 text-gray-500 font-bold text-sm">
                OS
            </div>
            <span class="font-bold text-gray-800 text-sm">Oluwafemi's Store</span>
        </div>
        <div class="flex items-center text-xs text-gray-500 bg-gray-50 px-2 py-1 rounded-md border border-gray-100">
            <i class="fas fa-lock text-primary mr-1.5"></i> Secure
        </div>
    </header>

    <div class="flex-grow overflow-y-auto pb-32">

        <!-- Step 1: Checkout Form -->
        <div x-show="step === 'checkout'" x-transition.opacity>
            <!-- Product Review -->
            <div class="bg-gray-50 px-6 py-8 border-b border-gray-100">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900 mb-1">AirForce 1 - Size 42</h1>
                        <p class="text-gray-500 text-sm">Qty: 1</p>
                    </div>
                    <p class="text-xl font-bold text-gray-900">₦25,000</p>
                </div>
            </div>

            <form @submit.prevent="processPayment" class="px-6 py-6 space-y-8">

                <!-- Contact Information -->
                <div>
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Contact Details</h2>
                    <div class="space-y-4">
                        <div>
                            <input type="text" x-model="form.name" placeholder="Full Name" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 border">
                        </div>
                        <div>
                            <input type="tel" x-model="form.phone" placeholder="Phone Number" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 border">
                        </div>
                        <div>
                            <input type="email" x-model="form.email" placeholder="Email Address (Optional)" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 border">
                        </div>
                    </div>
                </div>

                <!-- Delivery Information -->
                <div>
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Delivery Address</h2>
                    <div class="space-y-4">
                        <div class="flex space-x-4">
                            <div class="flex-1 relative">
                                <select x-model="form.state" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 appearance-none border">
                                    <option value="" disabled>State</option>
                                    <option value="Lagos">Lagos</option>
                                    <option value="Abuja">Abuja</option>
                                    <option value="Rivers">Rivers</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </div>
                            </div>
                            <div class="flex-1 relative">
                                <select x-model="form.lga" @change="calculateDelivery" :disabled="!form.state" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 appearance-none border disabled:bg-gray-50 disabled:text-gray-400">
                                    <option value="" disabled>LGA / City</option>
                                    <template x-if="form.state === 'Lagos'">
                                        <optgroup label="Lagos">
                                            <option value="Ikeja">Ikeja (Mainland)</option>
                                            <option value="Eti-Osa">Eti-Osa (Island)</option>
                                            <option value="Ikorodu">Ikorodu (Outside)</option>
                                        </optgroup>
                                    </template>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                                    <i class="fas fa-chevron-down text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <textarea x-model="form.address" placeholder="Detailed Street Address" required rows="2" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 py-3.5 px-4 bg-white text-gray-900 border"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100">
                    <div class="flex justify-between items-center mb-3 text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium text-gray-900">₦25,000</span>
                    </div>
                    <div class="flex justify-between items-center mb-4 text-sm pb-4 border-b border-gray-200">
                        <span class="text-gray-500">Delivery Fee</span>
                        <span class="font-medium text-gray-900" x-text="deliveryFee === 0 ? 'Calculated at next step' : '₦' + deliveryFee.toLocaleString()"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-gray-900">Total to Pay</span>
                        <span class="font-bold text-xl text-primary">₦<span x-text="total.toLocaleString()"></span></span>
                    </div>
                </div>

                <!-- Trust Badges -->
                <div class="flex justify-center items-center space-x-6 py-2 opacity-60">
                    <div class="flex items-center text-xs text-gray-500 font-medium">
                        <i class="fas fa-shield-check mr-1.5 text-lg"></i> SSL Secured
                    </div>
                    <div class="flex items-center text-xs text-gray-500 font-medium">
                        <i class="fas fa-credit-card mr-1.5 text-lg"></i> Safe Payment
                    </div>
                </div>

                <!-- Sticky Bottom Action -->
                <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto p-4 bg-white border-t border-gray-100 pb-8 z-20">
                    <button type="submit" :disabled="!isFormValid() || processing" class="w-full bg-primary hover:bg-primary_dark text-white font-bold py-4 px-4 rounded-xl shadow-xl shadow-primary/30 transition-all transform active:scale-95 flex items-center justify-center text-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!processing">Pay ₦<span x-text="total.toLocaleString()"></span></span>
                        <span x-show="processing" class="flex items-center">
                            <i class="fas fa-circle-notch fa-spin mr-2"></i> Processing...
                        </span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 2: Success Screen -->
        <div x-show="step === 'success'" style="display: none;" class="px-6 py-12 text-center h-full flex flex-col justify-center mt-10">
            <div class="w-24 h-24 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check text-4xl text-primary"></i>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
            <p class="text-gray-500 mb-8 px-4">Oluwafemi's Store has received your order and delivery details. Your receipt has been sent.</p>

            <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 mb-8 text-left">
                <p class="text-sm text-gray-500 mb-1">Order Reference</p>
                <p class="font-mono font-bold text-gray-900">#ORD-83742910</p>
            </div>

            <a href="https://wa.me/" class="w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 px-4 rounded-xl shadow-lg transition-all flex items-center justify-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Return to Chat
            </a>
        </div>

    </div>
</div>

<script>
    function checkoutData() {
        return {
            step: 'checkout', // 'checkout' or 'success'
            processing: false,
            basePrice: 25000,
            deliveryFee: 0,

            form: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get total() {
                return this.basePrice + this.deliveryFee;
            },

            calculateDelivery() {
                // Mock dynamic calculation based on LGA
                if (this.form.lga === 'Ikeja') {
                    this.deliveryFee = 2500;
                } else if (this.form.lga === 'Eti-Osa') {
                    this.deliveryFee = 4000;
                } else if (this.form.lga === 'Ikorodu') {
                    this.deliveryFee = 6000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            isFormValid() {
                return this.form.name.trim() !== '' &&
                       this.form.phone.trim() !== '' &&
                       this.form.state !== '' &&
                       this.form.lga !== '' &&
                       this.form.address.trim() !== '';
            },

            processPayment() {
                if (this.isFormValid()) {
                    this.processing = true;

                    // Mock payment gateway delay
                    setTimeout(() => {
                        this.processing = false;
                        this.step = 'success';
                        window.scrollTo(0, 0);
                    }, 1500);
                }
            }
        }
    }
</script>
@endsection
