@extends('shopsynch.layouts.app')

@section('title', 'Checkout - ShopSynch')

@section('content')
<div class="h-full flex flex-col bg-gray-50" x-data="checkoutFlow()">

    <!-- Top Bar: Trust Marker -->
    <div class="bg-black text-white text-center py-2 text-xs font-medium flex justify-center items-center">
        <svg class="w-3 h-3 mr-1 text-green-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
        Secured by Paystack / ShopSynch
    </div>

    <!-- Step 1 & 2: Review & Details -->
    <div x-show="step === 'details'" class="flex-1 overflow-y-auto pb-24"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-x-4"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform -translate-x-4">

        <!-- Product Review -->
        <div class="bg-white p-6 border-b border-gray-100 shadow-sm mb-2">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 text-lg mr-3">
                    J
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Merchant</p>
                    <p class="font-bold text-gray-800">John Doe Chukwu</p>
                </div>
            </div>

            <div class="flex items-start bg-gray-50 p-4 rounded-xl border border-gray-100">
                <div class="w-16 h-16 bg-white border border-gray-200 rounded-lg mr-4 flex-shrink-0 flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="flex-1">
                    <h2 class="font-bold text-gray-800 text-lg">AirForce 1 - Size 42</h2>
                    <div class="flex justify-between items-end mt-2">
                        <p class="font-extrabold text-gray-900 text-xl" x-text="'₦' + itemPrice.toLocaleString()"></p>
                        <p class="text-sm font-medium text-gray-500">Qty: 1</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Information Capture -->
        <div class="bg-white p-6 border-b border-gray-100 shadow-sm mb-2">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-5">Your Information</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="e.g. Ngozi Adeleke" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                    <input type="tel" x-model="customer.phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" x-model="customer.email" placeholder="ngozi@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg">
                </div>
            </div>
        </div>

        <!-- Logistics -->
        <div class="bg-white p-6 shadow-sm">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-5">Delivery Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                    <select x-model="customer.state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg bg-white">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja (FCT)</option>
                        <option value="Rivers">Rivers</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Area / LGA</label>
                    <select x-model="customer.lga" @change="calculateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg bg-white" :disabled="!customer.state">
                        <option value="">Select Area</option>
                        <template x-if="customer.state === 'Lagos'">
                            <optgroup label="Lagos">
                                <option value="Ikeja">Ikeja</option>
                                <option value="Lekki">Lekki</option>
                                <option value="Surulere">Surulere</option>
                            </optgroup>
                        </template>
                        <template x-if="customer.state === 'Abuja'">
                            <optgroup label="Abuja">
                                <option value="Wuse">Wuse</option>
                                <option value="Garki">Garki</option>
                            </optgroup>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Detailed Address</label>
                    <textarea x-model="customer.address" rows="3" placeholder="Street name, house number, nearest landmark..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border text-lg resize-none"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom Payment Bar (Step 1) -->
    <div x-show="step === 'details'" class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] p-4 z-20">
        <div class="flex justify-between items-center mb-4 px-2">
            <div>
                <p class="text-xs text-gray-500 font-medium">Subtotal</p>
                <p class="font-bold text-gray-800" x-text="'₦' + itemPrice.toLocaleString()"></p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 font-medium">Delivery</p>
                <p class="font-bold text-gray-800" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></p>
            </div>
            <div class="text-right pl-4 border-l border-gray-200">
                <p class="text-xs text-gray-500 font-medium">Total</p>
                <p class="font-extrabold text-gray-900 text-xl" x-text="'₦' + total.toLocaleString()"></p>
            </div>
        </div>
        <button @click="processPayment" :disabled="!isFormValid" class="w-full bg-black text-white font-bold py-4 px-4 rounded-xl shadow disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-800 transition flex justify-center items-center text-lg">
            <span x-show="!processing">Pay ₦<span x-text="total.toLocaleString()"></span> Now</span>
            <svg x-show="processing" class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" style="display: none;">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </button>
    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 'success'" class="flex-1 flex flex-col items-center justify-center p-6 bg-white" style="display: none;"
         x-transition:enter="transition ease-out duration-500 delay-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100">

        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 shadow-inner relative">
            <!-- Ping animation behind checkmark -->
            <div class="absolute inset-0 bg-green-200 rounded-full animate-ping opacity-75"></div>
            <svg class="w-12 h-12 text-green-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 text-center mb-8 px-4 leading-relaxed">
            John Doe Chukwu has received your order and delivery details.
        </p>

        <div class="w-full bg-gray-50 p-6 rounded-2xl border border-gray-100 mb-8 space-y-4">
            <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                <span class="text-gray-500 font-medium">Amount Paid</span>
                <span class="font-bold text-lg text-gray-900" x-text="'₦' + total.toLocaleString()"></span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200 pb-4">
                <span class="text-gray-500 font-medium">Order Ref</span>
                <span class="font-bold text-gray-900">#1025-ABC</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500 font-medium">Delivery to</span>
                <span class="font-bold text-gray-900 truncate max-w-[150px]" x-text="customer.lga"></span>
            </div>
        </div>

        <a href="https://wa.me/2348012345678" target="_blank" class="w-full bg-[#25D366] text-white font-bold py-4 px-4 rounded-xl shadow mb-4 flex items-center justify-center hover:bg-[#1ebe57] transition text-lg">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Return to Chat
        </a>
        <p x-show="!customer.email" class="text-xs text-gray-400 text-center">
            A receipt has also been sent to your WhatsApp.
        </p>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkoutFlow', () => ({
            step: 'details', // 'details', 'success'
            processing: false,
            itemPrice: 45000,
            deliveryFee: 0,

            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get total() {
                return this.itemPrice + this.deliveryFee;
            },

            get isFormValid() {
                return this.customer.name.trim() !== '' &&
                       this.customer.phone.trim() !== '' &&
                       this.customer.state !== '' &&
                       this.customer.lga !== '' &&
                       this.customer.address.trim() !== '';
            },

            calculateDelivery() {
                // Mock dynamic delivery calculation based on LGA
                const lga = this.customer.lga;
                if (['Ikeja', 'Surulere'].includes(lga)) {
                    this.deliveryFee = 2500;
                } else if (lga === 'Lekki') {
                    this.deliveryFee = 4000;
                } else if (this.customer.state !== 'Lagos' && this.customer.state !== '') {
                    this.deliveryFee = 6000;
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                if (!this.isFormValid) return;

                this.processing = true;

                // Mocking external payment gateway modal (e.g. Paystack)
                setTimeout(() => {
                    this.processing = false;
                    this.step = 'success';
                }, 2000);
            }
        }))
    })
</script>
@endsection
