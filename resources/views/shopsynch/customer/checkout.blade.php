@extends('shopsynch.layout')

@section('content')
<div class="flex-grow flex flex-col relative bg-gray-50 h-full" x-data="checkoutData()">

    <!-- Top Bar (Trust Banner) -->
    <div class="bg-white p-4 border-b border-gray-100 flex items-center justify-center sticky top-0 z-10 shadow-sm">
        <i class="fas fa-lock text-green-600 mr-2"></i>
        <span class="text-sm font-bold text-gray-700">Secured Checkout</span>
    </div>

    <div class="p-5 flex-grow overflow-y-auto pb-32" x-show="!paymentSuccess">

        <!-- Product Review -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
            <div class="flex items-center space-x-3 mb-4 pb-4 border-b border-gray-50">
                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">C</div>
                <span class="font-medium text-gray-600 text-sm">Chinonso Stores</span>
            </div>

            <div class="flex space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex-shrink-0 flex items-center justify-center text-gray-400">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="text-lg font-bold text-gray-900 leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="font-bold text-blue-600 text-lg">₦45,000</p>
                </div>
            </div>
        </div>

        <!-- Information Capture Form -->
        <form id="checkoutForm" @submit.prevent="processPayment" class="space-y-6">

            <!-- Personal Info -->
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-3 flex items-center">
                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">1</div>
                    Your Details
                </h3>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Full Name</label>
                        <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full px-4 py-3 text-base border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Phone Number</label>
                        <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full px-4 py-3 text-base border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Email Address (Optional)</label>
                        <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full px-4 py-3 text-base border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                    </div>
                </div>
            </div>

            <!-- Delivery Info -->
            <div>
                <h3 class="text-base font-bold text-gray-800 mb-3 flex items-center">
                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs mr-2">2</div>
                    Delivery Address
                </h3>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">State</label>
                            <div class="relative">
                                <select x-model="delivery.state" class="w-full pl-3 pr-8 py-3 text-sm border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 appearance-none" required>
                                    <option value="" disabled>Select State</option>
                                    <option value="Lagos">Lagos</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1">LGA/Zone</label>
                            <div class="relative">
                                <select x-model="delivery.lga" @change="calculateDelivery" class="w-full pl-3 pr-8 py-3 text-sm border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 appearance-none" required :disabled="!delivery.state">
                                    <option value="" disabled>Select Zone</option>
                                    <option value="mainland">Lagos Mainland</option>
                                    <option value="island">Lagos Island</option>
                                    <option value="outside">Outside Lagos</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Detailed Street Address</label>
                        <textarea x-model="delivery.address" rows="2" placeholder="e.g. 14 Herbert Macaulay Way, Yaba" class="w-full px-4 py-3 text-base border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50" required></textarea>
                    </div>
                </div>
            </div>

        </form>
    </div>

    <!-- Payment Summary Sticky Footer -->
    <div x-show="!paymentSuccess" class="absolute bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-5 rounded-t-3xl shadow-[0_-10px_20px_-5px_rgba(0,0,0,0.1)] z-20">

        <div class="space-y-2 mb-4 text-sm">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal</span>
                <span class="font-bold text-gray-900">₦45,000</span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Delivery Fee</span>
                <span class="font-bold text-gray-900" x-text="deliveryFee === 0 ? 'Select Location' : '₦' + deliveryFee.toLocaleString()"></span>
            </div>
            <div class="flex justify-between border-t border-gray-100 pt-2 mt-2">
                <span class="font-bold text-gray-900 text-base">Total to Pay</span>
                <span class="font-bold text-blue-600 text-xl" x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <button @click="document.getElementById('checkoutForm').requestSubmit()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg" :disabled="isProcessing">
            <template x-if="!isProcessing">
                <span>Pay Now</span>
            </template>
            <template x-if="isProcessing">
                <span><i class="fas fa-circle-notch fa-spin mr-2"></i> Processing...</span>
            </template>
        </button>

        <div class="text-center mt-3 flex items-center justify-center text-xs text-gray-400">
            <i class="fas fa-lock mr-1"></i> Secured by Paystack
        </div>
    </div>

    <!-- Success Screen (Full Overlay) -->
    <div x-show="paymentSuccess" class="absolute inset-0 z-50 bg-white flex flex-col items-center justify-center p-6" style="display: none;">

        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center text-5xl mb-6 shadow-sm border-4 border-green-50 animate-bounce">
            <i class="fas fa-check"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2 text-center">Payment Successful!</h2>

        <p class="text-gray-500 text-center mb-8 px-4 leading-relaxed">
            Chinonso Stores has received your order and delivery details.
            <br><br>
            <span x-show="!customer.email" class="text-sm bg-gray-50 p-3 rounded-lg block border border-gray-200">
                We'll send your receipt and tracking updates to your WhatsApp via our automated bot.
            </span>
            <span x-show="customer.email" class="text-sm bg-gray-50 p-3 rounded-lg block border border-gray-200">
                We've sent your receipt and tracking updates to <span class="font-bold" x-text="customer.email"></span>.
            </span>
        </p>

        <a href="https://wa.me/" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 rounded-xl shadow-md transition-colors flex items-center justify-center text-lg">
            <i class="fab fa-whatsapp text-2xl mr-2"></i>
            Return to Chat
        </a>
    </div>

</div>

<script>
function checkoutData() {
    return {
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
        deliveryFee: 0,
        isProcessing: false,
        paymentSuccess: false,

        calculateDelivery() {
            if (this.delivery.lga === 'mainland') this.deliveryFee = 2500;
            else if (this.delivery.lga === 'island') this.deliveryFee = 4000;
            else if (this.delivery.lga === 'outside') this.deliveryFee = 6000;
            else this.deliveryFee = 0;
        },

        processPayment() {
            // Basic validation check (handled mostly by HTML5 required attribute)
            if(!this.customer.name || !this.customer.phone || !this.delivery.state || !this.delivery.lga || !this.delivery.address) {
                return;
            }

            this.isProcessing = true;

            // Mock payment gateway delay
            setTimeout(() => {
                this.isProcessing = false;
                this.paymentSuccess = true;
            }, 1500);
        }
    }
}
</script>
@endsection
