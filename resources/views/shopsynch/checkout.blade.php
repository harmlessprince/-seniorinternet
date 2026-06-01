@extends('shopsynch.layouts.app')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="{
    step: 1,
    customerName: '',
    phone: '',
    address: '',
    state: '',
    lga: '',

    itemPrice: 45000,
    deliveryFee: 0,

    isProcessing: false,

    // Mock delivery logic
    updateDelivery() {
        if(this.state === 'Lagos' && this.lga === 'Lekki') {
            this.deliveryFee = 2500;
        } else if (this.state === 'Lagos') {
            this.deliveryFee = 4000;
        } else if (this.state) {
            this.deliveryFee = 6000;
        } else {
            this.deliveryFee = 0;
        }
    },

    get total() {
        return this.itemPrice + this.deliveryFee;
    },

    get canProceed() {
        return this.customerName.length > 2 && this.phone.length >= 10 && this.address.length > 5 && this.state;
    },

    processPayment() {
        this.isProcessing = true;
        setTimeout(() => {
            this.isProcessing = false;
            this.step = 3;
        }, 1500);
    }
}" class="h-full flex flex-col">

    <!-- Trust Banner -->
    <div x-show="step < 3" class="bg-[#128C7E] text-white py-2 px-4 rounded-t-xl sm:rounded-xl shadow-md mb-4 flex items-center justify-center space-x-2 text-xs font-medium sticky top-[72px] z-10">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        <span>Secured Checkout via ShopSynch</span>
    </div>

    <!-- Step 1: Info Capture -->
    <div x-show="step === 1" x-transition.opacity class="flex-grow space-y-6">

        <!-- Merchant/Product Card -->
        <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-4 -mt-4 opacity-50 z-0"></div>
            <div class="relative z-10 flex items-start space-x-4">
                <div class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center shrink-0 border border-gray-200">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Buying from Sneaker Hub</span>
                    <h2 class="text-lg font-bold text-gray-900 leading-tight">Nike Air Force 1 - Size 42</h2>
                    <p class="font-bold text-shopsynch-dark mt-1 text-lg">₦45,000</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 space-y-5">
            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider border-b border-gray-100 pb-2">Your Details</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="customerName" placeholder="e.g. Ibrahim Musa" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border font-medium tracking-wide">
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100 space-y-5">
            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider border-b border-gray-100 pb-2">Where to Deliver</h3>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="state" @change="updateDelivery" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
                        <option value="">Select State</option>
                        <option value="Lagos">Lagos</option>
                        <option value="Abuja">Abuja</option>
                        <option value="Ogun">Ogun</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">LGA/Area</label>
                    <select x-model="lga" @change="updateDelivery" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border">
                        <option value="">Select Area</option>
                        <option value="Ikeja">Ikeja</option>
                        <option value="Lekki">Lekki</option>
                        <option value="Yaba">Yaba</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Address</label>
                <textarea x-model="address" rows="2" placeholder="14 Admiralty Way, Phase 1" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-shopsynch focus:ring focus:ring-shopsynch/20 p-3 bg-gray-50 border resize-none"></textarea>
            </div>
        </div>

        <div class="pt-4 pb-8">
            <button @click="step = 2" :disabled="!canProceed" :class="canProceed ? 'bg-shopsynch hover:bg-shopsynch-dark text-white shadow-lg shadow-shopsynch/30' : 'bg-gray-200 text-gray-400 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-all duration-200 flex justify-center items-center space-x-2">
                <span>Continue to Summary</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </div>
    </div>

    <!-- Step 2: Summary & Payment -->
    <div x-show="step === 2" style="display: none;" x-transition.opacity class="flex-grow space-y-6">

        <button @click="step = 1" class="text-sm font-medium text-gray-500 hover:text-gray-900 flex items-center space-x-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            <span>Back to edit details</span>
        </button>

        <div class="bg-white p-5 rounded-2xl shadow-soft border border-gray-100">
            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wider mb-4 text-center border-b border-gray-100 pb-4">Payment Summary</h3>

            <div class="space-y-4 text-sm mb-6">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-bold text-gray-900">₦<span x-text="itemPrice.toLocaleString()"></span></span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Delivery (<span x-text="lga || state"></span>)</span>
                    <span class="font-bold text-gray-900">₦<span x-text="deliveryFee.toLocaleString()"></span></span>
                </div>
                <div class="pt-4 border-t border-gray-100 flex justify-between items-end">
                    <span class="font-bold text-gray-900">Total to Pay</span>
                    <span class="text-3xl font-black text-shopsynch-dark">₦<span x-text="total.toLocaleString()"></span></span>
                </div>
            </div>

            <!-- Fake Payment Button -->
            <button @click="processPayment" :disabled="isProcessing" class="w-full bg-gray-900 hover:bg-black text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-gray-900/30 transition-all duration-200 relative overflow-hidden flex items-center justify-center">
                <span x-show="!isProcessing" class="flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    <span>Pay ₦<span x-text="total.toLocaleString()"></span> Securely</span>
                </span>
                <span x-show="isProcessing" class="flex items-center space-x-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Processing...</span>
                </span>
            </button>

            <div class="mt-4 flex justify-center space-x-3 text-gray-400">
                <!-- Mock Payment Logos -->
                <div class="w-10 h-6 bg-gray-100 rounded flex items-center justify-center text-[8px] font-bold">VISA</div>
                <div class="w-10 h-6 bg-gray-100 rounded flex items-center justify-center text-[8px] font-bold">MC</div>
                <div class="w-10 h-6 bg-gray-100 rounded flex items-center justify-center text-[8px] font-bold">BANK</div>
            </div>
        </div>
    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 3" style="display: none;" x-transition:enter="ease-out duration-500" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="flex-grow flex flex-col items-center justify-center text-center p-6 h-[80vh]">
        <div class="w-24 h-24 bg-green-100 text-green-500 rounded-full flex items-center justify-center mb-6 shadow-inner relative">
            <div class="absolute inset-0 bg-green-400 rounded-full animate-ping opacity-20"></div>
            <svg class="w-12 h-12 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-3xl font-black text-gray-900 mb-2">Payment Successful!</h2>
        <p class="text-gray-500 mb-8 max-w-[250px]">Sneaker Hub has received your order and delivery details.</p>

        <div class="bg-gray-50 w-full p-4 rounded-xl border border-gray-100 mb-8 text-sm text-gray-700 text-left space-y-2">
            <div class="flex justify-between"><span class="text-gray-500">Receipt No</span> <span class="font-bold">#SHP-9021</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Amount Paid</span> <span class="font-bold text-shopsynch-dark">₦<span x-text="total.toLocaleString()"></span></span></div>
        </div>

        <a href="https://wa.me" class="w-full bg-[#128C7E] hover:bg-[#075E54] text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-[#128C7E]/30 transition-colors flex items-center justify-center space-x-2">
            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            <span>Return to Chat</span>
        </a>
        <p class="text-[10px] text-gray-400 mt-4">A receipt has been sent to your WhatsApp.</p>
    </div>

</div>
@endsection