@extends('shopsynch.layouts.app')

@section('title', 'Secure Checkout')

@section('content')
    <!-- Customer Checkout Wrapper - Uses grey background for contrast -->
    <div class="flex-grow flex flex-col bg-gray-100 overflow-hidden" x-data="checkout()">

        <!-- Header / Trust Banner -->
        <header class="bg-white p-4 border-b border-gray-200 text-center shadow-sm z-10 flex flex-col items-center">
            <div class="w-12 h-12 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-xl mb-2">
                S
            </div>
            <h1 class="text-sm font-bold text-gray-900">SneakerHub Lagos</h1>
            <div class="flex items-center justify-center gap-1 mt-1 text-[10px] text-green-600 font-bold bg-green-50 px-2 py-0.5 rounded-full">
                <i class="fas fa-lock"></i> Secured by ShopSynch
            </div>
        </header>

        <!-- Main Scrollable Content -->
        <!-- pb-48 ensures content isn't hidden behind the sticky footer -->
        <main class="flex-grow overflow-y-auto p-4 pb-48 space-y-4">

            <!-- Order Summary Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Order Summary</h2>
                <div class="flex items-start gap-4">
                    <div class="w-20 h-20 bg-gray-100 rounded-lg border border-gray-200 flex-shrink-0 flex items-center justify-center text-gray-400">
                        <i class="fas fa-shoe-prints text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-900 leading-tight mb-1">Nike Air Force 1 - Size 42</h3>
                        <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                        <p class="font-bold text-gray-900">₦45,000</p>
                    </div>
                </div>
            </div>

            <!-- Customer Details Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Your Details</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                        <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" x-model="customer.phone" placeholder="0800 000 0000" class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="text-xs font-normal text-gray-400">(Optional for receipt)</span></label>
                        <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition">
                    </div>
                </div>
            </div>

            <!-- Delivery Details Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
                <h2 class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-4">Delivery Address</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                        <div class="relative">
                            <select x-model="delivery.state" class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition">
                                <option value="lagos">Lagos State</option>
                                <option value="abuja">Abuja FCT</option>
                                <option value="rivers">Rivers State</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="fas fa-chevron-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">LGA / Area</label>
                        <div class="relative">
                            <select x-model="delivery.lga" @change="calculateDelivery" class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg appearance-none focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition">
                                <option value="" disabled selected>Select your area</option>
                                <option value="island">Lekki / Island (₦2,500)</option>
                                <option value="mainland">Ikeja / Mainland (₦3,500)</option>
                                <option value="outskirts">Epe / Badagry (₦5,000)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="fas fa-chevron-down text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Street Address</label>
                        <textarea x-model="delivery.address" rows="2" placeholder="123 Example Street, off Admiralty Way..." class="w-full p-3 bg-gray-50 border border-gray-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-black transition"></textarea>
                    </div>
                </div>
            </div>

            <!-- Trust Badges Bottom -->
            <div class="flex justify-center gap-4 py-4 opacity-50 grayscale">
                <i class="fab fa-cc-mastercard text-3xl"></i>
                <i class="fab fa-cc-visa text-3xl"></i>
            </div>

        </main>

        <!-- Sticky Payment Footer -->
        <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-10px_40px_rgba(0,0,0,0.1)] z-20 rounded-t-2xl p-4">

            <div class="flex justify-between items-end mb-4">
                <div class="space-y-1">
                    <p class="text-sm text-gray-500">Subtotal: ₦45,000</p>
                    <p class="text-sm text-gray-500">Delivery: <span x-text="deliveryFee > 0 ? '₦' + deliveryFeeFormatted : '--'"></span></p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total to Pay</p>
                    <p class="text-2xl font-black text-gray-900 leading-none">₦<span x-text="totalFormatted"></span></p>
                </div>
            </div>

            <button @click="processPayment"
                    :disabled="!isFormValid"
                    class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:bg-gray-800 transition disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center gap-2 text-lg">
                <span x-show="!isProcessing"><i class="fas fa-lock mr-1"></i> Pay Securely</span>
                <span x-show="isProcessing"><i class="fas fa-circle-notch fa-spin"></i> Processing...</span>
            </button>
        </div>

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('checkout', () => ({
                itemPrice: 45000,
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

                get deliveryFeeFormatted() {
                    return this.deliveryFee.toLocaleString();
                },

                get totalFormatted() {
                    return (this.itemPrice + this.deliveryFee).toLocaleString();
                },

                get isFormValid() {
                    return this.customer.name.length > 2 &&
                           this.customer.phone.length > 8 &&
                           this.delivery.lga !== '' &&
                           this.delivery.address.length > 5;
                },

                calculateDelivery() {
                    if (this.delivery.lga === 'island') this.deliveryFee = 2500;
                    else if (this.delivery.lga === 'mainland') this.deliveryFee = 3500;
                    else if (this.delivery.lga === 'outskirts') this.deliveryFee = 5000;
                    else this.deliveryFee = 0;
                },

                processPayment() {
                    if (!this.isFormValid) return;

                    this.isProcessing = true;
                    // Simulate payment gateway redirect/modal
                    setTimeout(() => {
                        this.isProcessing = false;
                        window.location.href = '/shopsynch/p/success';
                    }, 1500);
                }
            }))
        })
    </script>
@endsection