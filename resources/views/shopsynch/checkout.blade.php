@extends('shopsynch.layout')

@section('title', 'Secure Checkout - ShopSynch')

@section('content')
<div x-data="checkout()" class="flex-grow flex flex-col bg-gray-50 h-full relative">

    <!-- Top Bar -->
    <div class="bg-white shadow-sm px-6 py-4 flex items-center justify-between z-10 border-b border-gray-100">
        <div class="flex items-center">
            <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold mr-2 text-sm">
                C
            </div>
            <span class="font-bold text-gray-900">Chidera's Store</span>
        </div>
        <div class="flex items-center text-gray-400 text-xs">
            <i class="fas fa-lock mr-1"></i> Secure
        </div>
    </div>

    <!-- Main Scrollable Content -->
    <div x-show="!isSuccess" class="flex-grow overflow-y-auto pb-32">

        <!-- Product Summary -->
        <div class="bg-white p-6 border-b border-gray-100">
            <div class="flex items-start">
                <div class="w-20 h-20 bg-gray-100 rounded-xl flex items-center justify-center mr-4 flex-shrink-0 border border-gray-200">
                    <i class="fas fa-box text-gray-300 text-3xl"></i>
                </div>
                <div class="flex-grow">
                    <h2 class="text-lg font-bold text-gray-900 leading-tight mb-1">Nike AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500 mb-2">Qty: 1</p>
                    <p class="text-xl font-bold text-gray-900">₦25,000</p>
                </div>
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="p-6 space-y-6">
            <!-- Customer Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide flex items-center">
                    <i class="fas fa-user-circle text-gray-400 mr-2"></i> Your Details
                </h3>

                <div class="space-y-4">
                    <div>
                        <input type="text" x-model="form.name" placeholder="Full Name" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg transition-colors">
                    </div>
                    <div>
                        <input type="tel" x-model="form.phone" placeholder="Phone Number (e.g. 080...)" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg transition-colors">
                    </div>
                    <div>
                        <input type="email" x-model="form.email" placeholder="Email Address (Optional)" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg transition-colors">
                    </div>
                </div>
            </div>

            <!-- Delivery Details -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide flex items-center">
                    <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i> Delivery Location
                </h3>

                <div class="space-y-4">
                    <div>
                        <select x-model="form.state" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg bg-white appearance-none transition-colors">
                            <option value="">Select State</option>
                            <option value="lagos">Lagos</option>
                            <option value="abuja">Abuja</option>
                            <option value="rivers">Rivers</option>
                        </select>
                    </div>

                    <div x-show="form.state === 'lagos'" x-transition>
                        <select x-model="form.lga" @change="calculateDelivery" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg bg-white appearance-none transition-colors">
                            <option value="">Select Area (LGA)</option>
                            <option value="mainland">Lagos Mainland</option>
                            <option value="island">Lagos Island</option>
                            <option value="epe">Epe / Badagry (Outskirts)</option>
                        </select>
                    </div>

                    <div>
                        <textarea x-model="form.address" rows="2" placeholder="Detailed Street Address" class="w-full border-b border-gray-300 focus:border-black focus:outline-none py-2 text-lg resize-none transition-colors"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Payment Summary -->
    <div x-show="!isSuccess" class="absolute bottom-0 w-full bg-white border-t border-gray-200 z-40 rounded-t-3xl shadow-[0_-4px_20px_-10px_rgba(0,0,0,0.1)]">
        <div class="px-6 py-4">
            <div class="flex justify-between items-center mb-2">
                <span class="text-gray-500">Subtotal</span>
                <span class="font-medium">₦25,000</span>
            </div>

            <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-100">
                <span class="text-gray-500">Delivery Fee</span>
                <span class="font-medium" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : '---'"></span>
            </div>

            <div class="flex justify-between items-end mb-4">
                <span class="font-bold text-gray-900 text-lg">Total to Pay</span>
                <span class="font-bold text-black text-3xl">₦<span x-text="totalAmount.toLocaleString()"></span></span>
            </div>

            <button @click="processPayment()" :disabled="!isFormValid" :class="{'opacity-50 cursor-not-allowed': !isFormValid, 'bg-black': isFormValid}" class="w-full text-white font-bold py-4 rounded-xl shadow-lg text-xl flex justify-center items-center transition-all bg-black">
                <i class="fas fa-lock text-sm mr-2 opacity-75"></i>
                <span x-show="!isProcessing">Pay Now</span>
                <i x-show="isProcessing" class="fas fa-circle-notch fa-spin"></i>
            </button>

            <div class="text-center mt-3 flex items-center justify-center space-x-2 opacity-50">
                <i class="fas fa-shield-check"></i>
                <span class="text-xs font-semibold">Secured by Paystack / ShopSynch</span>
            </div>
        </div>
    </div>

    <!-- Success Screen (Overlay) -->
    <div x-show="isSuccess" style="display: none;" class="absolute inset-0 z-50 bg-white flex flex-col items-center justify-center px-6">
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-2 text-center">Payment Successful!</h2>
        <p class="text-gray-500 text-center mb-8 px-4">
            Chidera's Store has received your order and delivery details. You will receive an update shortly.
        </p>

        <div class="bg-gray-50 w-full p-4 rounded-xl border border-gray-100 mb-8">
            <div class="flex justify-between mb-2">
                <span class="text-gray-500 text-sm">Amount Paid</span>
                <span class="font-bold">₦<span x-text="totalAmount.toLocaleString()"></span></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 text-sm">Reference</span>
                <span class="font-mono text-sm text-gray-700">SS-XYZ987654</span>
            </div>
        </div>

        <button onclick="window.close()" class="w-full bg-black text-white font-bold py-4 rounded-xl shadow-lg text-lg flex items-center justify-center">
            <i class="fab fa-whatsapp text-xl mr-2"></i> Return to Chat
        </button>
    </div>
</div>

<script>
    function checkout() {
        return {
            subtotal: 25000,
            deliveryFee: 0,
            isProcessing: false,
            isSuccess: false,

            form: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },

            get totalAmount() {
                return this.subtotal + this.deliveryFee;
            },

            get isFormValid() {
                return this.form.name.trim() !== '' &&
                       this.form.phone.trim() !== '' &&
                       this.form.state !== '' &&
                       (this.form.state !== 'lagos' || this.form.lga !== '') &&
                       this.form.address.trim() !== '';
            },

            calculateDelivery() {
                if (this.form.state === 'lagos') {
                    switch(this.form.lga) {
                        case 'mainland': this.deliveryFee = 2500; break;
                        case 'island': this.deliveryFee = 4000; break;
                        case 'epe': this.deliveryFee = 6000; break;
                        default: this.deliveryFee = 0;
                    }
                } else {
                    this.deliveryFee = 0;
                }
            },

            processPayment() {
                this.isProcessing = true;

                // Simulate payment gateway delay
                setTimeout(() => {
                    this.isProcessing = false;
                    this.isSuccess = true;
                }, 2000);
            }
        }
    }
</script>
@endsection
