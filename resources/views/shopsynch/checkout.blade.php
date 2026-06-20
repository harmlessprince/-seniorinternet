@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkout('{{ $linkId ?? 'demo' }}')" class="flex flex-col h-full bg-gray-50 pb-20 overflow-y-auto no-scrollbar">

    <!-- Top Section (What they are buying) -->
    <div class="bg-white border-b border-gray-200">
        <!-- Merchant Info -->
        <div class="px-6 py-4 flex items-center space-x-3 border-b border-gray-100 bg-gray-50/50">
            <div class="h-10 w-10 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center border border-indigo-200">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Buying from</p>
                <p class="text-sm font-bold text-gray-900">John Doe Merchants</p>
            </div>
        </div>

        <!-- Product Info -->
        <div class="px-6 py-6 flex items-start space-x-4">
            <div class="h-20 w-20 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0 relative overflow-hidden">
                <!-- Mock Image Placeholder -->
                <i class="fas fa-box text-3xl text-gray-400"></i>
            </div>
            <div class="flex-grow pt-1">
                <h2 class="text-lg font-bold text-gray-900 leading-tight mb-1" x-text="product.name"></h2>
                <p class="text-sm text-gray-500 mb-2" x-text="`Qty: ${product.quantity}`"></p>
                <p class="text-xl font-bold text-indigo-600" x-text="'₦' + product.price.toLocaleString()"></p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="p-6 space-y-8">

        <!-- Middle Section (Who they are) -->
        <section>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center">
                <span class="bg-gray-900 text-white h-5 w-5 rounded-full inline-flex items-center justify-center text-xs mr-2">1</span>
                Contact Details
            </h3>
            <div class="space-y-4 bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" x-model="customer.phone" placeholder="08012345678" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                    <p class="text-xs text-gray-500 mt-1">Needed by the delivery rider</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3">
                </div>
            </div>
        </section>

        <!-- Bottom Section (Where it's going) -->
        <section>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center">
                <span class="bg-gray-900 text-white h-5 w-5 rounded-full inline-flex items-center justify-center text-xs mr-2">2</span>
                Delivery Address
            </h3>
            <div class="space-y-4 bg-white p-5 rounded-xl border border-gray-200 shadow-sm">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                    <div class="relative">
                        <select x-model="logistics.state" @change="updateLgas" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md border shadow-sm appearance-none bg-white">
                            <option value="">Select State</option>
                            <template x-for="state in states" :key="state">
                                <option :value="state" x-text="state"></option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA (Area) *</label>
                    <div class="relative">
                        <select x-model="logistics.lga" @change="calculateDelivery" :disabled="!logistics.state" class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md border shadow-sm appearance-none bg-white disabled:bg-gray-100 disabled:text-gray-400">
                            <option value="">Select Area</option>
                            <template x-for="lga in availableLgas" :key="lga">
                                <option :value="lga" x-text="lga"></option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address *</label>
                    <textarea x-model="logistics.address" rows="2" placeholder="Street name, house number, etc." class="block w-full shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm border-gray-300 border rounded-md py-3 px-3"></textarea>
                </div>
            </div>
        </section>

        <!-- Summary & Payment -->
        <section class="bg-gray-900 text-white rounded-xl shadow-lg p-6 relative overflow-hidden">
            <!-- Decorative background element -->
            <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500 rounded-full opacity-20 filter blur-xl"></div>

            <h3 class="text-sm font-medium text-gray-300 mb-4 border-b border-gray-700 pb-2">Order Summary</h3>

            <div class="space-y-3 mb-6 relative z-10">
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Subtotal</span>
                    <span class="font-medium" x-text="'₦' + (product.price * product.quantity).toLocaleString()"></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-300">Delivery Fee <span x-show="logistics.lga" class="text-xs text-indigo-300 ml-1" x-text="`(${logistics.lga})`"></span></span>
                    <span class="font-medium">
                        <span x-show="deliveryFee !== null" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                        <span x-show="deliveryFee === null" class="text-gray-500 text-sm italic">Select Area</span>
                    </span>
                </div>
                <div class="flex justify-between items-center pt-3 border-t border-gray-700 mt-3">
                    <span class="font-bold text-lg">Total to Pay</span>
                    <span class="font-bold text-2xl text-green-400" x-text="'₦' + totalAmount.toLocaleString()"></span>
                </div>
            </div>

            <button @click="payNow" :disabled="!isFormValid" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-gray-900 bg-green-400 hover:bg-green-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50 disabled:bg-gray-400 disabled:text-gray-200 transition-colors relative z-10">
                <i class="fas fa-lock mr-2"></i> Pay Now
            </button>

            <!-- Trust Markers -->
            <div class="mt-4 flex items-center justify-center space-x-2 text-xs text-gray-400 relative z-10">
                <i class="fas fa-shield-alt"></i>
                <span>Secured by Paystack & ShopSynch</span>
            </div>
        </section>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkout', (linkId) => ({
            linkId: linkId,

            // Mock Product Data
            product: {
                name: 'AirForce 1 - Size 42',
                price: 25000,
                quantity: 1
            },

            customer: {
                name: '',
                phone: '',
                email: ''
            },

            logistics: {
                state: '',
                lga: '',
                address: ''
            },

            deliveryFee: null,

            // Mock Location Data
            states: ['Lagos', 'Abuja', 'Rivers'],
            lgasMap: {
                'Lagos': ['Ikeja', 'Surulere', 'Lekki', 'Eti-Osa', 'Yaba'],
                'Abuja': ['Gwarinpa', 'Wuse', 'Maitama'],
                'Rivers': ['Port Harcourt', 'Obio-Akpor']
            },
            availableLgas: [],

            // Mock fee logic
            feeMap: {
                'Ikeja': 1500, 'Surulere': 1500, 'Yaba': 1500,
                'Lekki': 3000, 'Eti-Osa': 3000,
                'Gwarinpa': 2500, 'Wuse': 2000, 'Maitama': 2000,
                'Port Harcourt': 2500, 'Obio-Akpor': 3000
            },

            get totalAmount() {
                const subtotal = this.product.price * this.product.quantity;
                const fee = this.deliveryFee || 0;
                return subtotal + fee;
            },

            get isFormValid() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.logistics.state !== '' &&
                       this.logistics.lga !== '' &&
                       this.logistics.address.trim() !== '';
            },

            updateLgas() {
                this.logistics.lga = '';
                this.deliveryFee = null;
                this.availableLgas = this.logistics.state ? this.lgasMap[this.logistics.state] : [];
            },

            calculateDelivery() {
                if (this.logistics.lga && this.feeMap[this.logistics.lga]) {
                    this.deliveryFee = this.feeMap[this.logistics.lga];
                } else {
                    this.deliveryFee = null;
                }
            },

            payNow() {
                if (this.isFormValid) {
                    // Simulate Payment Processing then redirect to success
                    window.location.href = `/shopsynch/p/${this.linkId}/success`;
                }
            }
        }));
    });
</script>
@endsection