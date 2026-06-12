@extends('shopsynch.layout')

@section('content')
<!-- Header/Trust Section -->
<div class="bg-gray-900 text-white p-4 flex items-center justify-center space-x-2 z-10 sticky top-0">
    <svg class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
    <span class="text-xs font-medium tracking-wider uppercase">Secured Checkout</span>
</div>

<div x-data="checkoutForm()" class="flex-1 pb-32">

    <!-- Product Info Section -->
    <div class="bg-white p-5 border-b border-gray-100 shadow-sm">
        <div class="flex items-center space-x-3 mb-4">
            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-bold text-sm">
                JD
            </div>
            <div>
                <p class="text-xs text-gray-500">Buying from</p>
                <p class="text-sm font-bold text-gray-900">Jane's Kicks</p>
            </div>
        </div>

        <div class="flex space-x-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
            <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="flex-1 flex flex-col justify-center">
                <h2 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
                <div class="flex justify-between items-center mt-2">
                    <p class="font-bold text-blue-600 text-lg">₦25,000</p>
                    <div class="flex items-center bg-white border border-gray-200 rounded-lg">
                        <button type="button" @click="if(qty > 1) qty--" class="px-3 py-1 text-gray-500 hover:bg-gray-50 rounded-l-lg">-</button>
                        <span class="px-2 font-medium text-sm border-x border-gray-200" x-text="qty"></span>
                        <button type="button" @click="qty++" class="px-3 py-1 text-gray-500 hover:bg-gray-50 rounded-r-lg">+</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customer Information Form -->
    <div class="p-5 space-y-6">

        <div>
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">1</span>
                Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" x-model="customer.name" placeholder="Emeka Johnson" required class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp Number *</label>
                    <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" required class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional for receipt)</span></label>
                    <input type="email" x-model="customer.email" placeholder="emeka@example.com" class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center">
                <span class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mr-2 text-xs">2</span>
                Where to Deliver?
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                    <select x-model="customer.state" class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                        <option value="other">Other State</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA *</label>
                    <select x-model="customer.lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="" disabled selected>Select your area</option>
                        <option value="ikeja">Ikeja (Mainland)</option>
                        <option value="surulere">Surulere (Mainland)</option>
                        <option value="lekki">Lekki (Island)</option>
                        <option value="vi">Victoria Island</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address *</label>
                    <textarea x-model="customer.address" rows="3" placeholder="e.g. 14 Allen Avenue, near the big bank" required class="w-full border-gray-300 rounded-lg shadow-sm p-3.5 border focus:ring-blue-500 focus:border-blue-500 bg-white resize-none"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Payment Summary & Action -->
<div x-data="checkoutSummary()" class="fixed bottom-0 w-full max-w-md bg-white border-t border-gray-200 shadow-[0_-10px_20px_-10px_rgba(0,0,0,0.1)] z-50 rounded-t-2xl px-5 pt-4 pb-6 transition-transform transform">

    <div class="flex justify-between items-end mb-4">
        <div class="space-y-1">
            <p class="text-xs text-gray-500 flex justify-between w-32">
                <span>Items (<span x-text="qty"></span>):</span>
                <span class="font-medium">₦<span x-text="(basePrice * qty).toLocaleString()"></span></span>
            </p>
            <p class="text-xs text-gray-500 flex justify-between w-32">
                <span>Delivery:</span>
                <span class="font-medium text-blue-600" x-text="deliveryFee === 0 ? 'TBD' : '₦' + deliveryFee.toLocaleString()"></span>
            </p>
            <p class="text-lg font-bold text-gray-900 mt-1">Total: ₦<span x-text="getTotal().toLocaleString()"></span></p>
        </div>

        <div class="text-right">
            <img src="https://checkout.paystack.com/assets/images/paystack-logo.svg" alt="Paystack" class="h-4 inline-block opacity-50 grayscale">
        </div>
    </div>

    <button @click="processPayment" :disabled="!isFormValid()" class="w-full bg-gray-900 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-black disabled:bg-gray-300 disabled:text-gray-500 transition-colors text-lg flex justify-center items-center">
        <span x-show="!processing">Pay ₦<span x-text="getTotal().toLocaleString()"></span></span>
        <span x-show="processing" style="display: none;">
            <svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Processing...
        </span>
    </button>
</div>

<script>
    // Shared state between components
    document.addEventListener('alpine:init', () => {
        Alpine.store('checkout', {
            qty: 1,
            basePrice: 25000,
            deliveryFee: 0,
            customer: {
                name: '',
                phone: '',
                email: '',
                state: 'lagos',
                lga: '',
                address: ''
            }
        });
    });

    function checkoutForm() {
        return {
            get qty() { return Alpine.store('checkout').qty; },
            set qty(val) { Alpine.store('checkout').qty = val; },
            get customer() { return Alpine.store('checkout').customer; },

            calculateDelivery() {
                const lga = this.customer.lga;
                let fee = 0;
                if (['ikeja', 'surulere'].includes(lga)) {
                    fee = 2500; // Mainland
                } else if (['lekki', 'vi'].includes(lga)) {
                    fee = 4000; // Island
                }
                Alpine.store('checkout').deliveryFee = fee;
            }
        }
    }

    function checkoutSummary() {
        return {
            processing: false,

            get qty() { return Alpine.store('checkout').qty; },
            get basePrice() { return Alpine.store('checkout').basePrice; },
            get deliveryFee() { return Alpine.store('checkout').deliveryFee; },
            get customer() { return Alpine.store('checkout').customer; },

            getTotal() {
                return (this.basePrice * this.qty) + this.deliveryFee;
            },

            isFormValid() {
                return this.customer.name && this.customer.phone && this.customer.lga && this.customer.address;
            },

            processPayment() {
                if(!this.isFormValid()) return;

                this.processing = true;

                // Simulate payment gateway loading then redirect to success
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.checkout.success') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
