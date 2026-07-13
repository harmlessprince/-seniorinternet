@extends('shopsynch.layouts.app')

@section('content')
<div x-data="checkout()" class="flex-grow flex flex-col bg-gray-50 overflow-y-auto hide-scrollbar">

    <!-- Top Section (Merchant/Product Info) -->
    <div class="bg-black text-white p-6 pt-10 rounded-b-3xl shadow-md">
        <div class="flex items-center space-x-3 mb-6 opacity-80">
            <div class="w-8 h-8 bg-gray-800 rounded-full flex items-center justify-center">
                <i class="fa-solid fa-store text-xs"></i>
            </div>
            <p class="text-sm font-medium">Jane Doe Business</p>
        </div>

        <h1 class="text-2xl font-bold mb-2">AirForce 1 - Size 42</h1>
        <div class="flex justify-between items-end">
            <p class="text-3xl font-bold">₦40,000</p>
            <p class="text-sm text-gray-400">Qty: 1</p>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="p-6 flex-grow flex flex-col">

        <!-- Info Capture Step -->
        <div x-show="step === 1" class="flex-grow flex flex-col space-y-6">
            <div class="flex items-center space-x-2 text-sm font-semibold text-gray-500 uppercase tracking-wide">
                <i class="fa-regular fa-id-badge"></i>
                <span>Your Details</span>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <div>
                    <input type="text" x-model="name" placeholder="Full Name" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none">
                </div>
                <div>
                    <input type="tel" x-model="phone" placeholder="Phone Number" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none">
                </div>
                <div>
                    <input type="email" x-model="email" placeholder="Email Address (Optional)" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none">
                </div>
            </div>

            <div class="flex items-center space-x-2 text-sm font-semibold text-gray-500 uppercase tracking-wide pt-4">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Delivery Info</span>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                <div>
                    <select x-model="state" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none text-gray-700">
                        <option value="">Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                    </select>
                </div>
                <div x-show="state === 'lagos'">
                    <select x-model="lga" @change="updateDeliveryFee()" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none text-gray-700">
                        <option value="">Select Region</option>
                        <option value="mainland">Mainland (₦2,500)</option>
                        <option value="island">Island (₦4,000)</option>
                    </select>
                </div>
                <div>
                    <textarea x-model="address" placeholder="Detailed Street Address" rows="2" class="w-full border-b border-gray-200 focus:border-blue-500 p-2 bg-transparent outline-none resize-none"></textarea>
                </div>
            </div>

            <div class="mt-auto pt-6">
                <button @click="step = 2" :disabled="!isStep1Valid" :class="{'opacity-50 cursor-not-allowed': !isStep1Valid}" class="w-full bg-black text-white font-semibold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
                    Continue to Payment
                </button>
            </div>
        </div>

        <!-- Summary & Payment Step -->
        <div x-show="step === 2" x-cloak class="flex-grow flex flex-col">
            <div class="flex items-center space-x-3 mb-6">
                <button @click="step = 1" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <h2 class="text-xl font-bold">Order Summary</h2>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 mb-6 space-y-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium text-gray-900">₦40,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span class="font-medium text-gray-900" x-text="'₦' + deliveryFee.toLocaleString()"></span>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-between items-center">
                    <span class="font-bold text-gray-900">Total to Pay</span>
                    <span class="text-2xl font-bold text-green-600" x-text="'₦' + (40000 + deliveryFee).toLocaleString()"></span>
                </div>
            </div>

            <!-- Trust Markers -->
            <div class="flex items-center justify-center space-x-2 text-sm text-gray-500 mb-8">
                <i class="fa-solid fa-lock"></i>
                <span>Secured by <span class="font-semibold text-gray-700">ShopSynch</span></span>
            </div>

            <div class="mt-auto">
                <button @click="processPayment()" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg active:scale-95 transition-transform flex justify-center items-center">
                    <span x-show="!loading">Pay Now</span>
                    <i x-show="loading" class="fa-solid fa-spinner fa-spin"></i>
                </button>
            </div>
        </div>

        <!-- Success Step -->
        <div x-show="step === 3" x-cloak class="flex-grow flex flex-col items-center justify-center text-center py-10">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-6 mx-auto">
                <i class="fa-solid fa-check text-4xl"></i>
            </div>
            <h2 class="text-2xl font-bold mb-2">Payment Successful!</h2>
            <p class="text-gray-500 mb-8 px-4">Jane Doe Business has received your order and delivery details. You will receive updates shortly.</p>

            <a href="https://wa.me/" class="w-full bg-white text-gray-800 font-semibold py-4 rounded-xl shadow-sm border border-gray-200 active:scale-95 transition-transform flex justify-center items-center space-x-2">
                <i class="fa-brands fa-whatsapp text-[#25D366] text-lg"></i>
                <span>Return to Chat</span>
            </a>
        </div>

    </div>
</div>

<script>
    function checkout() {
        return {
            step: 1,
            name: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',
            deliveryFee: 0,
            loading: false,

            get isStep1Valid() {
                return this.name.length > 2 &&
                       this.phone.length >= 10 &&
                       this.state !== '' &&
                       (this.state !== 'lagos' || this.lga !== '') &&
                       this.address.length > 5;
            },

            updateDeliveryFee() {
                if (this.lga === 'mainland') this.deliveryFee = 2500;
                else if (this.lga === 'island') this.deliveryFee = 4000;
                else this.deliveryFee = 0;
            },

            processPayment() {
                this.loading = true;
                // Simulate payment gateway delay
                setTimeout(() => {
                    this.loading = false;
                    this.step = 3;
                }, 1500);
            }
        }
    }
</script>
@endsection
