@extends('shopsynch.layout')

@section('content')
<div x-data="checkoutFlow()" class="flex-grow overflow-y-auto pb-32 bg-gray-50 relative">

    <!-- Top Banner (Merchant Info) -->
    <div class="bg-black text-white p-6 pb-12 rounded-b-[40px] shadow-md">
        <div class="flex items-center justify-center space-x-3 mb-2">
            <div class="w-10 h-10 bg-white text-black rounded-full flex items-center justify-center font-bold text-lg">
                J
            </div>
            <h1 class="text-lg font-bold">Jules Kicks</h1>
        </div>
        <p class="text-center text-gray-300 text-sm"><i class="fas fa-shield-check mr-1 text-green-400"></i> Verified Merchant</p>
    </div>

    <!-- Main Card (Product + Form) -->
    <div class="px-4 -mt-8 relative z-10">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">

            <!-- Product Review -->
            <div class="p-5 border-b border-gray-100 flex items-center">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 mr-4">
                    <i class="fas fa-image text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h2>
                    <p class="text-gray-500 text-sm">Qty: 1</p>
                </div>
                <div class="ml-auto text-right">
                    <p class="font-bold text-gray-900 text-lg">₦25,000</p>
                </div>
            </div>

            <div class="p-5 space-y-6">
                <!-- Contact Info -->
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Contact Information</h3>
                    <div class="space-y-4">
                        <div>
                            <input type="text" x-model="form.name" placeholder="Full Name" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900">
                        </div>
                        <div>
                            <input type="tel" x-model="form.phone" placeholder="Phone Number (WhatsApp preferred)" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900">
                        </div>
                        <div>
                            <input type="email" x-model="form.email" placeholder="Email Address (Optional)" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900">
                        </div>
                    </div>
                </div>

                <!-- Delivery Info -->
                <div>
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Delivery Details</h3>
                    <div class="space-y-4">
                        <div>
                            <select x-model="form.state" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900 appearance-none">
                                <option value="">Select State</option>
                                <option value="Lagos">Lagos State</option>
                                <option value="Abuja">Abuja (FCT)</option>
                            </select>
                        </div>

                        <div>
                            <select x-model="form.lga" @change="calculateDelivery" :disabled="!form.state" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900 appearance-none disabled:opacity-50">
                                <option value="">Select LGA/Area</option>
                                <template x-if="form.state === 'Lagos'">
                                    <template x-for="lga in lagosLgas" :key="lga.name">
                                        <option :value="lga.name" x-text="lga.name"></option>
                                    </template>
                                </template>
                            </select>
                        </div>

                        <div>
                            <textarea x-model="form.address" placeholder="Detailed Street Address" rows="2" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none bg-gray-50 text-gray-900 resize-none"></textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Fixed Bottom Summary & Payment -->
    <div class="fixed bottom-0 w-full max-w-md mx-auto bg-white border-t border-gray-200 p-4 shadow-[0_-10px_20px_-5px_rgba(0,0,0,0.1)] z-50">

        <div class="flex justify-between items-center text-sm mb-1 text-gray-600">
            <span>Subtotal</span>
            <span>₦25,000</span>
        </div>

        <div class="flex justify-between items-center text-sm mb-3 text-gray-600">
            <span>Delivery Fee</span>
            <span x-text="deliveryFee === 0 ? 'To be calculated' : '₦' + deliveryFee.toLocaleString()"></span>
        </div>

        <div class="flex justify-between items-center font-bold text-lg mb-4">
            <span>Total to Pay</span>
            <span x-text="'₦' + total.toLocaleString()"></span>
        </div>

        <button @click="payNow" :disabled="!isValid" class="w-full bg-green-600 text-white font-bold py-4 rounded-xl flex justify-center items-center text-lg disabled:opacity-50 disabled:bg-gray-400 transition transform active:scale-95 shadow-md">
            <span x-show="!isProcessing"><i class="fas fa-lock mr-2 text-sm"></i> Pay Now</span>
            <i x-show="isProcessing" class="fas fa-spinner fa-spin" style="display: none;"></i>
        </button>

        <div class="text-center mt-3 text-xs text-gray-400 flex items-center justify-center space-x-2">
            <i class="fas fa-lock"></i>
            <span>Secured by Paystack & ShopSynch</span>
        </div>
    </div>

</div>

<script>
    function checkoutFlow() {
        return {
            subtotal: 25000,
            deliveryFee: 0,

            form: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            isProcessing: false,

            lagosLgas: [
                { name: 'Ikeja (Mainland)', fee: 2500 },
                { name: 'Yaba (Mainland)', fee: 2500 },
                { name: 'Lekki (Island)', fee: 4000 },
                { name: 'Victoria Island', fee: 4000 },
                { name: 'Ikorodu (Outside)', fee: 6000 }
            ],

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isValid() {
                return this.form.name && this.form.phone && this.form.state && this.form.lga && this.form.address;
            },

            calculateDelivery() {
                if (this.form.state === 'Lagos') {
                    const selected = this.lagosLgas.find(l => l.name === this.form.lga);
                    this.deliveryFee = selected ? selected.fee : 0;
                } else {
                    this.deliveryFee = 5000; // Flat fallback
                }
            },

            payNow() {
                this.isProcessing = true;
                // Simulate Paystack popup delay
                setTimeout(() => {
                    window.location.href = "{{ route('shopsynch.checkout.success') }}";
                }, 1500);
            }
        }
    }
</script>
@endsection
