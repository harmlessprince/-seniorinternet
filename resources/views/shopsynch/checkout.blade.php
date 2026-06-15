@extends('shopsynch.layout')

@section('content')
<div x-data="checkoutFlow()" class="bg-gray-50 min-h-screen relative pb-32">
    <!-- Payment Success State -->
    <div x-show="paymentStatus === 'success'" class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-white p-6" x-cloak>
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 shadow-sm">
            <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-600 text-center mb-8">ShoePlugNG has received your order and delivery details.</p>

        <div class="bg-gray-50 w-full p-4 rounded-xl border border-gray-100 mb-8">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-500 text-sm">Amount Paid</span>
                <span class="font-bold text-gray-900" x-text="'₦ ' + formatCurrency(total)"></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500 text-sm">Reference</span>
                <span class="font-mono text-sm text-gray-900">SHP-10928374</span>
            </div>
        </div>

        <button @click="paymentStatus = 'idle'" class="w-full bg-green-500 text-white font-bold py-4 rounded-xl shadow-md hover:bg-green-600 transition flex items-center justify-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            Return to Chat
        </button>
    </div>

    <!-- Main Checkout View -->
    <div x-show="paymentStatus !== 'success'">
        <!-- Top Section: Product Info -->
        <div class="bg-white p-6 shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-center mb-6">
                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 mr-3">SP</div>
                <h1 class="text-sm font-bold text-gray-700 uppercase tracking-wide">ShoePlugNG</h1>
            </div>

            <div class="flex items-start">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center mr-4 shrink-0 shadow-inner">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500 text-sm mt-1">Qty: 1</p>
                    <p class="text-blue-600 font-bold text-xl mt-2" x-text="'₦ ' + formatCurrency(subtotal)"></p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-8">
            <!-- Middle Section: Customer Details -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">1</span>
                    Your Details
                </h3>

                <div class="space-y-4">
                    <div>
                        <input type="text" x-model="customer.name" placeholder="Full Name" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg">
                    </div>
                    <div>
                        <input type="tel" x-model="customer.phone" placeholder="Phone Number (for delivery)" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg">
                    </div>
                    <div>
                        <input type="email" x-model="customer.email" placeholder="Email Address (Optional)" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg">
                    </div>
                </div>
            </div>

            <!-- Bottom Section: Logistics -->
            <div>
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">2</span>
                    Delivery Info
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <select x-model="delivery.state" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg appearance-none">
                                <option value="" disabled>State</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Abuja">Abuja</option>
                            </select>
                        </div>
                        <div>
                            <select x-model="delivery.lga" @change="updateDeliveryFee" :disabled="!delivery.state" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg appearance-none disabled:bg-gray-100 disabled:opacity-50">
                                <option value="" disabled>Area</option>
                                <option value="Mainland">Mainland</option>
                                <option value="Island">Island</option>
                                <option value="Outside">Outside Lagos</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <textarea x-model="delivery.address" rows="2" placeholder="Detailed Street Address" class="w-full border-gray-300 rounded-xl shadow-sm focus:ring-blue-500 focus:border-blue-500 p-4 bg-white border text-lg resize-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Trust Marker -->
            <div class="flex items-center justify-center text-gray-400 text-sm mt-8">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Secured by ShopSynch & Paystack
            </div>
        </div>

        <!-- Sticky Bottom Summary & Pay Button -->
        <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-4 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-20">
            <div class="flex justify-between items-end mb-4 px-2">
                <div>
                    <p class="text-sm text-gray-500">Total to pay</p>
                    <div class="flex items-center">
                        <span class="text-2xl font-bold text-gray-900" x-text="'₦ ' + formatCurrency(total)"></span>
                        <span x-show="deliveryFee > 0" class="text-xs text-gray-500 ml-2 block" x-text="`(+₦${formatCurrency(deliveryFee)} delivery)`"></span>
                    </div>
                </div>
            </div>
            <button @click="processPayment" :disabled="!isFormValid" :class="{'opacity-50 cursor-not-allowed': !isFormValid}" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition flex items-center justify-center text-lg">
                <span x-show="paymentStatus !== 'processing'">Pay Now</span>
                <span x-show="paymentStatus === 'processing'" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                </span>
            </button>
        </div>
    </div>
</div>

<script>
    function checkoutFlow() {
        return {
            subtotal: 35000,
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

            paymentStatus: 'idle', // idle, processing, success

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isFormValid() {
                return this.customer.name &&
                       this.customer.phone &&
                       this.delivery.state &&
                       this.delivery.lga &&
                       this.delivery.address;
            },

            updateDeliveryFee() {
                if (this.delivery.lga === 'Mainland') {
                    this.deliveryFee = 2500;
                } else if (this.delivery.lga === 'Island') {
                    this.deliveryFee = 4000;
                } else if (this.delivery.lga === 'Outside') {
                    this.deliveryFee = 6000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            formatCurrency(amount) {
                return amount.toLocaleString();
            },

            processPayment() {
                if (!this.isFormValid) return;

                this.paymentStatus = 'processing';

                // Simulate Paystack modal delay
                setTimeout(() => {
                    this.paymentStatus = 'success';
                    // Scroll to top for success view
                    window.scrollTo(0, 0);
                }, 1500);
            }
        }
    }
</script>
@endsection