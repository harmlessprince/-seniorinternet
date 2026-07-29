@extends('shopsynch.layouts.app')

@section('title', 'Checkout')

@section('header')
<header class="bg-white border-b border-gray-100 p-4 sticky top-0 z-10 flex justify-between items-center shadow-sm">
    <div class="flex items-center">
        <div class="w-8 h-8 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm mr-2 shrink-0">
            V
        </div>
        <span class="font-bold text-gray-900 text-sm">Vendor Name</span>
    </div>
    <div class="flex items-center text-xs text-gray-500 font-medium bg-gray-100 px-2.5 py-1 rounded-full">
        <i class="fa-solid fa-lock text-[10px] mr-1.5"></i> Secured
    </div>
</header>
@endsection

@section('content')
<div class="flex-1 flex flex-col bg-gray-50" x-data="checkoutForm()">

    <!-- Top Section (What they are buying) -->
    <div class="bg-white p-6 pb-8 rounded-b-3xl shadow-sm border-b border-gray-100 mb-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">Order Summary</h2>
        </div>

        <div class="flex items-start">
            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 mr-4 shrink-0 border border-gray-200">
                <i class="fa-regular fa-image text-2xl"></i>
            </div>
            <div class="flex-1">
                <h3 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h3>
                <p class="text-sm text-gray-500 mt-1 mb-2">Qty: 1</p>
                <p class="font-bold text-gray-900 text-lg" x-text="formatCurrency(itemPrice)"></p>
            </div>
        </div>
    </div>

    <!-- Main Form Content -->
    <div class="px-5 pb-32">

        <!-- Middle Section (Who they are) -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-4">
            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider flex items-center">
                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">1</div>
                Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="John Doe" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                    <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal text-xs">(Optional)</span></label>
                    <input type="email" x-model="email" placeholder="john@example.com" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all">
                </div>
            </div>
        </div>

        <!-- Bottom Section (Where it's going) -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 mb-4">
            <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider flex items-center">
                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">2</div>
                Delivery Info
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select x-model="state" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none">
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja</option>
                            <option value="rivers">Rivers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                    <div class="relative">
                        <select x-model="lga" @change="calculateDelivery" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none">
                            <option value="" disabled selected>Select Area</option>
                            <optgroup label="Mainland">
                                <option value="ikeja">Ikeja</option>
                                <option value="surulere">Surulere</option>
                                <option value="yaba">Yaba</option>
                            </optgroup>
                            <optgroup label="Island">
                                <option value="lekki">Lekki</option>
                                <option value="vi">Victoria Island</option>
                                <option value="ikoyi">Ikoyi</option>
                            </optgroup>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="House number, street name, nearest landmark..." class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 transition-all resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- Trust Markers -->
        <div class="flex justify-center items-center gap-4 text-gray-400 py-4 opacity-60">
            <div class="flex items-center text-xs font-medium">
                <i class="fa-solid fa-shield-halved mr-1.5"></i> Secure Payment
            </div>
            <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
            <div class="flex items-center text-xs font-medium">
                ShopSynch
            </div>
        </div>

    </div>

    <!-- Sticky Bottom Payment Summary & Button -->
    <div class="fixed sm:absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-5 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] z-20">

        <div class="flex justify-between items-end mb-4">
            <div>
                <p class="text-xs text-gray-500 mb-1 flex items-center">
                    Subtotal: <span x-text="formatCurrency(itemPrice)" class="ml-1 font-medium text-gray-700"></span>
                </p>
                <template x-if="deliveryFee > 0">
                    <p class="text-xs text-gray-500 flex items-center">
                        Delivery: <span x-text="formatCurrency(deliveryFee)" class="ml-1 font-medium text-gray-700"></span>
                    </p>
                </template>
                <template x-if="deliveryFee === 0 && lga === ''">
                    <p class="text-xs text-blue-600 flex items-center">
                        Select Area for delivery fee
                    </p>
                </template>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 font-medium mb-0.5">Total to Pay</p>
                <p class="text-2xl font-bold text-gray-900" x-text="formatCurrency(total)"></p>
            </div>
        </div>

        <button @click="processPayment"
            :disabled="!isValid"
            class="w-full text-white bg-gray-900 hover:bg-black font-semibold rounded-xl text-lg px-5 py-4 text-center disabled:opacity-50 disabled:cursor-not-allowed transition-all shadow-lg flex items-center justify-center transform active:scale-[0.98]">
            <template x-if="isProcessing">
                <i class="fa-solid fa-circle-notch fa-spin mr-2"></i>
            </template>
            <span x-text="isProcessing ? 'Processing...' : 'Pay Now'"></span>
            <i class="fa-solid fa-lock ml-2 text-sm opacity-80" x-show="!isProcessing"></i>
        </button>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutForm', () => ({
            itemPrice: 25000,
            deliveryFee: 0,

            fullName: '',
            phone: '',
            email: '',

            state: 'lagos',
            lga: '',
            address: '',

            isProcessing: false,

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            get isValid() {
                return this.fullName.trim() !== '' &&
                       this.phone.trim() !== '' &&
                       this.lga !== '' &&
                       this.address.trim() !== '';
            },

            formatCurrency(amount) {
                return '₦' + amount.toLocaleString('en-NG');
            },

            calculateDelivery() {
                // Mock dynamic delivery calculation based on LGA
                const islandLGAs = ['lekki', 'vi', 'ikoyi'];
                const mainlandLGAs = ['ikeja', 'surulere', 'yaba'];

                if (islandLGAs.includes(this.lga)) {
                    this.deliveryFee = 4000;
                } else if (mainlandLGAs.includes(this.lga)) {
                    this.deliveryFee = 2500;
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                if (!this.isValid) return;

                this.isProcessing = true;

                // Mock payment gateway modal pop-up and success
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.customer.success') }}";
                }, 1500);
            }
        }))
    })
</script>
@endsection
