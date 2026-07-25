@extends('shopsynch.layouts.app')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-50" x-data="checkoutData()">
    <!-- Top Section: What they are buying -->
    <div class="bg-white p-6 shadow-sm border-b border-gray-100 relative">
        <div class="absolute top-4 right-4 flex items-center text-xs text-green-600 font-bold bg-green-50 px-2 py-1 rounded">
            <i class="fas fa-lock mr-1"></i> Secured
        </div>
        <div class="flex items-center space-x-4 mb-4 mt-2">
            <div class="w-14 h-14 bg-blue-100 rounded-full flex justify-center items-center text-blue-600 font-bold text-xl">
                CS
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider">Buying from</p>
                <h1 class="text-lg font-bold text-gray-800">Chukwuemeka Store</h1>
            </div>
        </div>

        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 flex items-center space-x-4">
             <div class="w-16 h-16 bg-white rounded-lg shadow-sm flex justify-center items-center text-2xl border border-gray-100">
                👟
            </div>
            <div class="flex-1">
                <h2 class="font-bold text-gray-800">AirForce 1 - Size 42</h2>
                <div class="flex justify-between items-center mt-1">
                    <span class="text-sm text-gray-500">Qty: 1</span>
                    <span class="font-bold text-blue-600">₦45,000</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6 pb-32">
        <!-- Middle Section: Who they are -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Your Information</h3>

            <div>
                <input type="text" x-model="customerName" placeholder="Full Name" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm">
            </div>

            <div>
                <input type="tel" x-model="phone" placeholder="Phone Number (e.g. 08012345678)" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm">
            </div>

            <div>
                <input type="email" x-model="email" placeholder="Email Address (Optional)" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm">
            </div>
        </div>

        <!-- Bottom Section: Where it's going -->
        <div class="space-y-4">
            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider">Delivery Details</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <select x-model="state" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm bg-white">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                    </select>
                </div>
                <div>
                    <select x-model="lga" @change="calculateDelivery" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm bg-white">
                        <option value="">Select Area</option>
                        <template x-if="state === 'Lagos'">
                            <optgroup label="Lagos Areas">
                                <option value="Ikeja">Ikeja (Mainland)</option>
                                <option value="Surulere">Surulere (Mainland)</option>
                                <option value="Lekki">Lekki (Island)</option>
                                <option value="VI">Victoria Island (Island)</option>
                                <option value="Epe">Epe (Outside)</option>
                            </optgroup>
                        </template>
                        <template x-if="state === 'Abuja'">
                            <optgroup label="Abuja Areas">
                                <option value="Wuse">Wuse</option>
                            </optgroup>
                        </template>
                    </select>
                </div>
            </div>

            <div>
                <textarea x-model="address" placeholder="Detailed Street Address" rows="3" class="w-full border-gray-300 border rounded-lg p-3.5 focus:ring-blue-500 focus:border-blue-500 text-base shadow-sm"></textarea>
            </div>
        </div>

        <!-- Summary & Payment -->
        <div class="bg-blue-50 p-5 rounded-xl border border-blue-100">
            <h3 class="text-sm font-bold text-gray-800 mb-3">Order Summary</h3>
            <div class="flex justify-between mb-2 text-sm">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium">₦45,000</span>
            </div>
            <div class="flex justify-between mb-3 text-sm">
                <span class="text-gray-600">Delivery Fee</span>
                <span class="font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
            </div>
            <div class="border-t border-blue-200 pt-3 flex justify-between font-bold text-xl text-blue-900">
                <span>Total to Pay</span>
                <span x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>
    </div>

    <!-- Sticky Footer -->
    <div class="fixed bottom-0 w-full max-w-md bg-white p-4 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] border-t border-gray-100 z-20">
        <button @click="payNow" :disabled="!isFormValid" :class="isFormValid ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-300/50' : 'bg-gray-300 text-gray-500 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200 flex justify-center items-center">
            <span x-show="!isProcessing">
                Pay <span x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span> Now
            </span>
            <span x-show="isProcessing"><i class="fas fa-spinner fa-spin mr-2"></i>Processing...</span>
        </button>
        <p class="text-center text-xs text-gray-400 mt-3 font-medium">
            <i class="fas fa-lock mr-1"></i> Secured by ShopSynch & Paystack
        </p>
    </div>
</div>

<script>
    function checkoutData() {
        return {
            customerName: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',
            deliveryFee: 0,
            isProcessing: false,

            get isFormValid() {
                return this.customerName.length > 2 && this.phone.length >= 10 && this.state && this.lga && this.address.length > 5;
            },

            calculateDelivery() {
                if (['Ikeja', 'Surulere'].includes(this.lga)) {
                    this.deliveryFee = 2500;
                } else if (['Lekki', 'VI'].includes(this.lga)) {
                    this.deliveryFee = 4000;
                } else if (['Epe'].includes(this.lga)) {
                    this.deliveryFee = 6000;
                } else {
                    this.deliveryFee = 3000;
                }
            },

            payNow() {
                if(!this.isFormValid) return;

                this.isProcessing = true;

                // Simulate payment gateway redirect
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.customer.success') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
