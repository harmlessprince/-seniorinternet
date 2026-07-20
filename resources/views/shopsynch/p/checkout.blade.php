@extends('shopsynch.layout')

@section('title', 'Checkout - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-0 overflow-y-auto" x-data="checkoutProcess()">

    <!-- Top Section: What they are buying -->
    <div class="bg-gray-900 text-white p-6 rounded-b-3xl shadow-lg relative">
        <div class="flex justify-between items-start mb-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">Paying To</p>
                <div class="flex items-center">
                    <div class="w-8 h-8 rounded-full bg-white text-gray-900 flex items-center justify-center font-bold mr-2">
                        E
                    </div>
                    <p class="font-bold">Emeka's Kicks</p>
                </div>
            </div>
            <div class="bg-white p-1 rounded">
                <i class="fas fa-lock text-gray-900 text-sm"></i>
            </div>
        </div>

        <div class="bg-gray-800 rounded-xl p-4 flex items-center mt-4 border border-gray-700">
            <div class="w-16 h-16 bg-gray-700 rounded-lg flex items-center justify-center mr-4 flex-shrink-0">
                <i class="fas fa-shoe-prints text-gray-500 text-2xl"></i>
            </div>
            <div>
                <h2 class="font-bold text-lg leading-tight">AirForce 1 - Size 42</h2>
                <p class="text-gray-400 text-sm mt-1">Qty: 1</p>
            </div>
        </div>

        <div class="mt-4 text-right">
            <p class="text-sm text-gray-400">Item Price</p>
            <p class="text-3xl font-bold">₦45,000</p>
        </div>
    </div>

    <div class="p-6 space-y-8 pb-48">
        <!-- Middle Section: Who they are -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i> Your Details
            </h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="customer.phone" placeholder="080..." class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional for receipt)</span></label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Where it's going -->
        <div>
            <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-map-marker-alt text-blue-600 mr-2"></i> Delivery Address
            </h3>
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                        <select class="block w-full pl-3 pr-8 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm appearance-none">
                            <option>Lagos</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Area / LGA</label>
                        <select x-model="selectedZone" @change="updateDeliveryFee" class="block w-full pl-3 pr-8 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm appearance-none">
                            <option value="">Select Area</option>
                            <option value="mainland">Lagos Mainland</option>
                            <option value="island">Lagos Island</option>
                            <option value="outside">Outside Lagos</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                    <textarea x-model="customer.address" rows="2" placeholder="Street name, house number..." class="block w-full pl-3 pr-3 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg border bg-white shadow-sm"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary & Payment (Sticky Bottom) -->
    <div class="fixed md:absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-6 z-20 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.1)] rounded-t-3xl max-w-md mx-auto">
        <div class="flex justify-between items-center mb-2">
            <p class="text-sm text-gray-500">Subtotal</p>
            <p class="text-sm font-medium text-gray-900">₦45,000</p>
        </div>
        <div class="flex justify-between items-center mb-4">
            <p class="text-sm text-gray-500">Delivery Fee <span x-show="!deliveryFee" class="text-xs text-red-500">(Select Area)</span></p>
            <p class="text-sm font-medium text-gray-900" x-text="deliveryFee ? formatCurrency(deliveryFee) : '₦0'"></p>
        </div>

        <div class="flex justify-between items-end mb-6 pt-4 border-t border-gray-100">
            <p class="text-base font-bold text-gray-900">Total to Pay</p>
            <p class="text-2xl font-bold text-blue-600" x-text="formatCurrency(45000 + deliveryFee)"></p>
        </div>

        <button
            @click="processPayment"
            :disabled="!isValid"
            :class="{'opacity-50 cursor-not-allowed': !isValid}"
            class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg text-lg font-bold text-white bg-gray-900 hover:bg-black focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-transform transform active:scale-95">
            <span x-show="isPaying"><i class="fas fa-spinner fa-spin mr-2"></i> Processing...</span>
            <span x-show="!isPaying">Pay Now <i class="fas fa-arrow-right ml-2"></i></span>
        </button>

        <div class="mt-4 flex justify-center items-center space-x-2 text-xs text-gray-400">
            <i class="fas fa-lock"></i>
            <span>Secured by Paystack & ShopSynch</span>
        </div>
    </div>
</div>

<script>
    function checkoutProcess() {
        return {
            customer: { name: '', phone: '', email: '', address: '' },
            selectedZone: '',
            deliveryFee: 0,
            isPaying: false,

            get isValid() {
                return this.customer.name && this.customer.phone && this.customer.address && this.selectedZone;
            },

            updateDeliveryFee() {
                if (this.selectedZone === 'mainland') this.deliveryFee = 2500;
                else if (this.selectedZone === 'island') this.deliveryFee = 4000;
                else if (this.selectedZone === 'outside') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            formatCurrency(amount) {
                return '₦' + Number(amount).toLocaleString();
            },

            processPayment() {
                if (this.isValid) {
                    this.isPaying = true;
                    // Simulate payment gateway redirect/modal
                    setTimeout(() => {
                        this.isPaying = false;
                        window.location.href = '/shopsynch/p/success';
                    }, 1500);
                }
            }
        }
    }
</script>
@endsection