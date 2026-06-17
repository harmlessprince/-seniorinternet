@extends('shopsynch.layout')

@section('content')
<div class="h-full flex flex-col relative bg-gray-50 overflow-y-auto" x-data="{
    fullName: '',
    phone: '',
    email: '',
    state: '',
    lga: '',
    address: '',
    isFormValid() {
        return this.fullName && this.phone && this.state && this.lga && this.address;
    }
}">

    <!-- Top Section: What they are buying -->
    <div class="bg-white p-6 shadow-sm border-b border-gray-100 mb-2">
        <div class="flex items-center justify-center mb-4">
            <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold mr-2">
                JD
            </div>
            <span class="text-sm font-medium text-gray-500">John Doe Enterprises</span>
        </div>

        <div class="flex bg-gray-50 rounded-xl p-4 border border-gray-100">
            <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0 mr-4"></div>
            <div class="flex flex-col justify-center">
                <h2 class="font-bold text-gray-900 text-lg">AirForce 1 - Size 42</h2>
                <p class="text-sm text-gray-500 mb-1">Qty: 1</p>
                <p class="font-bold text-gray-900">₦25,000</p>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white p-6 shadow-sm mb-24">

        <!-- Middle Section: Who they are -->
        <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Your Details</h3>
        <div class="space-y-4 mb-8">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" x-model="fullName" placeholder="Jane Doe" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" x-model="phone" placeholder="0801 234 5678" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="email" x-model="email" placeholder="jane@example.com" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all">
            </div>
        </div>

        <!-- Bottom Section: Where it's going -->
        <h3 class="text-sm font-bold text-gray-900 mb-4 uppercase tracking-wider">Delivery Details</h3>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                <select x-model="state" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all bg-white">
                    <option value="" disabled selected>Select State</option>
                    <option value="Lagos">Lagos</option>
                    <option value="Abuja">Abuja</option>
                    <option value="Rivers">Rivers</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">LGA / Zone</label>
                <select x-model="lga" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all bg-white" :disabled="!state">
                    <option value="" disabled selected>Select Region</option>
                    <option value="Island">Lagos Island</option>
                    <option value="Mainland">Lagos Mainland</option>
                    <option value="Outside">Outside Lagos</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Street Address</label>
                <textarea x-model="address" rows="3" placeholder="House number, street name..." class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-black outline-none transition-all resize-none"></textarea>
            </div>
        </div>
    </div>

    <!-- Bottom Action Bar -->
    <div class="absolute bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
        <button
            @click="if(isFormValid()) window.location.href='/shopsynch/p/xyz123/pay'"
            class="w-full bg-black text-white font-semibold text-lg py-4 rounded-xl shadow-md hover:bg-gray-800 transition-all flex justify-between items-center px-6"
            :class="{'opacity-50 cursor-not-allowed': !isFormValid()}"
            :disabled="!isFormValid()"
        >
            <span>Continue to Payment</span>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </button>
    </div>
</div>
@endsection
