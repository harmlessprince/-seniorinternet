@extends('shopsynch.layouts.app')

@section('content')
<div x-data="{
        step: 1,
        state: '',
        lga: '',
        deliveryFee: 0,
        subtotal: 35000,
        fullName: '',
        phone: '',
        address: '',
        isProcessing: false,
        updateDeliveryFee() {
            if(this.state === 'lagos') {
                if(this.lga === 'ikeja') this.deliveryFee = 2500;
                else if(this.lga === 'lekki') this.deliveryFee = 4000;
                else this.deliveryFee = 3000;
            } else if (this.state) {
                this.deliveryFee = 6000;
            } else {
                this.deliveryFee = 0;
            }
        },
        goToSummary() {
            if(this.fullName && this.phone && this.address && this.state && this.lga) {
                this.step = 2;
                window.scrollTo(0, 0);
            }
        },
        processPayment() {
            this.isProcessing = true;
            // Mock payment gateway delay
            setTimeout(() => {
                this.isProcessing = false;
                this.step = 3;
            }, 1500);
        }
    }" class="flex-1 flex flex-col h-full bg-gray-50 pb-24">

    <!-- Header / Trust Marker -->
    <div class="bg-white px-4 py-3 shadow-sm border-b border-gray-100 flex items-center justify-center sticky top-0 z-10">
        <div class="flex items-center space-x-2 text-gray-800">
            <i class="fas fa-lock text-primary text-xs"></i>
            <span class="text-xs font-bold uppercase tracking-wider">Secured Checkout</span>
        </div>
    </div>

    <!-- Step 1: Info Capture -->
    <div x-show="step === 1" x-transition.opacity class="flex-1">
        <!-- Product Summary -->
        <div class="bg-white p-5 border-b border-gray-100">
            <div class="flex items-center space-x-2 mb-4">
                <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center text-primary font-bold text-xs">
                    JD
                </div>
                <span class="text-sm font-medium text-gray-500">John's Store</span>
            </div>

            <div class="flex items-start space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 flex-shrink-0">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="font-bold text-gray-900">₦35,000</p>
                </div>
            </div>
        </div>

        <div class="p-5 space-y-6">
            <!-- Contact Info -->
            <div class="space-y-4">
                <h3 class="font-bold text-gray-900 text-sm flex items-center"><span class="w-6 h-6 rounded-full bg-gray-900 text-white flex items-center justify-center text-xs mr-2">1</span> Contact Details</h3>

                <div>
                    <input type="text" x-model="fullName" placeholder="Full Name" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-white text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm">
                </div>
                <div>
                    <input type="tel" x-model="phone" placeholder="Phone Number (e.g. 080...)" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-white text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm">
                </div>
                <div>
                    <input type="email" placeholder="Email Address (Optional)" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-white text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm">
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="space-y-4">
                <h3 class="font-bold text-gray-900 text-sm flex items-center"><span class="w-6 h-6 rounded-full bg-gray-900 text-white flex items-center justify-center text-xs mr-2">2</span> Delivery Address</h3>

                <div class="grid grid-cols-2 gap-3">
                    <select x-model="state" @change="updateDeliveryFee(); lga = '';" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-white text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm appearance-none">
                        <option value="">Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>

                    <select x-model="lga" @change="updateDeliveryFee" :disabled="!state" :class="{'bg-gray-50 opacity-70': !state, 'bg-white': state}" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm appearance-none">
                        <option value="">Select LGA</option>
                        <template x-if="state === 'lagos'">
                            <>
                                <option value="ikeja">Ikeja</option>
                                <option value="lekki">Lekki/Eti-Osa</option>
                                <option value="surulere">Surulere</option>
                            </>
                        </template>
                        <template x-if="state !== 'lagos' && state !== ''">
                            <option value="other">Central</option>
                        </template>
                    </select>
                </div>

                <div>
                    <textarea x-model="address" placeholder="Detailed Street Address (House number, street name)" rows="3" class="w-full rounded-xl border-gray-300 border px-4 py-3.5 bg-white text-gray-800 focus:ring-primary focus:border-primary outline-none shadow-sm resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Sticky Bottom Bar -->
        <div class="fixed md:absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-20">
            <button @click="goToSummary" :disabled="!fullName || !phone || !address || !state || !lga" :class="{ 'opacity-50 cursor-not-allowed': !fullName || !phone || !address || !state || !lga }" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg shadow-primary/30 transition-transform active:scale-95 text-lg">
                Continue to Payment
            </button>
        </div>
    </div>

    <!-- Step 2: Summary & Payment -->
    <div x-show="step === 2" style="display: none;" x-transition.opacity class="flex-1 flex flex-col">
        <div class="p-5 flex-1">
            <button @click="step = 1" class="text-gray-500 font-medium text-sm mb-6 flex items-center hover:text-gray-900 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Back to details
            </button>

            <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 space-y-4 mb-8">
                <div class="flex justify-between items-center text-gray-600">
                    <span>AirForce 1 - Size 42 (x1)</span>
                    <span class="font-medium">₦35,000</span>
                </div>

                <div class="flex justify-between items-center text-gray-600 border-b border-dashed border-gray-200 pb-4">
                    <span>Delivery (<span x-text="lga" class="capitalize"></span>)</span>
                    <span class="font-medium">₦<span x-text="deliveryFee.toLocaleString()"></span></span>
                </div>

                <div class="flex justify-between items-center pt-2">
                    <span class="font-bold text-gray-900 text-lg">Total to Pay</span>
                    <span class="font-bold text-primary text-2xl">₦<span x-text="(subtotal + deliveryFee).toLocaleString()"></span></span>
                </div>
            </div>

            <div class="flex items-center justify-center space-x-2 text-xs text-gray-500 bg-gray-100 py-3 rounded-lg">
                <i class="fas fa-shield-check text-primary"></i>
                <span>Payments processed securely by Paystack</span>
            </div>
        </div>

        <!-- Sticky Bottom Bar -->
        <div class="fixed md:absolute bottom-0 left-0 right-0 p-4 bg-white border-t border-gray-100 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-20">
            <button @click="processPayment" :disabled="isProcessing" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl shadow-xl shadow-gray-900/30 flex items-center justify-center space-x-2 transition-transform active:scale-95 text-lg">
                <span x-show="!isProcessing">Pay ₦<span x-text="(subtotal + deliveryFee).toLocaleString()"></span></span>
                <i x-show="isProcessing" class="fas fa-spinner fa-spin"></i>
                <span x-show="isProcessing">Processing...</span>
            </button>
        </div>
    </div>

    <!-- Step 3: Success -->
    <div x-show="step === 3" style="display: none;" x-transition.opacity class="flex-1 flex flex-col items-center justify-center p-6 text-center bg-white">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-primary mb-6 relative">
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-75"></div>
            <i class="fas fa-check text-5xl relative z-10"></i>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 mb-4 tracking-tight">Payment Successful!</h2>

        <p class="text-gray-600 mb-8 leading-relaxed">
            John's Store has received your order and delivery details. A receipt has been sent to your WhatsApp.
        </p>

        <div class="bg-gray-50 rounded-xl p-4 w-full mb-8 border border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Order Reference</p>
            <p class="font-mono font-bold text-gray-800">REF-849201</p>
        </div>

        <button class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/30 flex items-center justify-center space-x-2 transition-transform active:scale-95 text-lg mt-auto">
            <i class="fab fa-whatsapp text-xl"></i>
            <span>Return to Chat</span>
        </button>
    </div>

</div>
@endsection