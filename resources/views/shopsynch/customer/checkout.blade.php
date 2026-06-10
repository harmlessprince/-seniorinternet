<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Checkout | ShopSynch</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">
    <div class="max-w-md mx-auto min-h-screen relative bg-gray-50 shadow-lg overflow-x-hidden pb-24" x-data="checkoutForm()">

        <!-- Header (Merchant Info) -->
        <header class="bg-white border-b border-gray-200 px-4 py-4 sticky top-0 z-10 flex flex-col items-center justify-center">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xl mb-2">
                T
            </div>
            <h1 class="text-lg font-bold text-gray-900">Tayo's Kicks</h1>
            <p class="text-xs text-gray-500 flex items-center gap-1">
                <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                Verified Merchant
            </p>
        </header>

        <main class="px-4 py-6 space-y-6">

            <!-- Section 1: Product Review -->
            <section class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Order Summary</p>
                <div class="flex gap-4 items-start">
                    <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center text-3xl">
                        👟
                    </div>
                    <div class="flex-1">
                        <h2 class="font-bold text-gray-900 text-lg leading-tight">AirForce 1 - Size 42</h2>
                        <p class="text-sm text-gray-500 mt-1">Qty: 1</p>
                        <p class="font-bold text-gray-900 text-lg mt-2">₦45,000</p>
                    </div>
                </div>
            </section>

            <form @submit.prevent="submitPayment" class="space-y-6">
                <!-- Section 2: Customer Info -->
                <section>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Your Details</p>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                            <input type="text" x-model="fullName" required placeholder="John Doe" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" x-model="phone" required placeholder="08012345678" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <input type="email" x-model="email" placeholder="john@example.com" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3">
                        </div>
                    </div>
                </section>

                <!-- Section 3: Logistics -->
                <section>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Delivery Address</p>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                                <div class="relative">
                                    <select x-model="state" @change="updateLgas" required class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none">
                                        <option value="" disabled selected>State</option>
                                        <option value="lagos">Lagos</option>
                                        <option value="abuja">Abuja</option>
                                        <option value="rivers">Rivers</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">LGA</label>
                                <div class="relative">
                                    <select x-model="lga" @change="calculateDelivery" required :disabled="!state" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 appearance-none disabled:opacity-50">
                                        <option value="" disabled selected>LGA</option>
                                        <template x-for="option in lgaOptions" :key="option.value">
                                            <option :value="option.value" x-text="option.label"></option>
                                        </template>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Detailed Street Address</label>
                            <textarea x-model="address" required rows="2" placeholder="e.g. 14 Allen Avenue, beside GTBank" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-base rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3"></textarea>
                        </div>
                    </div>
                </section>

            </form>
        </main>

        <!-- Fixed Bottom Payment Bar -->
        <div class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 p-4 pb-6 z-20 shadow-[0_-10px_30px_rgba(0,0,0,0.05)] max-w-md mx-auto">

            <div class="flex justify-between items-end mb-4 px-1">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total to Pay</p>
                    <p class="text-xs text-gray-400 mt-0.5">Includes <span x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '₦0'"></span> delivery</p>
                </div>
                <p class="text-2xl font-bold text-gray-900" x-text="'₦' + totalAmount.toLocaleString()"></p>
            </div>

            <button
                @click="submitPayment"
                :disabled="!isFormValid"
                :class="isFormValid ? 'bg-blue-600 shadow-[0_8px_20px_rgb(37,99,235,0.3)] hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'"
                class="w-full text-white font-bold text-lg rounded-xl px-5 py-4 transition-all flex justify-center items-center gap-2"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Pay Now
            </button>

            <div class="flex items-center justify-center gap-2 mt-4 text-xs text-gray-400 font-medium">
                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                Secured by ShopSynch & Paystack
            </div>
        </div>

    </div>

    <script>
        function checkoutForm() {
            return {
                basePrice: 45000,
                deliveryFee: 0,

                fullName: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: '',

                lgaOptions: [],

                get totalAmount() {
                    return this.basePrice + this.deliveryFee;
                },

                get isFormValid() {
                    return this.fullName && this.phone && this.state && this.lga && this.address;
                },

                updateLgas() {
                    this.lga = '';
                    this.deliveryFee = 0;

                    if (this.state === 'lagos') {
                        this.lgaOptions = [
                            { value: 'ikeja', label: 'Ikeja (Mainland)' },
                            { value: 'surulere', label: 'Surulere (Mainland)' },
                            { value: 'lekki', label: 'Lekki (Island)' },
                            { value: 'vi', label: 'Victoria Island' }
                        ];
                    } else if (this.state === 'abuja') {
                        this.lgaOptions = [
                            { value: 'garki', label: 'Garki' },
                            { value: 'wuse', label: 'Wuse' }
                        ];
                    } else {
                        this.lgaOptions = [
                            { value: 'other', label: 'Other LGA' }
                        ];
                    }
                },

                calculateDelivery() {
                    // Mock dynamic delivery calculation based on LGA
                    if (this.lga === 'lekki' || this.lga === 'vi') {
                        this.deliveryFee = 4000;
                    } else if (this.lga === 'ikeja' || this.lga === 'surulere') {
                        this.deliveryFee = 2500;
                    } else if (this.state) {
                        this.deliveryFee = 6000; // Outside lagos/others
                    } else {
                        this.deliveryFee = 0;
                    }
                },

                submitPayment() {
                    if(this.isFormValid) {
                        // Mock payment processing then redirect
                        window.location.href = "{{ route('shopsynch.customer.success', ['link_id' => $link_id]) }}";
                    }
                }
            }
        }
    </script>
</body>
</html>
