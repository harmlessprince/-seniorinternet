@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('header')
    <!-- Minimal header for customer trust -->
    <div class="flex items-center">
        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-2">S</div>
        <span class="font-bold text-gray-800">SneakerHub NG</span>
    </div>
    <div class="text-green-600 text-sm flex items-center">
        <i class="fa-solid fa-lock mr-1"></i> Secure
    </div>
@endsection

@section('content')
<div class="p-4" x-data="checkoutData()">
    <!-- Product Review -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-4 flex items-center">
        <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mr-4 shrink-0">
            <i class="fa-solid fa-shoe-prints text-gray-400 text-2xl"></i>
        </div>
        <div class="flex-grow">
            <h2 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
            <p class="text-sm text-gray-500">Qty: 1</p>
        </div>
        <div class="font-bold text-gray-900 text-lg">₦45,000</div>
    </div>

    <form @submit.prevent="processPayment">
        <!-- Customer Info -->
        <h3 class="font-bold text-gray-800 mb-3 ml-1">Your Details</h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-4 space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1" for="fullName">Full Name</label>
                <input x-model="fullName" type="text" id="fullName" placeholder="e.g. Chidi Okonkwo" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 bg-gray-50" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1" for="phone">Phone Number <span class="text-red-500">*</span></label>
                <input x-model="phone" type="tel" id="phone" placeholder="0801 234 5678" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 bg-gray-50" required>
                <p class="text-xs text-gray-500 mt-1">Needed for delivery updates.</p>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1" for="email">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input x-model="email" type="email" id="email" placeholder="chidi@example.com" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 bg-gray-50">
            </div>
        </div>

        <!-- Delivery Info -->
        <h3 class="font-bold text-gray-800 mb-3 ml-1">Delivery Address</h3>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 p-4 space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1" for="state">State</label>
                <div class="relative">
                    <select x-model="state" id="state" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500" required>
                        <option value="">Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <div x-show="state === 'lagos'">
                <label class="block text-gray-700 text-sm font-bold mb-1" for="lga">LGA / Area</label>
                <div class="relative">
                    <select x-model="lga" @change="calculateDelivery" id="lga" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500" :required="state === 'lagos'">
                        <option value="">Select Area</option>
                        <option value="mainland">Yaba / Surulere (Mainland)</option>
                        <option value="island">Lekki / VI (Island)</option>
                        <option value="outskirts">Ikorodu / Epe</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-1" for="address">Street Address</label>
                <textarea x-model="address" id="address" rows="2" placeholder="14 Montgomery Road..." class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 bg-gray-50" required></textarea>
            </div>
        </div>

        <!-- Summary & Payment Sticky Footer Area -->
        <div class="mb-4">
            <h3 class="font-bold text-gray-800 mb-3 ml-1">Summary</h3>
            <div class="bg-gray-50 rounded-xl p-4 space-y-2 border border-gray-200">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
                </div>
                <hr class="my-2 border-gray-200">
                <div class="flex justify-between font-bold text-xl text-gray-900">
                    <span>Total</span>
                    <span x-text="'₦' + total.toLocaleString()"></span>
                </div>
            </div>
        </div>

        <!-- Pay Button -->
        <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 text-lg flex justify-center items-center mt-6" :disabled="!isReadyToPay || isPaying" :class="{ 'opacity-50 cursor-not-allowed': !isReadyToPay || isPaying }">
            <span x-show="!isPaying">Pay ₦<span x-text="total.toLocaleString()"></span> Now</span>
            <span x-show="isPaying"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>

        <!-- Trust Markers -->
        <div class="flex justify-center items-center mt-4 space-x-4 text-gray-400">
            <div class="flex items-center text-xs"><i class="fa-solid fa-shield-halved mr-1"></i> Buyer Protection</div>
            <div class="flex items-center text-xs"><i class="fa-solid fa-lock mr-1"></i> Secured by Paystack</div>
        </div>
    </form>
</div>

<script>
function checkoutData() {
    return {
        itemPrice: 45000,
        fullName: '',
        phone: '',
        email: '',
        state: '',
        lga: '',
        address: '',
        deliveryFee: 0,
        isPaying: false,

        get total() {
            return this.itemPrice + this.deliveryFee;
        },

        get isReadyToPay() {
            return this.fullName !== '' && this.phone !== '' && this.address !== '' &&
                   (this.state !== 'lagos' || (this.state === 'lagos' && this.lga !== ''));
        },

        calculateDelivery() {
            if (this.state === 'lagos') {
                if (this.lga === 'mainland') this.deliveryFee = 2500;
                else if (this.lga === 'island') this.deliveryFee = 4000;
                else if (this.lga === 'outskirts') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            } else {
                this.deliveryFee = 6000; // Flat rate for outside Lagos
            }
        },

        processPayment() {
            if (!this.isReadyToPay) return;
            this.isPaying = true;

            // Mock payment gateway delay
            setTimeout(() => {
                window.location.href = '{{ route("shopsynch.checkout_success", $id) }}';
            }, 1500);
        }
    }
}
</script>
@endsection
