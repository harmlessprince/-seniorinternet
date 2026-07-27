@extends('shopsynch.layouts.app')

@section('title', 'Setup Payouts - ShopSynch')

@section('content')
<div class="flex-grow flex flex-col p-6 overflow-y-auto" x-data="onboardingData()">

    <!-- Header -->
    <div class="mb-8 mt-4 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-gray-500 text-sm">Where should we send your money?</p>
    </div>

    <!-- Form -->
    <div class="flex-grow flex flex-col space-y-6">

        <!-- Bank Selection -->
        <div>
            <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
            <div class="relative">
                <select id="bank" x-model="bank" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-lg rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5 appearance-none">
                    <option value="" disabled selected>Select your bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="Opay">Opay</option>
                    <option value="Moniepoint">Moniepoint</option>
                    <option value="Zenith Bank">Zenith Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div>
            <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
            <input type="tel" id="account_number" x-model="accountNumber" @input="resolveAccount" maxlength="10" placeholder="10-digit account number" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-lg rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3.5">
        </div>

        <!-- Auto-Resolution Result -->
        <div x-show="isResolving" class="flex items-center space-x-2 text-blue-600 text-sm font-medium p-3 bg-blue-50 rounded-xl">
            <i class="fa-solid fa-circle-notch fa-spin"></i>
            <span>Verifying account...</span>
        </div>

        <div x-show="resolvedName" class="flex items-start space-x-3 text-green-700 text-sm font-medium p-4 bg-green-50 rounded-xl border border-green-100" style="display: none;">
            <i class="fa-solid fa-circle-check mt-0.5 text-lg"></i>
            <div>
                <span class="block text-xs text-green-600 mb-1">Account Verified</span>
                <span class="block text-base font-bold" x-text="resolvedName"></span>
            </div>
        </div>

        <!-- KYC Disclaimer -->
        <div class="mt-4 bg-gray-50 p-4 rounded-xl flex items-start space-x-3 text-xs text-gray-500 border border-gray-100">
            <i class="fa-solid fa-shield-halved text-gray-400 mt-0.5"></i>
            <p>
                For compliance and security, your payouts will be matched and sent precisely to <span x-show="resolvedName" class="font-bold text-gray-700" x-text="resolvedName"></span><span x-show="!resolvedName">this account</span>.
            </p>
        </div>

    </div>

    <!-- Sticky Footer Action -->
    <div class="mt-8 pb-8 pt-4">
        <button
            @click="connectAccount"
            :disabled="!resolvedName || isLoading"
            :class="(!resolvedName || isLoading) ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-blue-600 text-white hover:bg-blue-700 shadow-md'"
            class="w-full font-bold rounded-xl text-lg px-5 py-4 text-center transition flex items-center justify-center">

            <i x-show="isLoading" class="fa-solid fa-circle-notch fa-spin mr-2" style="display: none;"></i>
            <span x-text="isLoading ? 'Connecting...' : 'Connect Bank Account'"></span>
        </button>
    </div>

</div>

<script>
function onboardingData() {
    return {
        bank: '',
        accountNumber: '',
        isResolving: false,
        resolvedName: '',
        isLoading: false,

        resolveAccount() {
            // Only allow numbers
            this.accountNumber = this.accountNumber.replace(/\D/g, '');

            this.resolvedName = '';

            if (this.accountNumber.length === 10 && this.bank) {
                this.isResolving = true;

                // Mock API call to resolve account
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                }, 1200);
            }
        },

        connectAccount() {
            if (!this.resolvedName) return;

            this.isLoading = true;

            // Mock submission
            setTimeout(() => {
                window.location.href = '/shopsynch/dashboard';
            }, 1500);
        }
    }
}
</script>
@endsection