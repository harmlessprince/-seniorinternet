@extends('shopsynch.layouts.app')

@section('content')
<div class="flex-grow flex flex-col bg-gray-100 relative" x-data="checkoutData()">

    <!-- Main Scrollable Content -->
    <div class="flex-grow overflow-y-auto pb-48" x-show="!isSuccess">

        <!-- Header (Merchant Info) -->
        <div class="bg-gray-900 text-white p-6 rounded-b-[2rem] shadow-md relative">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-900 font-bold text-lg shadow-sm">
                    X
                </div>
                <div>
                    <h1 class="text-lg font-bold">XYZ Enterprise</h1>
                    <p class="text-xs text-gray-300">Secured via ShopSynch <i class="fa-solid fa-lock text-[10px]"></i></p>
                </div>
            </div>
        </div>

        <div class="p-4 space-y-4 -mt-4 relative z-10">
            <!-- Product Summary -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex space-x-4">
                    <div class="bg-gray-100 w-20 h-20 rounded-xl flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-image text-2xl"></i>
                    </div>
                    <div class="flex-grow">
                        <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                        <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                        <p class="font-bold text-green-600 mt-2 text-lg">₦45,000</p>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="font-bold text-gray-800 border-b border-gray-50 pb-2">Your Details</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" x-model="customerName" placeholder="e.g. John Doe" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number *</label>
                    <input type="tel" x-model="customerPhone" placeholder="080..." class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50">
                    <p class="text-[10px] text-gray-500 mt-1">We'll send your receipt here.</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email (Optional)</label>
                    <input type="email" x-model="customerEmail" placeholder="john@example.com" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50">
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <h3 class="font-bold text-gray-800 border-b border-gray-50 pb-2">Where should we deliver?</h3>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="selectedState" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50">
                        <option value="lagos">Lagos</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">City / LGA *</label>
                    <select x-model="selectedZone" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50">
                        <option value="" disabled>Select your area</option>
                        <option value="mainland">Lagos Mainland</option>
                        <option value="island">Lagos Island / Lekki</option>
                        <option value="outside">Outside Lagos</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address *</label>
                    <textarea x-model="customerAddress" rows="2" placeholder="House number, Street name" class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-base p-3 border bg-gray-50"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Payment Summary -->
    <div class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 p-5 rounded-t-3xl shadow-[0_-10px_20px_-5px_rgba(0,0,0,0.1)] z-20" x-show="!isSuccess">
        <div class="flex justify-between items-center text-sm text-gray-600 mb-2">
            <span>Subtotal</span>
            <span class="font-medium">₦45,000</span>
        </div>
        <div class="flex justify-between items-center text-sm text-gray-600 mb-3">
            <span>Delivery Fee</span>
            <span class="font-medium" x-text="deliveryFee === 0 ? 'Calculated next step' : '₦' + deliveryFee.toLocaleString()"></span>
        </div>
        <div class="flex justify-between items-center text-lg font-bold text-gray-900 mb-4 border-t border-gray-100 pt-2">
            <span>Total</span>
            <span x-text="'₦' + totalAmount.toLocaleString()"></span>
        </div>

        <button
            @click="processPayment()"
            :disabled="!isReadyToPay"
            class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition-all duration-200 focus:outline-none flex justify-center items-center"
            :class="{ 'bg-green-600 hover:bg-green-700 active:scale-95': isReadyToPay, 'bg-gray-300 cursor-not-allowed': !isReadyToPay }"
        >
            <span x-show="!isProcessing"><i class="fa-solid fa-lock mr-2 text-sm opacity-75"></i> Pay Now</span>
            <span x-show="isProcessing" style="display: none;">
                <i class="fa-solid fa-circle-notch fa-spin mr-2"></i> Securely connecting...
            </span>
        </button>
        <p class="text-center text-[10px] text-gray-400 mt-3 font-medium">
            Payments securely processed by Paystack
        </p>
    </div>

    <!-- Success Screen Overlay -->
    <div x-show="isSuccess" class="absolute inset-0 bg-white z-50 flex flex-col justify-center items-center p-6 text-center" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-6">
            <i class="fa-solid fa-check text-5xl"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 mb-8 max-w-xs">
            XYZ Enterprise has received your order and delivery details. We've sent a receipt to your WhatsApp.
        </p>

        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 w-full mb-8">
            <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Amount Paid</p>
            <p class="text-xl font-bold text-gray-900" x-text="'₦' + totalAmount.toLocaleString()"></p>
        </div>

        <a href="https://wa.me/" class="w-full py-4 rounded-xl font-bold text-gray-900 bg-gray-100 hover:bg-gray-200 transition-all duration-200 flex justify-center items-center mb-4">
            <i class="fa-brands fa-whatsapp text-xl mr-2 text-green-600"></i> Return to Chat
        </a>
    </div>

</div>

<script>
    function checkoutData() {
        return {
            basePrice: 45000,

            customerName: '',
            customerPhone: '',
            customerEmail: '',
            selectedState: 'lagos',
            selectedZone: '',
            customerAddress: '',

            deliveryFee: 0,

            isProcessing: false,
            isSuccess: false,

            init() {
                this.$watch('selectedZone', (value) => {
                    if (value === 'mainland') this.deliveryFee = 2500;
                    else if (value === 'island') this.deliveryFee = 4000;
                    else if (value === 'outside') this.deliveryFee = 6000;
                    else this.deliveryFee = 0;
                });
            },

            get totalAmount() {
                return this.basePrice + this.deliveryFee;
            },

            get isReadyToPay() {
                return this.customerName.trim() !== '' &&
                       this.customerPhone.trim() !== '' &&
                       this.selectedZone !== '' &&
                       this.customerAddress.trim() !== '';
            },

            processPayment() {
                if (!this.isReadyToPay) return;

                this.isProcessing = true;

                // Mock Paystack/Flutterwave modal delay and success
                setTimeout(() => {
                    this.isProcessing = false;
                    this.isSuccess = true;
                }, 2000);
            }
        }
    }
</script>
@endsection