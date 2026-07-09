@extends('shopsynch.layout')

@section('title', 'Onboarding')

@section('header')
    <h1 class="text-xl font-bold text-gray-800">Setup Payouts</h1>
@endsection

@section('content')
<div class="p-6" x-data="onboardingData()">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Where should we send your money?</h2>
        <p class="text-gray-500 text-sm">Before creating your first link, please connect your bank account for payouts.</p>
    </div>

    <form @submit.prevent="submitForm">
        <!-- Bank Selection -->
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="bank">
                Bank Name
            </label>
            <div class="relative">
                <select x-model="bank" id="bank" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500 text-lg">
                    <option value="">Select your bank</option>
                    <option value="access">Access Bank</option>
                    <option value="gtb">GTBank</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="opay">Opay</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <!-- Account Number -->
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="account_number">
                Account Number
            </label>
            <input x-model="accountNumber" @input="resolveAccount" id="account_number" type="tel" maxlength="10" placeholder="0123456789" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">

            <!-- Auto-Resolution Label -->
            <template x-if="isResolving">
                <p class="text-blue-500 text-sm mt-2 flex items-center"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Verifying account...</p>
            </template>
            <template x-if="resolvedName">
                <p class="text-green-600 text-sm mt-2 font-medium flex items-center"><i class="fa-solid fa-check-circle mr-2"></i> <span x-text="resolvedName"></span></p>
            </template>
        </div>

        <!-- Optional KYC -->
        <div class="mb-6 pt-4 border-t border-gray-200">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="kyc">
                BVN or NIN <span class="text-gray-400 font-normal">(Recommended)</span>
            </label>
            <input x-model="kyc" id="kyc" type="tel" placeholder="Enter your 11-digit BVN or NIN" class="appearance-none border border-gray-300 rounded-lg w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-blue-500 text-lg bg-gray-50">
            <p class="text-xs text-gray-500 mt-2">For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
        </div>

        <!-- Action Button -->
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-4 rounded-xl shadow-md transition duration-200 flex items-center justify-center text-lg" :disabled="!isComplete" :class="{ 'opacity-50 cursor-not-allowed': !isComplete }">
            <span x-show="!isSubmitting">Connect Bank Account</span>
            <span x-show="isSubmitting"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Connecting...</span>
        </button>
    </form>
</div>

<script>
function onboardingData() {
    return {
        bank: '',
        accountNumber: '',
        kyc: '',
        isResolving: false,
        resolvedName: '',
        isSubmitting: false,

        get isComplete() {
            return this.bank !== '' && this.accountNumber.length === 10 && this.resolvedName !== '';
        },

        resolveAccount() {
            this.resolvedName = '';
            if (this.accountNumber.length === 10 && this.bank !== '') {
                this.isResolving = true;
                // Mock API call
                setTimeout(() => {
                    this.isResolving = false;
                    this.resolvedName = 'CHUKWUEMEKA JOHN DOE';
                }, 1000);
            }
        },

        submitForm() {
            if (!this.isComplete) return;
            this.isSubmitting = true;
            // Mock submission
            setTimeout(() => {
                window.location.href = '{{ route("shopsynch.dashboard") }}';
            }, 1500);
        }
    }
}
</script>
@endsection
