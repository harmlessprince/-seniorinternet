@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkoutProcess()" class="flex-1 flex flex-col bg-gray-50 h-full relative">

    <!-- Main Form State -->
    <div x-show="!isSuccess" class="flex-1 overflow-y-auto pb-24">

        <!-- Trust Banner -->
        <div class="bg-[#001b38] text-white py-3 px-4 flex items-center justify-center gap-2 shadow-md">
            <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="text-xs font-semibold tracking-wide uppercase">Secured by Paystack</span>
        </div>

        <!-- Product Summary Section -->
        <div class="bg-white p-6 shadow-sm mb-2">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 text-sm">
                    VK
                </div>
                <p class="text-sm font-bold text-gray-600">Verified Kicks Ltd</p>
            </div>

            <div class="flex gap-4">
                <div class="w-24 h-24 bg-gray-100 rounded-xl flex items-center justify-center">
                    <!-- Placeholder for product image -->
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex-1 flex flex-col justify-center">
                    <h1 class="text-xl font-bold text-gray-900 mb-1 leading-tight">AirForce 1 - Size 42</h1>
                    <p class="text-2xl font-black text-gray-900">₦35,000</p>
                    <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="bg-white p-6 shadow-sm mb-2">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Contact Details</h2>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg transition-colors bg-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg transition-colors bg-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" placeholder="john@example.com" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg transition-colors bg-transparent">
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        <div class="bg-white p-6 shadow-sm mb-6 relative">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Delivery Address</h2>
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                        <select class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg bg-transparent appearance-none">
                            <option>Lagos</option>
                            <option>Abuja</option>
                            <option>Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">City / LGA</label>
                        <select x-model="lga" @change="calculateDelivery" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg bg-transparent appearance-none">
                            <option value="">Select LGA</option>
                            <option value="ikeja">Ikeja</option>
                            <option value="lekki">Lekki</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="customer.address" rows="2" placeholder="House number and street name" class="w-full border-b-2 border-gray-200 py-2 focus:outline-none focus:border-gray-900 text-lg transition-colors bg-transparent resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Summary & Fixed Action Area -->
        <div class="fixed sm:absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 px-6 py-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-20 sm:max-w-md sm:mx-auto">
            <div class="flex justify-between text-sm mb-2">
                <span class="text-gray-500 font-medium">Subtotal</span>
                <span class="font-bold text-gray-800">₦35,000</span>
            </div>
            <div class="flex justify-between text-sm mb-4 border-b border-gray-100 pb-4">
                <span class="text-gray-500 font-medium">Delivery Fee</span>
                <span class="font-bold text-gray-800" x-text="'₦' + deliveryFee"></span>
            </div>
            <div class="flex justify-between items-end mb-4">
                <span class="text-gray-900 font-bold text-lg">Total</span>
                <span class="font-black text-3xl text-gray-900" x-text="'₦' + (35000 + deliveryFee).toLocaleString()"></span>
            </div>

            <button
                @click="processPayment"
                :disabled="!isValid"
                :class="!isValid ? 'bg-gray-300 text-gray-500' : 'bg-[#00C3F8] hover:bg-[#00a8d6] text-white shadow-lg transform hover:-translate-y-0.5'"
                class="w-full py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2 transition-all duration-200">
                <svg x-show="isProcessing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span x-text="isProcessing ? 'Processing...' : 'Pay Now'"></span>
            </button>
            <div class="flex justify-center mt-3 gap-1 items-center">
                 <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                 <p class="text-xs text-gray-400 font-medium">Payments are secure and encrypted</p>
            </div>
        </div>
    </div>

    <!-- Success State -->
    <div x-show="isSuccess" class="flex-1 flex flex-col items-center justify-center p-6 bg-white" style="display: none;">
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-3xl font-black text-gray-900 mb-4 text-center">Payment Successful!</h1>
        <p class="text-gray-600 text-center mb-8 text-lg">
            Verified Kicks Ltd has received your order and delivery details. We've also sent you a receipt on WhatsApp.
        </p>

        <div class="bg-gray-50 border border-gray-200 rounded-2xl w-full p-6 mb-8">
            <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-2">Transaction Ref</p>
            <p class="font-mono text-gray-900 font-bold text-lg mb-4">TX-ABC123XYZ</p>

            <p class="text-sm text-gray-500 font-bold uppercase tracking-wider mb-2">Total Paid</p>
            <p class="font-black text-gray-900 text-2xl" x-text="'₦' + (35000 + deliveryFee).toLocaleString()"></p>
        </div>

        <button class="w-full bg-[#25D366] hover:bg-[#128c7e] text-white py-4 rounded-xl font-bold text-lg flex justify-center items-center gap-2 shadow-lg transition-colors">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
            Return to WhatsApp
        </button>
    </div>
</div>

<script>
    function checkoutProcess() {
        return {
            customer: {
                name: '',
                phone: '',
                address: ''
            },
            lga: '',
            deliveryFee: 0,
            isProcessing: false,
            isSuccess: false,

            get isValid() {
                return this.customer.name && this.customer.phone && this.customer.address && this.lga;
            },

            calculateDelivery() {
                if(this.lga === 'ikeja') this.deliveryFee = 2500;
                else if(this.lga === 'lekki') this.deliveryFee = 4000;
                else if(this.lga === 'other') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            processPayment() {
                if(!this.isValid) return;

                this.isProcessing = true;

                // Simulate payment gateway interaction
                setTimeout(() => {
                    this.isProcessing = false;
                    this.isSuccess = true;
                    // Scroll to top to ensure success message is visible
                    window.scrollTo(0,0);
                }, 2000);
            }
        }
    }
</script>
@endsection
