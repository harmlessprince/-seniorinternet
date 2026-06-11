@extends('shopsynch.layout')

@section('content')
<div x-data="onboarding()" class="flex-1 flex flex-col p-6 pt-12">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Welcome to ShopSynch</h1>
        <p class="text-gray-500">Let's set up where you'll receive your money.</p>
    </div>

    <div class="space-y-6 flex-1">
        <!-- Bank Name Dropdown -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bank Name</label>
            <select x-model="bank" class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-white border outline-none">
                <option value="">Select your bank...</option>
                <option value="gtbank">GTBank</option>
                <option value="access">Access Bank</option>
                <option value="opay">Opay</option>
                <option value="moniepoint">Moniepoint</option>
            </select>
        </div>

        <!-- Account Number Input -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Account Number</label>
            <input type="text"
                   x-model="accountNumber"
                   @input="resolveAccount"
                   maxlength="10"
                   placeholder="e.g. 0123456789"
                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-white border outline-none text-lg tracking-widest">

            <!-- Auto-Resolution Label -->
            <div x-show="resolvedName" class="mt-2 text-sm text-green-600 flex items-center bg-green-50 p-2 rounded-lg" style="display: none;">
                <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span x-text="resolvedName" class="font-semibold"></span>
            </div>
            <div x-show="isResolving" class="mt-2 text-sm text-gray-500 flex items-center" style="display: none;">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Verifying account...
            </div>
        </div>

        <!-- KYC Disclaimer -->
        <div x-show="resolvedName" class="bg-blue-50 text-blue-800 p-4 rounded-xl text-sm" style="display: none;">
            <p><strong>Security Notice:</strong> For compliance, your payouts will be matched and sent precisely to <strong x-text="resolvedName"></strong>.</p>
        </div>

        <!-- Simple Verification -->
        <div class="pt-4 border-t border-gray-100">
            <label class="block text-sm font-medium text-gray-700 mb-2 flex justify-between">
                <span>BVN or NIN <span class="text-xs text-gray-400 font-normal">(Optional but recommended)</span></span>
            </label>
            <input type="text"
                   placeholder="11-digit BVN or NIN"
                   class="w-full rounded-xl border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 py-3 px-4 bg-white border outline-none">
            <p class="mt-1 text-xs text-gray-500">Instantly verify the account holder matches your merchant name.</p>
        </div>
    </div>

    <!-- Actions -->
    <div class="mt-8">
        <button @click="connectBank"
                :disabled="!resolvedName"
                :class="{'opacity-50 cursor-not-allowed': !resolvedName}"
                class="w-full bg-black text-white font-semibold py-4 px-6 rounded-xl shadow-lg hover:bg-gray-800 transition-colors flex justify-center items-center">
            Connect Bank Account
        </button>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('onboarding', () => ({
        bank: '',
        accountNumber: '',
        resolvedName: '',
        isResolving: false,

        resolveAccount() {
            this.resolvedName = '';
            // Only resolve if 10 digits and bank is selected
            if (this.accountNumber.length === 10 && this.bank) {
                this.isResolving = true;

                // Simulate API call to Paystack Bank Resolution API
                setTimeout(() => {
                    this.isResolving = false;
                    // Mock data
                    this.resolvedName = "CHUKWUEMEKA O. ADEBAYO";
                }, 1200);
            }
        },

        connectBank() {
            if(!this.resolvedName) return;
            // Proceed to dashboard
            window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
        }
    }))
})
</script>
@endsection