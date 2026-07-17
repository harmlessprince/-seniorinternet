@extends('shopsynch.layouts.main')

@section('title', 'Secure Checkout')

{{-- Customer views hide the standard header/footer for a more immersive experience --}}
@section('main-classes', 'p-0')

@section('content')
<div x-data="checkoutFlow()" class="bg-gray-50 min-h-screen pb-32">

    <!-- Merchant Header Banner -->
    <div class="bg-indigo-600 px-4 pt-8 pb-12 text-white relative rounded-b-[40px] shadow-sm">
        <!-- Trust badge top right -->
        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm px-2 py-1 rounded text-[10px] font-medium flex items-center space-x-1">
            <i class="fa-solid fa-lock text-green-300"></i>
            <span>Secure Checkout</span>
        </div>

        <div class="flex flex-col items-center text-center mt-2">
            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-md mb-3 text-indigo-600 font-bold text-xl">
                CO
            </div>
            <h1 class="text-xl font-bold tracking-tight">Chukwuemeka Store</h1>
            <p class="text-indigo-200 text-sm mt-1">Verified Merchant</p>
        </div>
    </div>

    <!-- Main Form Container -->
    <div class="px-4 -mt-8 relative z-10 space-y-4">

        <!-- Product Summary Card -->
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="w-20 h-20 bg-gray-100 rounded-xl overflow-hidden shrink-0 border border-gray-200">
                <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h2 class="font-bold text-gray-900 text-sm leading-tight">Nike Air Force 1 - Size 42</h2>
                <div class="flex items-center space-x-2 mt-2">
                    <span class="text-xs text-gray-500">Qty:</span>
                    <span class="text-sm font-semibold bg-gray-100 px-2 py-0.5 rounded">1</span>
                </div>
                <p class="font-bold text-indigo-600 mt-1">₦ 35,000</p>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                <div class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">1</div>
                <span>Your Details</span>
            </h3>

            <div>
                <input x-model="customerName" type="text" placeholder="Full Name" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
            </div>

            <div>
                <input x-model="customerPhone" type="tel" placeholder="WhatsApp Phone Number" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
            </div>

            <div>
                <input x-model="customerEmail" type="email" placeholder="Email Address (Optional)" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors">
            </div>
        </div>

        <!-- Delivery Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="font-bold text-gray-900 flex items-center space-x-2">
                <div class="w-6 h-6 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">2</div>
                <span>Delivery Address</span>
            </h3>

            <div class="grid grid-cols-2 gap-3">
                <div class="relative">
                    <select x-model="state" class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 pr-8 shadow-sm transition-colors">
                        <option value="" disabled selected>State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Ogun">Ogun</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>

                <div class="relative">
                    <select x-model="lga" @change="calculateDelivery()" :disabled="!state" :class="{'opacity-50 cursor-not-allowed': !state}" class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 pr-8 shadow-sm transition-colors">
                        <option value="" disabled selected>LGA</option>
                        <option value="Ikeja">Ikeja</option>
                        <option value="Lekki">Lekki</option>
                        <option value="Yaba">Yaba</option>
                        <option value="Other">Other</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div>
                <textarea x-model="address" rows="2" placeholder="Detailed Street Address (e.g. 15 Computer Village Rd)" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block p-3 shadow-sm transition-colors resize-none"></textarea>
            </div>
        </div>

    </div>

    <!-- Sticky Bottom Payment Bar -->
    <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white border-t border-gray-200 p-4 shadow-[0_-10px_40px_-15px_rgba(0,0,0,0.1)] z-20">

        <div class="flex justify-between items-center mb-3">
            <span class="text-sm text-gray-500">Subtotal</span>
            <span class="text-sm font-semibold text-gray-900">₦ 35,000</span>
        </div>

        <div class="flex justify-between items-center mb-3 pb-3 border-b border-gray-100">
            <span class="text-sm text-gray-500">Delivery</span>
            <span class="text-sm font-semibold text-gray-900" x-text="deliveryFee > 0 ? '₦ ' + deliveryFee.toLocaleString() : (lga ? 'Calculating...' : 'Select location')"></span>
        </div>

        <div class="flex justify-between items-end mb-4">
            <span class="text-base font-bold text-gray-900">Total to Pay</span>
            <span class="text-2xl font-black text-indigo-600" x-text="'₦ ' + total.toLocaleString()"></span>
        </div>

        <button @click="processPayment()" :disabled="!isFormValid || processing" :class="{'opacity-50 cursor-not-allowed': !isFormValid, 'opacity-90': processing}" class="w-full text-white bg-gray-900 hover:bg-black focus:ring-4 focus:ring-gray-300 font-bold rounded-xl text-lg px-5 py-4 text-center transition-all shadow-md active:scale-95 flex items-center justify-center space-x-2">
            <span x-show="!processing">Pay Now</span>
            <span x-show="processing" style="display:none;"><i class="fa-solid fa-circle-notch fa-spin"></i> Processing...</span>
        </button>

        <div class="mt-3 flex items-center justify-center space-x-2 text-[10px] text-gray-400 font-medium">
            <i class="fa-solid fa-lock"></i>
            <span>Secured by ShopSynch & Paystack</span>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            customerName: '',
            customerPhone: '',
            customerEmail: '',
            state: '',
            lga: '',
            address: '',

            itemPrice: 35000,
            deliveryFee: 0,
            processing: false,

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            get isFormValid() {
                return this.customerName && this.customerPhone && this.state && this.lga && this.address;
            },

            calculateDelivery() {
                // Mock calculation based on LGA
                if (!this.lga) {
                    this.deliveryFee = 0;
                    return;
                }

                if (this.lga === 'Lekki') {
                    this.deliveryFee = 4000;
                } else if (this.lga === 'Ikeja' || this.lga === 'Yaba') {
                    this.deliveryFee = 2500;
                } else {
                    this.deliveryFee = 6000;
                }
            },

            processPayment() {
                if (!this.isFormValid) return;

                this.processing = true;

                // Simulate payment gateway redirect/processing
                setTimeout(() => {
                    // Redirect to success page
                    window.location.href = "{{ route('shopsynch.customer.success', ['link_id' => 'xyz123']) }}";
                }, 1500);
            }
        }))
    })
</script>
@endsection
