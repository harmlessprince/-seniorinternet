@extends('shopsynch.layout')

@section('title', 'Pay Jane Doe Enterprises - ShopSynch')

@section('content')
<div x-data="checkoutData()" class="flex flex-col h-full bg-gray-50 pb-32">

    <!-- Top Section: Product Review -->
    <header class="bg-white p-6 shadow-sm border-b border-gray-100 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-3 text-gray-500 font-bold text-xl">
            JD
        </div>
        <p class="text-sm text-gray-500 mb-1">You are paying</p>
        <h1 class="text-lg font-bold text-gray-900 mb-4">Jane Doe Enterprises</h1>

        <div class="w-full bg-gray-50 rounded-xl p-4 border border-gray-100 flex justify-between items-center text-left">
            <div>
                <p class="font-bold text-gray-900 text-sm">AirForce 1 - Size 42</p>
                <p class="text-xs text-gray-500">Qty: 1</p>
            </div>
            <p class="font-bold text-gray-900">₦25,000</p>
        </div>
    </header>

    <main class="flex-grow p-4 overflow-y-auto space-y-6">
        <!-- Middle Section: Customer Info -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Your Information</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="e.g. Samuel Olawale" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="email" x-model="email" placeholder="samuel@example.com" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Delivery Logistics -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-4">Delivery Address</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <div class="relative">
                        <select x-model="state" @change="updateDelivery" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 pl-3 pr-10 appearance-none bg-gray-50 border text-gray-700">
                            <option value="">Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                            <option value="Rivers">Rivers</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Area (LGA)</label>
                    <div class="relative">
                        <select x-model="lga" @change="updateDelivery" :disabled="!state" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 pl-3 pr-10 appearance-none bg-gray-50 border text-gray-700 disabled:opacity-50">
                            <option value="">Select Area</option>
                            <template x-if="state === 'Lagos'">
                                <>
                                    <option value="Ikeja">Ikeja (Mainland)</option>
                                    <option value="Surulere">Surulere (Mainland)</option>
                                    <option value="Lekki">Lekki (Island)</option>
                                    <option value="Victoria Island">Victoria Island (Island)</option>
                                </>
                            </template>
                            <template x-if="state !== 'Lagos' && state !== ''">
                                <option value="Other">Central Area</option>
                            </template>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="e.g. 15 Allen Avenue, close to..." class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-gray-50 border"></textarea>
                </div>
            </div>
        </div>

        <!-- Trust Markers -->
        <div class="text-center pb-4">
            <p class="text-xs text-gray-400 flex items-center justify-center">
                <i class="fas fa-lock mr-1.5 text-gray-300"></i> Payments are secure and encrypted
            </p>
            <div class="flex justify-center items-center space-x-2 mt-2">
                <span class="text-[10px] font-bold text-gray-400 uppercase">Secured by</span>
                <span class="text-sm font-bold text-blue-900">paystack</span>
            </div>
        </div>
    </main>

    <!-- Sticky Bottom Payment Summary & Button -->
    <div class="absolute bottom-0 w-full bg-white border-t border-gray-200 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] rounded-t-2xl pb-4">
        <div @click="summaryExpanded = !summaryExpanded" class="px-6 py-3 border-b border-gray-100 flex justify-between items-center cursor-pointer">
            <span class="text-xs font-bold text-gray-500 uppercase flex items-center">
                Cost Breakdown <i class="fas ml-1" :class="summaryExpanded ? 'fa-chevron-down' : 'fa-chevron-up'"></i>
            </span>
            <span class="font-bold text-gray-900" x-text="'Total: ₦' + total.toLocaleString()"></span>
        </div>

        <div x-show="summaryExpanded" class="px-6 py-3 space-y-2 bg-gray-50 border-b border-gray-100" x-transition>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span>
                <span x-text="'₦' + subtotal.toLocaleString()"></span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Delivery <span x-show="lga" x-text="'(' + lga + ')'" class="text-xs text-gray-400"></span></span>
                <span x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'TBD'"></span>
            </div>
        </div>

        <div class="px-6 pt-4">
            <button @click="payNow" :disabled="!isFormValid" :class="isFormValid ? 'bg-green-600 hover:bg-green-700 text-white shadow-md' : 'bg-gray-300 text-gray-500 cursor-not-allowed'" class="w-full py-4 rounded-xl font-bold text-lg transition-colors flex justify-center items-center">
                <span x-show="!processing">Pay ₦<span x-text="total.toLocaleString()"></span> Now</span>
                <i x-show="processing" class="fas fa-circle-notch fa-spin"></i>
            </button>
        </div>
    </div>
</div>

<script>
    function checkoutData() {
        return {
            fullName: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',
            subtotal: 25000,
            deliveryFee: 0,
            summaryExpanded: false,
            processing: false,

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isFormValid() {
                return this.fullName.trim() !== '' &&
                       this.phone.trim() !== '' &&
                       this.state !== '' &&
                       this.lga !== '' &&
                       this.address.trim() !== '';
            },

            updateDelivery() {
                if (!this.state || !this.lga) {
                    this.deliveryFee = 0;
                    return;
                }

                if (this.state === 'Lagos') {
                    if (this.lga === 'Lekki' || this.lga === 'Victoria Island') {
                        this.deliveryFee = 4000;
                    } else {
                        this.deliveryFee = 2500;
                    }
                } else {
                    this.deliveryFee = 6000;
                }
            },

            payNow() {
                if (!this.isFormValid) return;

                this.processing = true;

                // Mock payment processing
                setTimeout(() => {
                    window.location.href = '/shopsynch/customer/success';
                }, 1500);
            }
        }
    }
</script>
@endsection
