@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="bg-gray-50 pb-28 min-h-screen" x-data="checkoutProcess()">
    <!-- Top Section (What they are buying) -->
    <div class="bg-white px-6 pt-8 pb-6 border-b border-gray-200 shadow-sm relative z-10">
        <!-- Merchant Info -->
        <div class="flex items-center justify-center mb-6">
            <div class="w-10 h-10 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center font-bold text-lg mr-3">
                S
            </div>
            <span class="text-gray-600 font-medium">SneakerHub NG</span>
        </div>

        <!-- Product Details -->
        <div class="flex items-center mb-4">
            <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 border border-gray-200">
                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <div class="flex-1">
                <h1 class="text-xl font-bold text-gray-900 leading-tight">AirForce 1 - Size 42</h1>
                <p class="text-gray-500 text-sm mt-1">Qty: 1</p>
            </div>
            <div class="text-right">
                <span class="block font-bold text-gray-900 text-lg">₦45,000</span>
            </div>
        </div>
    </div>

    <div class="px-5 py-6 space-y-6">

        <!-- Trust Marker -->
        <div class="flex items-center justify-center space-x-2 text-xs font-medium text-green-700 bg-green-50 py-2 rounded-lg border border-green-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <span>Secured Checkout by ShopSynch</span>
        </div>

        <!-- Middle Section (Who they are) -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Your Details</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50">
                </div>
            </div>
        </div>

        <!-- Bottom Section (Where it's going) -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h2 class="text-sm font-bold text-gray-800 mb-4 uppercase tracking-wider">Delivery Details</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50 appearance-none">
                        <option value="lagos">Lagos State</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City / LGA</label>
                    <select x-model="delivery.lga" @change="updateDeliveryFee" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50 appearance-none">
                        <option value="" disabled selected>Select Area</option>
                        <option value="ikeja">Ikeja / Mainland</option>
                        <option value="lekki">Lekki / Island</option>
                        <option value="epe">Epe / Outskirts</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                    <textarea x-model="delivery.address" rows="2" placeholder="House number, street name..." class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 py-3 px-4 border bg-gray-50"></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- Summary & Payment (Sticky Bottom) -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-5 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] max-w-md mx-auto">
        <div class="flex justify-between text-sm text-gray-600 mb-2">
            <span>Subtotal</span>
            <span class="font-medium text-gray-900" x-text="'₦' + itemPrice.toLocaleString()"></span>
        </div>

        <div class="flex justify-between text-sm text-gray-600 mb-3" x-show="deliveryFee > 0">
            <span>Delivery Fee</span>
            <span class="font-medium text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
        </div>

        <div class="flex justify-between items-center mb-4 pt-3 border-t border-gray-100">
            <span class="font-bold text-gray-900">Total to Pay</span>
            <span class="text-2xl font-black text-blue-600" x-text="'₦' + (itemPrice + deliveryFee).toLocaleString()"></span>
        </div>

        <button
            @click="processPayment()"
            :disabled="!isValid"
            class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-sm text-lg font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-all transform active:scale-95 flex items-center justify-center"
            :class="{ 'opacity-50 cursor-not-allowed': !isValid }"
        >
            <span x-show="!isProcessing">Pay Now</span>
            <svg x-show="isProcessing" class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        </button>

        <div class="text-center mt-3">
            <p class="text-xs text-gray-400 flex items-center justify-center">
                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                Payments secured by Paystack
            </p>
        </div>
    </div>
</div>

<script>
    function checkoutProcess() {
        return {
            itemPrice: 45000,
            deliveryFee: 0,
            isProcessing: false,
            customer: {
                name: '',
                phone: '',
                email: ''
            },
            delivery: {
                lga: '',
                address: ''
            },

            get isValid() {
                return this.customer.name.length > 2 &&
                       this.customer.phone.length > 8 &&
                       this.delivery.lga !== '' &&
                       this.delivery.address.length > 5;
            },

            updateDeliveryFee() {
                // Simulate dynamic fee calculation based on LGA
                if (this.delivery.lga === 'ikeja') {
                    this.deliveryFee = 3000;
                } else if (this.delivery.lga === 'lekki') {
                    this.deliveryFee = 5000;
                } else if (this.delivery.lga === 'epe') {
                    this.deliveryFee = 8000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                if (!this.isValid) return;

                this.isProcessing = true;

                // Simulate payment gateway opening and successful charge
                setTimeout(() => {
                    // Redirect to success page
                    window.location.href = "{{ route('shopsynch.customer.success', ['link' => 'xyz123']) }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
