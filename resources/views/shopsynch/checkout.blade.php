@extends('shopsynch.layout')

@section('title', 'Secure Checkout')

@section('content')
<div class="flex flex-col min-h-screen bg-gray-50" x-data="{
    step: 1,
    fullName: '',
    phone: '',
    email: '',
    state: '',
    lga: '',
    address: '',

    // Product details (mocked for this view)
    itemPrice: 25000,
    deliveryFee: 0,

    get total() {
        return this.itemPrice + this.deliveryFee;
    },

    updateDelivery() {
        if(this.state === 'Lagos') {
            if(['Ikeja', 'Surulere', 'Yaba'].includes(this.lga)) {
                this.deliveryFee = 2500; // Mainland
            } else if(['Lekki', 'Victoria Island', 'Ikoyi'].includes(this.lga)) {
                this.deliveryFee = 4000; // Island
            } else {
                this.deliveryFee = 3000;
            }
        } else if(this.state !== '') {
            this.deliveryFee = 6000; // Outside Lagos
        } else {
            this.deliveryFee = 0;
        }
    },

    processPayment() {
        // Mock payment processing
        let btn = document.getElementById('payBtn');
        let originalText = btn.innerHTML;
        btn.innerHTML = '<svg class=\'animate-spin h-5 w-5 mr-3 inline\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\' fill=\'none\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\'></path></svg> Processing...';
        btn.disabled = true;

        setTimeout(() => {
            this.step = 3;
        }, 2000);
    }
}">

    <!-- Step 1 & 2: Checkout Form -->
    <div x-show="step < 3" class="pb-24">
        <!-- Merchant Header -->
        <div class="bg-white px-6 py-4 flex items-center justify-center border-b border-gray-100 shadow-sm sticky top-0 z-10">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-sm">JS</div>
                <span class="font-bold text-gray-800">John's Store</span>
                <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            </div>
        </div>

        <!-- Product Summary -->
        <div class="bg-white p-6 border-b border-gray-100">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex-shrink-0 flex items-center justify-center text-gray-400">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800 leading-tight mb-1">AirForce 1 - Size 42</h1>
                    <p class="text-gray-500 text-sm mb-2">Qty: 1</p>
                    <p class="text-lg font-bold text-blue-600" x-text="'₦' + itemPrice.toLocaleString()"></p>
                </div>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Customer Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Your Details
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input type="text" x-model="fullName" placeholder="John Doe" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                        <input type="tel" x-model="phone" placeholder="08012345678" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="email" x-model="email" placeholder="john@example.com" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors">
                    </div>
                </div>
            </div>

            <!-- Delivery Info -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Delivery Details
                </h2>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">State *</label>
                            <select x-model="state" @change="lga=''; updateDelivery()" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors">
                                <option value="">Select State</option>
                                <option value="Lagos">Lagos</option>
                                <option value="Ogun">Ogun</option>
                                <option value="Abuja">Abuja (FCT)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">LGA *</label>
                            <select x-model="lga" @change="updateDelivery()" :disabled="!state" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors disabled:opacity-50">
                                <option value="">Select LGA</option>
                                <template x-if="state === 'Lagos'">
                                    <optgroup label="Mainland">
                                        <option value="Ikeja">Ikeja</option>
                                        <option value="Surulere">Surulere</option>
                                        <option value="Yaba">Yaba</option>
                                    </optgroup>
                                </template>
                                <template x-if="state === 'Lagos'">
                                    <optgroup label="Island">
                                        <option value="Lekki">Lekki</option>
                                        <option value="Victoria Island">Victoria Island</option>
                                        <option value="Ikoyi">Ikoyi</option>
                                    </optgroup>
                                </template>
                                <template x-if="state !== 'Lagos' && state !== ''">
                                    <option value="Other">Any LGA</option>
                                </template>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address *</label>
                        <textarea x-model="address" rows="2" placeholder="e.g. 15 Allen Avenue, off Toyin street" class="w-full border border-gray-300 rounded-xl p-3 text-base focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-gray-50 focus:bg-white transition-colors"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Sticky Bottom -->
        <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white border-t border-gray-200 shadow-[0_-4px_20px_-10px_rgba(0,0,0,0.1)] p-5 z-20">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Subtotal: <span x-text="'₦' + itemPrice.toLocaleString()"></span></p>
                    <p class="text-sm text-gray-500 mb-1" x-show="deliveryFee > 0">Delivery: <span x-text="'₦' + deliveryFee.toLocaleString()"></span></p>
                    <p class="text-xs text-blue-600 font-medium" x-show="state && !lga">Select LGA to calculate delivery</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-bold mb-1">Total to Pay</p>
                    <p class="text-2xl font-bold text-gray-900" x-text="'₦' + total.toLocaleString()"></p>
                </div>
            </div>

            <button
                id="payBtn"
                @click="processPayment()"
                :disabled="!fullName || !phone || !state || !lga || !address"
                :class="(!fullName || !phone || !state || !lga || !address) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-gray-900 text-white hover:bg-black active:scale-[0.98]'"
                class="w-full font-bold py-4 rounded-xl transition-all text-lg shadow-md flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Pay <span x-text="'₦' + total.toLocaleString()"></span> securely
            </button>
            <div class="flex justify-center items-center gap-2 mt-3 opacity-60">
                <svg class="h-4" viewBox="0 0 100 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.7 1.8h-4.6c-.6 0-1 .4-1 1v19.4c0 .6.4 1 1 1h4.6c5.8 0 9.8-4 9.8-10.7S25.5 1.8 19.7 1.8zm-1.8 17.8h-1V5.4h1c4 0 5.8 3.1 5.8 8.9s-1.8 8.9-5.8 8.9zM42.2 23.2c-4.4 0-6.8-2.5-6.8-6.3 0-4.3 2.9-6 8.7-6.2v-1.1c0-2-1.2-3-3.6-3-2 0-3.5.7-5.1 1.6l-1.3-3c2-1.3 4.5-2.1 7.2-2.1 4.7 0 6.9 2.2 6.9 6.6v13.3h-3.6v-2.3h-.1c-1.3 1.8-3.1 2.5-5.3 2.5zm1.5-3.1c2 0 3.3-1 3.3-2.6v-2.6c-3.1.1-4.7 1-4.7 2.8.1 1.5 1.1 2.4 2.8 2.4-1.4 0zm19.3 3.3c-2.4 0-4.1-1.1-5.1-3l-1.5 4.8h-4.1l4.8-13.7-4.5-12h4.3l2.4 7.5h.1l2.3-7.5h4.1l-6 16.3c-.6 1.8-1.5 3-2.6 3.6h-.3l-1.5 3h1.8c2.4 0 4.1-1.1 5.1-3l.7-2h-3.8l-1.3 3.4c-1 2.2-2.4 2.6-5.1 2.6zm22.4.2c-5.1 0-8.2-3.1-8.2-7.8 0-4.6 3-7.9 8.2-7.9 3.5 0 5.9 1.4 7.2 3.5l-2.9 2.1c-.9-1.3-2.3-2.1-4.2-2.1-2.8 0-4.3 1.9-4.3 4.4 0 2.6 1.6 4.4 4.3 4.4 2 0 3.5-.9 4.3-2.2l2.9 1.9c-1.4 2.3-3.9 3.7-7.3 3.7zm15.1-20.4v2.9h-2.9v10.5c0 1.5.7 2.1 2 2.1.8 0 1.6-.2 2.2-.6l1 2.7c-1.1.7-2.6 1-4.1 1-3.1 0-4.9-1.5-4.9-4.8V6.2h-2V3.3h2V.5h3.9v2.8h2.8z" fill="#011B33"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Step 3: Success Screen -->
    <div x-show="step === 3" class="flex-1 flex flex-col items-center justify-center p-6 bg-white min-h-screen relative z-30" x-cloak>
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6 text-green-500 scale-0 animate-[ping_0.5s_ease-out_forwards,scale_0.3s_ease-out_0.5s_forwards]" style="animation: scale-up 0.5s ease-out forwards;">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-3 text-center">Payment Successful!</h2>

        <div class="bg-gray-50 rounded-2xl p-6 mb-8 w-full border border-gray-100">
            <p class="text-gray-600 text-center leading-relaxed">
                Thank you, <span class="font-bold text-gray-800" x-text="fullName"></span>.
                <span class="font-bold text-gray-800">John's Store</span> has received your order and delivery details.
            </p>
            <div class="mt-4 pt-4 border-t border-gray-200">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-500">Order Ref:</span>
                    <span class="font-bold text-gray-800">#ORD-98765</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Amount Paid:</span>
                    <span class="font-bold text-gray-800" x-text="'₦' + total.toLocaleString()"></span>
                </div>
            </div>
        </div>

        <a href="https://wa.me/" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl flex items-center justify-center gap-2 hover:bg-[#20bd5a] transition shadow-md active:scale-[0.98]">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            Return to WhatsApp Chat
        </a>
        <p class="text-xs text-gray-400 mt-6 text-center">Your receipt will be sent via WhatsApp/Email shortly.</p>
    </div>

    <style>
        @keyframes scale-up {
            0% { transform: scale(0); opacity: 0; }
            70% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</div>
@endsection
