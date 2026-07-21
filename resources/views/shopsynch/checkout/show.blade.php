@extends('shopsynch.layout')

@section('content')
<div class="bg-gray-50 pb-32" x-data="checkoutData()">

    <!-- Top Section: What they are buying -->
    <div class="bg-white rounded-b-3xl shadow-sm overflow-hidden border-b border-gray-100">
        <!-- Merchant Info -->
        <div class="bg-gray-900 text-white p-4 flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-900 font-bold text-lg">
                JS
            </div>
            <div>
                <p class="text-xs text-gray-400">You are buying from</p>
                <h2 class="font-bold">John's Sneakers</h2>
            </div>
        </div>

        <!-- Product Details -->
        <div class="p-5">
            <div class="flex space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 shrink-0">
                    <i class="fas fa-shoe-prints text-3xl"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-800 text-lg leading-tight mb-1">AirForce 1 - Size 42</h3>
                    <p class="text-gray-500 text-sm mb-2">Quantity: 1</p>
                    <p class="font-bold text-gray-900 text-xl">₦ 25,000</p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 space-y-4 mt-2">
        <!-- Middle Section: Who they are -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                <i class="fas fa-user-circle mr-2"></i> Your Details
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="fullName" placeholder="John Doe" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (For Delivery)</label>
                    <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 text-xs font-normal">(Optional)</span></label>
                    <input type="email" x-model="email" placeholder="john@example.com" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Where it's going -->
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                <i class="fas fa-map-marker-alt mr-2"></i> Delivery Location
            </h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                    <select x-model="state" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg bg-white">
                        <option value="" disabled>Select State</option>
                        <option value="lagos">Lagos</option>
                        <option value="abuja">Abuja</option>
                        <option value="rivers">Rivers</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Local Government Area</label>
                    <select x-model="lga" :disabled="!state" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg bg-white disabled:bg-gray-100 disabled:text-gray-400">
                        <option value="" disabled>Select LGA</option>
                        <template x-if="state === 'lagos'">
                            <optgroup label="Lagos">
                                <option value="ikeja">Ikeja</option>
                                <option value="island">Lagos Island</option>
                                <option value="lekki">Lekki/Ajah</option>
                                <option value="mainland">Mainland</option>
                            </optgroup>
                        </template>
                        <!-- Add other state templates as needed -->
                        <option value="other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                    <textarea x-model="address" rows="2" placeholder="e.g. 12 Allen Avenue, beside GTBank" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-500 text-lg"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sticky Bottom: Summary & Payment -->
<div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white border-t border-gray-200 p-4 pb-6 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-50">
    <div x-data="checkoutData()" id="sticky-footer-data">
        <div class="flex justify-between items-end mb-4">
            <div>
                <p class="text-sm text-gray-500">Total to Pay</p>
                <div class="flex items-center">
                    <h2 class="text-2xl font-bold text-gray-900" x-text="'₦ ' + totalAmount.toLocaleString()"></h2>
                    <!-- Info icon for breakdown -->
                    <button @click="showBreakdown = !showBreakdown" class="ml-2 text-gray-400 hover:text-gray-600 focus:outline-none">
                        <i class="fas fa-info-circle"></i>
                    </button>
                </div>
            </div>

            <div class="text-right flex flex-col items-end">
                <!-- Trust Markers -->
                <div class="flex items-center text-xs text-gray-500 mb-1">
                    <i class="fas fa-lock text-green-500 mr-1"></i> Secured
                </div>
            </div>
        </div>

        <!-- Breakdown Details (Hidden by default, shown on click) -->
        <div x-show="showBreakdown" style="display: none;" class="mb-4 bg-gray-50 p-3 rounded-lg text-sm space-y-2 border border-gray-100">
            <div class="flex justify-between">
                <span class="text-gray-600">Subtotal</span>
                <span class="font-medium text-gray-900" x-text="'₦ ' + subtotal.toLocaleString()"></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-600">Delivery Fee <span x-show="lga" class="text-xs text-blue-500" x-text="'('+lga+')'"></span></span>
                <span class="font-medium text-gray-900" x-text="deliveryFee > 0 ? '₦ ' + deliveryFee.toLocaleString() : 'Calculated next step'"></span>
            </div>
        </div>

        <button @click="processPayment" :disabled="!isReady"
            class="w-full bg-green-600 text-white font-bold py-4 rounded-xl shadow-lg transition transform active:scale-95 flex justify-center items-center text-lg disabled:opacity-50 disabled:cursor-not-allowed">
            <span x-show="!isProcessing">Pay Now <i class="fas fa-arrow-right ml-2"></i></span>
            <span x-show="isProcessing"><i class="fas fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>

        <div class="mt-3 text-center flex justify-center space-x-2 opacity-60">
            <!-- Mock payment badges -->
            <div class="h-5 w-8 bg-blue-900 rounded flex items-center justify-center text-[8px] text-white font-bold">VISA</div>
            <div class="h-5 w-8 bg-red-600 rounded flex items-center justify-center text-[8px] text-white font-bold">MC</div>
            <div class="h-5 px-2 bg-black rounded flex items-center justify-center text-[8px] text-white font-bold">Paystack</div>
        </div>
    </div>
</div>

<script>
    // Alpine component logic
    function checkoutData() {
        return {
            subtotal: 25000,
            fullName: '',
            phone: '',
            email: '',
            state: '',
            lga: '',
            address: '',
            showBreakdown: false,
            isProcessing: false,

            get deliveryFee() {
                if(this.lga === 'ikeja' || this.lga === 'mainland') return 2000;
                if(this.lga === 'island' || this.lga === 'lekki') return 3500;
                if(this.state === 'lagos' && this.lga === 'other') return 4500;
                if(this.state && this.state !== 'lagos') return 6000;
                return 0;
            },

            get totalAmount() {
                return this.subtotal + this.deliveryFee;
            },

            get isReady() {
                return this.fullName.trim() !== '' && this.phone.trim().length >= 10 && this.state !== '' && this.lga !== '' && this.address.trim() !== '';
            },

            // Listen for events from the footer component or the main component to keep them synced
            init() {
                this.$watch('lga', value => {
                    // Quick way to sync data between the main body and footer in this structure
                    if (document.getElementById('sticky-footer-data')) {
                        const footerAlpine = Alpine.$data(document.getElementById('sticky-footer-data'));
                        if(footerAlpine !== this) {
                           footerAlpine.lga = value;
                           footerAlpine.state = this.state;
                        }
                    }
                });

                // Sync required fields for the "Pay Now" button enablement
                this.$watch('fullName', val => this.syncToFooter('fullName', val));
                this.$watch('phone', val => this.syncToFooter('phone', val));
                this.$watch('state', val => this.syncToFooter('state', val));
                this.$watch('address', val => this.syncToFooter('address', val));
            },

            syncToFooter(key, val) {
                 if (document.getElementById('sticky-footer-data')) {
                        const footerAlpine = Alpine.$data(document.getElementById('sticky-footer-data'));
                        if(footerAlpine !== this) {
                           footerAlpine[key] = val;
                        }
                    }
            },

            processPayment() {
                if (!this.isReady) return;
                this.isProcessing = true;

                // Mock payment gateway delay
                setTimeout(() => {
                    this.isProcessing = false;
                    window.location.href = "{{ route('shopsynch.checkout.success') }}";
                }, 2000);
            }
        }
    }
</script>
@endsection