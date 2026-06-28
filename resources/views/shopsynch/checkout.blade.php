@extends('shopsynch.layout')

@section('header')
<div class="px-6 py-4 bg-white border-b border-gray-200 flex items-center justify-center relative">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-indigo-600 rounded flex items-center justify-center text-white font-bold text-sm">JS</div>
        <h1 class="text-lg font-bold text-gray-800">Jules Store</h1>
    </div>
</div>
@endsection

@section('content')
<div class="bg-gray-50 min-h-full pb-32" x-data="checkout()" id="checkout-container">

    <div x-show="!isSuccess">
        <!-- What they are buying -->
        <div class="bg-white p-6 border-b border-gray-200 mb-2">
            <div class="flex space-x-4">
                <div class="w-20 h-20 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center text-gray-400 flex-shrink-0">
                    <i class="fa-solid fa-shoe-prints text-2xl"></i>
                </div>
                <div class="flex-1">
                    <h2 class="font-bold text-gray-800 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-indigo-600 font-bold text-xl mb-1">₦35,000</p>
                    <p class="text-xs text-gray-500">Qty: 1</p>
                </div>
            </div>
        </div>

        <!-- Form Sections -->
        <div class="p-6 space-y-6">

            <!-- Who they are -->
            <div>
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center mr-2 text-xs">1</span>
                    Your Details
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                        <input type="text" x-model="form.name" placeholder="John Doe" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" x-model="form.phone" placeholder="08012345678" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Optional)</span></label>
                        <input type="email" x-model="form.email" placeholder="john@example.com" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                    </div>
                </div>
            </div>

            <hr class="border-gray-200">

            <!-- Where it's going -->
            <div>
                 <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center mr-2 text-xs">2</span>
                    Delivery
                </h3>
                <div class="space-y-4">
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                            <select x-model="form.state" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                <option value="Lagos">Lagos</option>
                                <option value="Abuja">Abuja</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Area (LGA)</label>
                            <select x-model="form.lga" @change="calculateDelivery" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                                <option value="">Select Area</option>
                                <option value="Lekki">Lekki (₦4,000)</option>
                                <option value="Ikeja">Ikeja (₦2,500)</option>
                                <option value="Epe">Epe (₦6,000)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Street Address</label>
                        <textarea x-model="form.address" rows="2" placeholder="e.g. 15 Admiralty Way..." class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white resize-none"></textarea>
                    </div>
                </div>
            </div>

            <!-- Summary & Payment -->
            <div class="bg-indigo-50 p-5 rounded-xl border border-indigo-100">
                 <h3 class="text-sm font-bold text-indigo-800 uppercase tracking-wider mb-3">Order Summary</h3>
                 <div class="space-y-2 text-sm text-indigo-900 mb-4">
                     <div class="flex justify-between">
                         <span>Subtotal</span>
                         <span class="font-bold">₦35,000</span>
                     </div>
                     <div class="flex justify-between">
                         <span>Delivery Fee</span>
                         <span class="font-bold" x-text="deliveryFee > 0 ? '₦' + deliveryFee.toLocaleString() : 'Select Area'"></span>
                     </div>
                 </div>
                 <div class="pt-3 border-t border-indigo-200 flex justify-between items-center">
                     <span class="font-bold text-indigo-900">Total to Pay</span>
                     <span class="text-2xl font-bold text-indigo-700" x-text="'₦' + total.toLocaleString()"></span>
                 </div>
            </div>

            <div class="flex justify-center items-center space-x-2 text-xs text-gray-500 mt-4">
                <i class="fa-solid fa-lock"></i>
                <span>Payments are secured by <strong>Paystack</strong></span>
            </div>
        </div>
    </div>

    <!-- Success Screen -->
    <div x-show="isSuccess" x-cloak class="flex flex-col items-center justify-center p-6 pt-16 text-center" x-transition.opacity>
        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-6 shadow-sm border-4 border-white">
            <i class="fa-solid fa-check text-5xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Payment Successful!</h2>
        <p class="text-gray-600 text-md leading-relaxed mb-8">
            <strong>Jules Store</strong> has received your order and delivery details.
        </p>

        <div class="bg-white p-6 rounded-xl w-full border border-gray-200 shadow-sm mb-8 text-left">
            <h3 class="text-sm font-bold text-gray-500 uppercase mb-3 border-b border-gray-100 pb-2">Receipt</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Amount Paid</span><span class="font-bold">₦39,000</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Ref</span><span class="font-bold font-mono">T10992384</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Date</span><span class="font-bold">Today</span></div>
            </div>
        </div>

        <button @click="window.location.href = '#'" class="w-full bg-[#25D366] text-white font-bold py-4 rounded-xl shadow-lg hover:bg-[#128C7E] transition duration-200 text-lg flex items-center justify-center">
            <i class="fa-brands fa-whatsapp text-2xl mr-2"></i> Return to Chat
        </button>
        <p class="text-xs text-gray-400 mt-4">A receipt has been sent to your WhatsApp.</p>
    </div>
</div>

    <div class="bg-white border-t border-gray-200 p-4 z-10 sticky bottom-0 mt-auto w-full shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]" x-show="!isSuccess">
        <button @click="processPayment" :disabled="!isValid" :class="{'opacity-50 cursor-not-allowed': !isValid}" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-indigo-700 transition duration-200 text-lg relative flex justify-center items-center">
            <span x-show="!isProcessing" x-text="'Pay ₦' + total.toLocaleString()"></span>
            <span x-show="isProcessing" style="display: none;"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Processing...</span>
        </button>
    </div>
</div>
@endsection

@section('bottom_nav')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('checkout', () => ({
            form: {
                name: '',
                phone: '',
                email: '',
                state: 'Lagos',
                lga: '',
                address: ''
            },
            subtotal: 35000,
            deliveryFee: 0,
            isProcessing: false,
            isSuccess: false,

            get total() {
                return this.subtotal + this.deliveryFee;
            },

            get isValid() {
                return this.form.name.trim() !== '' &&
                       this.form.phone.trim() !== '' &&
                       this.form.lga !== '' &&
                       this.form.address.trim() !== '';
            },

            calculateDelivery() {
                if (this.form.lga === 'Lekki') this.deliveryFee = 4000;
                else if (this.form.lga === 'Ikeja') this.deliveryFee = 2500;
                else if (this.form.lga === 'Epe') this.deliveryFee = 6000;
                else this.deliveryFee = 0;
            },

            processPayment() {
                this.isProcessing = true;
                // Simulate payment gateway delay
                setTimeout(() => {
                    this.isProcessing = false;
                    this.isSuccess = true;
                    // In a real app we'd hide the bottom nav globally when success is true
                    // Doing this simple hack for the mockup
                    let nav = document.querySelector('.sticky.bottom-0');
                    if(nav) nav.style.display = 'none';
                    window.scrollTo(0,0);
                }, 1500);
            }
        }))
    })
</script>
@endsection
