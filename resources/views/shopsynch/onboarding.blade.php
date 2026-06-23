@extends('shopsynch.layouts.app')

@section('content')
<div x-data="onboarding()" class="flex flex-col h-full bg-white relative">

    <!-- Header -->
    <div class="px-6 py-8 pb-4 text-center mt-8">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">ShopSynch</h1>
        <p class="text-gray-500 text-sm">Setup your account to receive payments instantly.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="px-6 py-4 flex-grow">

        <h2 class="text-xl font-bold text-gray-800 mb-6">Where should we send your money?</h2>

        <div class="space-y-5">
            <!-- Bank Dropdown -->
            <div>
                <label for="bank" class="block text-sm font-medium text-gray-700 mb-1">Select Bank</label>
                <select id="bank" x-model="bank" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                    <option value="" disabled selected>Choose a bank</option>
                    <option value="gtbank">Guaranty Trust Bank</option>
                    <option value="access">Access Bank</option>
                    <option value="opay">OPay</option>
                    <option value="moniepoint">Moniepoint</option>
                    <option value="zenith">Zenith Bank</option>
                </select>
            </div>

            <!-- Account Number -->
            <div>
                <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="tel" id="account_number" x-model="accountNumber" @input="checkAccount" maxlength="10" placeholder="10-digit account number" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
            </div>

            <!-- Auto Resolution Feedback -->
            <div x-show="isResolving" class="text-sm text-blue-600 flex items-center">
                <i class="fas fa-spinner fa-spin mr-2"></i> Verifying account...
            </div>

            <div x-show="resolvedName" class="p-3 bg-green-50 rounded-lg border border-green-100 flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-0.5 mr-2"></i>
                <div>
                    <p class="text-sm font-medium text-green-800" x-text="resolvedName"></p>
                    <p class="text-xs text-green-600 mt-1">For compliance and security, your payouts will be matched and sent precisely to this name.</p>
                </div>
            </div>
        </div>

        <div class="mt-8">
            <button @click="nextStep()" :disabled="!resolvedName" :class="!resolvedName ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 text-white shadow-md'" class="w-full font-bold rounded-lg text-lg px-5 py-4 text-center transition-colors">
                Connect Bank Account
            </button>
        </div>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0" class="px-6 py-4 flex-grow">

        <button @click="step = 1" class="text-gray-500 mb-4 flex items-center text-sm">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </button>

        <h2 class="text-xl font-bold text-gray-800 mb-2">Almost there!</h2>
        <p class="text-gray-600 text-sm mb-6">We need to quickly verify your identity to keep your account safe.</p>

        <div class="space-y-5">
            <div>
                <label for="verification_type" class="block text-sm font-medium text-gray-700 mb-1">Verification Method</label>
                <select id="verification_type" x-model="verificationType" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
                    <option value="bvn">BVN (Bank Verification Number)</option>
                    <option value="nin">NIN (National Identity Number)</option>
                </select>
            </div>

            <div>
                <label for="verification_number" class="block text-sm font-medium text-gray-700 mb-1" x-text="verificationType === 'bvn' ? '11-digit BVN' : '11-digit NIN'"></label>
                <input type="tel" id="verification_number" x-model="verificationNumber" maxlength="11" :placeholder="verificationType === 'bvn' ? 'Enter BVN' : 'Enter NIN'" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-3 h-12">
            </div>
        </div>

        <div class="mt-8">
            <button @click="finishOnboarding()" :disabled="verificationNumber.length < 11" :class="verificationNumber.length < 11 ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-green-600 hover:bg-green-700 text-white shadow-md'" class="w-full font-bold rounded-lg text-lg px-5 py-4 text-center transition-colors flex justify-center items-center">
                <span x-show="!isSubmitting">Complete Setup</span>
                <span x-show="isSubmitting"><i class="fas fa-spinner fa-spin mr-2"></i> Finishing...</span>
            </button>
            <p class="text-center text-xs text-gray-400 mt-4"><i class="fas fa-lock mr-1"></i> Your data is securely encrypted.</p>
        </div>
    </div>
</div>

<script>
    function onboarding() {
        return {
            step: 1,
            bank: '',
            accountNumber: '',
            isResolving: false,
            resolvedName: null,
            verificationType: 'bvn',
            verificationNumber: '',
            isSubmitting: false,

            checkAccount() {
                this.resolvedName = null;
                // Only resolve if 10 digits
                if (this.accountNumber.length === 10 && this.bank !== '') {
                    this.isResolving = true;
                    // Simulate API call to resolve account
                    setTimeout(() => {
                        this.isResolving = false;
                        this.resolvedName = "CHUKWUEMEKA OLUWASEUN IBRAHIM";
                    }, 1000);
                } else {
                    this.isResolving = false;
                }
            },

            nextStep() {
                if (this.resolvedName) {
                    this.step = 2;
                }
            },

            finishOnboarding() {
                if (this.verificationNumber.length >= 11) {
                    this.isSubmitting = true;
                    // Simulate API call to save and finish
                    setTimeout(() => {
                        window.location.href = "{{ route('shopsynch.dashboard') }}";
                    }, 1500);
                }
            }
        }
    }
</script>
@endsection