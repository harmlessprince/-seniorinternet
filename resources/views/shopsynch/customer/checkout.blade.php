@extends('shopsynch.layouts.app')

@section('content')
<div class="bg-gray-50 flex-grow pb-24" x-data="checkoutData()">
    <!-- Top Section: What they are buying -->
    <div class="bg-white p-6 shadow-sm mb-4 border-b border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg mr-3">
                    K
                </div>
                <p class="font-bold text-gray-800">Kicks & Co.</p>
            </div>
            <span class="bg-green-100 text-green-800 text-xs font-bold px-2 py-1 rounded">Verified Merchant</span>
        </div>

        <div class="flex">
            <div class="w-24 h-24 bg-gray-200 rounded-lg mr-4 flex-shrink-0 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div class="flex flex-col justify-between py-1">
                <div>
                    <h2 class="font-bold text-gray-900 text-lg leading-tight mb-1">AirForce 1 - Size 42</h2>
                    <p class="text-sm text-gray-500">Qty: 1</p>
                </div>
                <p class="font-extrabold text-gray-900 text-xl">₦25,000</p>
            </div>
        </div>
    </div>

    <div class="px-4 space-y-6">
        <!-- Middle Section: Who they are -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">1. Your Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                    <input type="text" x-model="customer.name" placeholder="John Doe" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number</label>
                    <input type="tel" x-model="customer.phone" placeholder="08012345678" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address (Optional)</label>
                    <input type="email" x-model="customer.email" placeholder="john@example.com" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50">
                </div>
            </div>
        </div>

        <!-- Bottom Section: Where it's going -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">2. Delivery Address</h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">State</label>
                        <select x-model="customer.state" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 text-gray-700">
                            <option value="">Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja">Abuja</option>
                            <option value="Rivers">Rivers</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">LGA / Area</label>
                        <select x-model="customer.lga" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50 text-gray-700">
                            <option value="">Select Area</option>
                            <option value="Island">Lagos Island</option>
                            <option value="Mainland">Lagos Mainland</option>
                            <option value="Outside">Outside Lagos</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Street Address</label>
                    <textarea x-model="customer.address" rows="2" placeholder="e.g. 14 Admiralty Way, Lekki Phase 1" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Fixed Bottom Action -->
    <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto bg-white p-4 border-t border-gray-200 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)] z-30">
        <button @click="proceedToSummary()" :disabled="!isFormValid()" class="w-full py-4 bg-gray-900 hover:bg-black text-white rounded-xl font-bold text-lg shadow-md disabled:opacity-50 disabled:cursor-not-allowed transition-all flex justify-between items-center px-6">
            <span>Continue</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </button>
    </div>
</div>

<script>
    function checkoutData() {
        return {
            customer: {
                name: '',
                phone: '',
                email: '',
                state: '',
                lga: '',
                address: ''
            },
            isFormValid() {
                return this.customer.name && this.customer.phone && this.customer.state && this.customer.lga && this.customer.address;
            },
            proceedToSummary() {
                if (this.isFormValid()) {
                    // Pass LGA via query param just for MVP simulation
                    window.location.href = "{{ route('shopsynch.summary', $code) }}?lga=" + this.customer.lga;
                }
            }
        }
    }
</script>
@endsection