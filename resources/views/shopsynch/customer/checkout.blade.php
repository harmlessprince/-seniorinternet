@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen relative pb-24" x-data="checkoutForm()">

    <!-- Top Section: What they are buying -->
    <div class="bg-white px-6 py-8 border-b border-gray-100 text-center">
        <!-- Merchant Info -->
        <div class="flex items-center justify-center gap-2 mb-6">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-sm">
                A
            </div>
            <span class="text-sm font-semibold text-gray-600 uppercase tracking-wider">Adewale's Store</span>
        </div>

        <!-- Product Image (Mock) -->
        <div class="w-32 h-32 bg-gray-100 rounded-2xl mx-auto mb-6 flex items-center justify-center overflow-hidden border border-gray-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-900 mb-2">AirForce 1 - Size 42</h1>
        <div class="flex items-center justify-center gap-3">
            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-sm font-semibold">Qty: 1</span>
            <span class="text-2xl font-bold text-blue-600">₦45,000</span>
        </div>
    </div>

    <!-- Main Form Section -->
    <form @submit.prevent="processPayment" class="p-6 space-y-8">

        <!-- Middle Section: Who they are -->
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <span class="bg-black text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                Your Details
            </h2>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="customer.name" placeholder="John Doe" required
                       class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp / Phone Number</label>
                <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" required
                       class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="customer.email" placeholder="john@example.com"
                       class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg">
            </div>
        </div>

        <div class="border-t border-gray-200"></div>

        <!-- Bottom Section: Where it's going (Logistics) -->
        <div class="space-y-4">
            <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                <span class="bg-black text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                Delivery Info
            </h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" @change="updateLgaOptions" required
                            class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg">
                        <option value="" disabled>Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Area</label>
                    <select x-model="customer.lga" @change="calculateDelivery" required :disabled="!customer.state"
                            class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg disabled:bg-gray-100 disabled:text-gray-400">
                        <option value="" disabled>Select Area</option>
                        <template x-for="lga in lgas" :key="lga.id">
                            <option :value="lga.id" x-text="lga.name"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea x-model="customer.address" rows="3" placeholder="House number, street name, close landmarks..." required
                          class="w-full border-gray-300 rounded-lg shadow-sm p-4 border focus:border-blue-500 focus:ring-blue-500 bg-white text-lg"></textarea>
            </div>
        </div>

        <!-- Cost Breakdown & Payment Summary -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mt-8">
            <div class="space-y-3 text-sm mb-4">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-semibold text-gray-900">₦45,000</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery Fee</span>
                    <span class="font-semibold text-gray-900" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
                </div>
            </div>
            <div class="border-t border-dashed border-gray-200 pt-4 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total to Pay</span>
                <span class="text-2xl font-bold text-blue-600" x-text="'₦' + (45000 + deliveryFee).toLocaleString()"></span>
            </div>
        </div>

        <!-- Action Button -->
        <button type="submit"
                :disabled="!isFormValid || isProcessing"
                class="w-full bg-black text-white font-bold py-5 rounded-2xl shadow-xl mt-8 disabled:opacity-50 transition-all active:scale-95 text-xl flex items-center justify-center gap-2">
            <svg x-show="!isProcessing" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
            </svg>
            <svg x-show="isProcessing" class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span x-text="isProcessing ? 'Processing...' : 'Pay ' + '₦' + (45000 + deliveryFee).toLocaleString()"></span>
        </button>

        <!-- Trust Markers -->
        <div class="flex items-center justify-center gap-2 mt-4 text-xs text-gray-500 font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            Secured by Paystack & ShopSynch
        </div>

    </form>
</div>

<script>
    function checkoutForm() {
        return {
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },
            lgas: [],
            deliveryFee: 0,
            isProcessing: false,

            get isFormValid() {
                return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
            },

            updateLgaOptions() {
                this.customer.lga = '';
                this.deliveryFee = 0;

                if (this.customer.state === 'lagos') {
                    this.lgas = [
                        { id: 'ikeja', name: 'Ikeja (Mainland)' },
                        { id: 'surulere', name: 'Surulere (Mainland)' },
                        { id: 'lekki', name: 'Lekki (Island)' },
                        { id: 'vi', name: 'Victoria Island' }
                    ];
                } else if (this.customer.state === 'abuja') {
                    this.lgas = [
                        { id: 'garki', name: 'Garki' },
                        { id: 'wuse', name: 'Wuse' }
                    ];
                } else {
                    this.lgas = [
                        { id: 'other', name: 'Other Areas' }
                    ];
                }
            },

            calculateDelivery() {
                // Mock logic mirroring the delivery zones defined in step 5
                if (['ikeja', 'surulere'].includes(this.customer.lga)) {
                    this.deliveryFee = 2500;
                } else if (['lekki', 'vi'].includes(this.customer.lga)) {
                    this.deliveryFee = 3500;
                } else {
                    this.deliveryFee = 6000;
                }
            },

            processPayment() {
                this.isProcessing = true;

                // Simulate payment gateway delay then redirect
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.customer.success') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection