@extends('shopsynch.layouts.app')

@section('title', 'Checkout - ShopSynch')

@section('content')
<div x-data="checkoutForm()" class="flex flex-col h-full bg-gray-50">

    <!-- Top Navigation -->
    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 flex items-center shadow-sm z-10">
        <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3 font-bold text-sm">
            JB
        </div>
        <div>
            <p class="text-xs text-gray-500">Buying from</p>
            <p class="font-bold text-gray-800 text-sm">John's Boutique</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow overflow-y-auto p-6 space-y-6 no-scrollbar pb-64">

        <!-- Product Info -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex items-start">
            <div class="w-16 h-16 bg-gray-100 rounded-lg mr-4 flex justify-center items-center shrink-0">
                <i class="fas fa-image text-gray-400 text-xl"></i>
            </div>
            <div>
                <h2 class="font-bold text-gray-800">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                <p class="font-bold text-blue-600 mt-2">₦35,000</p>
            </div>
        </div>

        <!-- Customer Details Form -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user-circle mr-2 text-blue-600"></i> Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Full Name</label>
                    <input x-model="name" type="text" placeholder="e.g. Chioma Okeke" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number</label>
                    <input x-model="phone" type="tel" placeholder="e.g. 08012345678" class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                </div>
            </div>
        </div>

        <!-- Delivery Details Form -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-truck mr-2 text-blue-600"></i> Delivery Address
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select class="block w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                            <option>Lagos</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Area / LGA</label>
                    <div class="relative">
                        <select x-model="lga" @change="updateDeliveryFee" class="block w-full appearance-none bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition">
                            <option value="" disabled>Select Area</option>
                            <option value="mainland">Lagos Mainland</option>
                            <option value="island">Lagos Island</option>
                            <option value="outside">Outside Lagos</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Detailed Address</label>
                    <textarea x-model="address" rows="2" placeholder="Street name, house number, etc." class="block w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition"></textarea>
                </div>
            </div>
        </div>

    </div>

    <!-- Sticky Bottom Calculation & Checkout -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] z-20 rounded-t-3xl p-6">
        <div class="space-y-2 mb-4">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span>₦35,000</span>
            </div>
            <div class="flex justify-between text-sm text-gray-500">
                <span>Delivery Fee</span>
                <span x-text="deliveryFee === 0 ? 'Select Area' : '₦' + deliveryFee.toLocaleString()"></span>
            </div>
            <div class="flex justify-between font-bold text-lg text-gray-800 pt-2 border-t border-gray-100">
                <span>Total</span>
                <span class="text-blue-600" x-text="'₦' + totalAmount.toLocaleString()"></span>
            </div>
        </div>

        <button
            @click="payNow"
            :disabled="!isValid || isPaying"
            :class="(!isValid || isPaying) ? 'opacity-50 cursor-not-allowed bg-gray-400' : 'bg-blue-600 hover:bg-blue-700 active:bg-blue-800 shadow-md'"
            class="w-full text-white font-bold py-4 px-4 rounded-xl transition flex justify-center items-center">
            <span x-show="!isPaying">Pay Now</span>
            <span x-show="isPaying" style="display:none;"><i class="fas fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>

        <div class="flex justify-center items-center space-x-2 mt-4 text-xs text-gray-400">
            <i class="fas fa-lock"></i>
            <span>Secured by ShopSynch & Paystack</span>
        </div>
    </div>
</div>

<script>
    function checkoutForm() {
        return {
            name: '',
            phone: '',
            lga: '',
            address: '',
            basePrice: 35000,
            deliveryFee: 0,
            isPaying: false,

            get totalAmount() {
                return this.basePrice + this.deliveryFee;
            },

            get isValid() {
                return this.name.trim() !== '' && this.phone.trim() !== '' && this.lga !== '' && this.address.trim() !== '';
            },

            updateDeliveryFee() {
                if (this.lga === 'mainland') this.deliveryFee = 2500;
                else if (this.lga === 'island') this.deliveryFee = 4000;
                else if (this.lga === 'outside') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            payNow() {
                if (this.isValid) {
                    this.isPaying = true;
                    // Simulate payment gateway redirect/modal
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.success', ['id' => $id]) }}";
                    }, 1500);
                }
            }
        }
    }
</script>
@endsection