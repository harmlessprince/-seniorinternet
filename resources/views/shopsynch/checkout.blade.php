@extends('shopsynch.layouts.app')

@section('title', '| Checkout')

@section('content')
<div class="flex-1 flex flex-col h-full bg-white relative pb-32" x-data="checkoutForm()">

    <div x-show="!paymentSuccess" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <!-- Merchant Info -->
        <div class="bg-gray-50 px-6 py-6 border-b border-gray-100 text-center">
            <div class="w-16 h-16 bg-black text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-3 shadow-md">
                EK
            </div>
            <p class="text-sm text-gray-500 mb-1">You are buying from</p>
            <h2 class="text-xl font-bold text-gray-900">Emeka's Kicks</h2>
            <div class="flex items-center justify-center mt-2 text-green-600 text-xs font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                Verified Merchant
            </div>
        </div>

        <!-- Product Summary -->
        <div class="px-6 py-6 border-b border-gray-100">
            <div class="flex items-center">
                <div class="w-16 h-16 bg-blue-50 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-8 h-8 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                    <p class="text-gray-500">Qty: 1</p>
                </div>
                <p class="font-bold text-gray-900 text-xl">₦45,000</p>
            </div>
        </div>

        <!-- Customer Info Form -->
        <div class="px-6 py-6 space-y-6">
            <h3 class="text-lg font-bold text-gray-900">Your Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border text-lg">
            </div>

            <h3 class="text-lg font-bold text-gray-900 pt-4 border-t border-gray-100 mt-6">Delivery Address</h3>

            <div class="flex space-x-4">
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="delivery.state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border">
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                </div>
                <div class="w-1/2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                    <select x-model="delivery.lga" @change="calculateFee" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 h-12 px-4 border">
                        <option value="" disabled selected>Select Area</option>
                        <option value="island">Lekki / V.I / Ikoyi</option>
                        <option value="mainland">Ikeja / Surulere</option>
                        <option value="outskirts">Ikorodu / Epe</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                <textarea x-model="delivery.address" rows="3" placeholder="Street name, house number..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-4 border text-lg"></textarea>
            </div>
        </div>

        <!-- Order Summary & Pay Button Pinned -->
        <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-6 z-20 pb-8 shadow-[0_-10px_40px_rgba(0,0,0,0.1)]">
            <div class="flex justify-between items-center mb-2 text-sm text-gray-500">
                <span>Subtotal</span>
                <span>₦45,000</span>
            </div>
            <div class="flex justify-between items-center mb-4 text-sm text-gray-500">
                <span>Delivery Fee</span>
                <span x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Calculate at checkout'"></span>
            </div>
            <div class="flex justify-between items-center mb-6">
                <span class="font-bold text-gray-900">Total to Pay</span>
                <span class="font-bold text-2xl text-gray-900">₦<span x-text="totalPrice.toLocaleString()"></span></span>
            </div>

            <button type="button" @click="processPayment" :disabled="!isReady" :class="{ 'opacity-50 cursor-not-allowed': !isReady }" class="w-full bg-green-500 text-white font-bold h-14 rounded-xl shadow-lg hover:bg-green-600 transition active:scale-95 flex items-center justify-center text-xl mb-3">
                <svg x-show="isProcessing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                <span x-text="isProcessing ? 'Processing...' : 'Pay Now'"></span>
            </button>

            <!-- Trust Markers -->
            <div class="flex justify-center items-center text-xs text-gray-400">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                Secured by Paystack & ShopSynch
            </div>
        </div>
    </div>

    <!-- Success Screen -->
    <div x-show="paymentSuccess" style="display: none;" class="absolute inset-0 z-50 bg-white flex flex-col items-center justify-center p-6 text-center" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-8 shadow-inner relative">
            <!-- Animated checkmark or dots can go here, using standard SVG for now -->
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-3xl font-bold text-gray-900 mb-4">Payment Successful!</h2>

        <p class="text-gray-500 text-lg mb-8 leading-relaxed">
            Emeka's Kicks has received your order and delivery details.<br><br>
            <span x-show="!customer.email">Your receipt will be sent directly to your WhatsApp.</span>
            <span x-show="customer.email">Your receipt has been sent to your email and WhatsApp.</span>
        </p>

        <div class="bg-gray-50 rounded-xl p-4 w-full mb-8 border border-gray-100 flex justify-between items-center">
             <span class="text-gray-500">Amount Paid</span>
             <span class="font-bold text-gray-900 text-lg">₦<span x-text="totalPrice.toLocaleString()"></span></span>
        </div>

        <a href="https://wa.me/message" class="w-full bg-black text-white font-bold h-14 rounded-xl shadow-lg hover:bg-gray-800 transition active:scale-95 flex items-center justify-center text-lg">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 21.172c-1.636 0-3.21-.424-4.606-1.229l-.33-.19-3.418.896.913-3.333-.209-.332a9.71 9.71 0 0 1-1.487-5.21c0-5.36 4.364-9.72 9.723-9.72 2.597 0 5.038 1.01 6.874 2.847 1.835 1.836 2.847 4.276 2.847 6.874 0 5.36-4.364 9.72-9.722 9.72h-.001l.001-.003zm0-17.771c-4.444 0-8.06 3.616-8.06 8.06 0 1.42.368 2.805 1.066 4.02l.142.247-.63 2.302 2.357-.618.239.141c1.171.69 2.5 1.053 3.864 1.053h.001c4.443 0 8.058-3.616 8.058-8.06 0-2.152-.838-4.175-2.36-5.697a8.04 8.04 0 0 0-5.694-2.365l.001-.002zm4.417 10.963c-.242-.121-1.433-.707-1.654-.789-.221-.082-.382-.121-.543.121-.161.242-.624.789-.765.95-.141.161-.282.182-.524.06-1.124-.564-2.128-1.196-2.946-2.45-.098-.15-.011-.235.048-.295.054-.055.121-.141.182-.212.06-.07.08-.121.121-.202.04-.08.02-.151-.01-.212-.03-.06-.543-1.312-.744-1.796-.195-.47-.394-.407-.543-.414-.141-.008-.302-.008-.463-.008-.161 0-.423.06-.644.302-.221.242-.845.828-.845 2.019s.865 2.342.986 2.503c.121.161 1.708 2.605 4.137 3.652 1.488.643 2.115.688 2.915.58 1.011-.137 2.378-.971 2.713-1.91.336-.939.336-1.745.236-1.91-.1-.165-.362-.266-.604-.387l.001-.002z"/></svg>
            Return to WhatsApp
        </a>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutForm', () => ({
            basePrice: 45000,
            deliveryFee: 0,

            customer: {
                name: '',
                phone: '',
                email: ''
            },

            delivery: {
                state: 'lagos',
                lga: '',
                address: ''
            },

            isProcessing: false,
            paymentSuccess: false,

            get totalPrice() {
                return this.basePrice + this.deliveryFee;
            },

            get isReady() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.delivery.lga !== '' &&
                       this.delivery.address.trim() !== '' &&
                       !this.isProcessing;
            },

            calculateFee() {
                // Simulate dynamic fee calculation based on LGA
                if (this.delivery.lga === 'island') {
                    this.deliveryFee = 4000;
                } else if (this.delivery.lga === 'mainland') {
                    this.deliveryFee = 2500;
                } else if (this.delivery.lga === 'outskirts') {
                    this.deliveryFee = 6000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                if (this.isReady) {
                    this.isProcessing = true;
                    // Simulate payment gateway delay
                    setTimeout(() => {
                        this.isProcessing = false;
                        this.paymentSuccess = true;
                        window.scrollTo(0, 0); // Scroll to top for success screen
                    }, 1500);
                }
            }
        }))
    })
</script>
@endsection
