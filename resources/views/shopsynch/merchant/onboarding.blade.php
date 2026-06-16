@extends('shopsynch.layouts.app')

@section('title', 'Onboarding - ShopSynch')

@section('content')
<div class="p-6 h-full flex flex-col justify-center" x-data="onboardingForm()">
    <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Setup Payouts</h1>
        <p class="text-gray-500 text-sm">Tell us where to send your money.</p>
    </div>

    <!-- Step 1: Bank Details -->
    <div x-show="step === 1" x-transition>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                <select class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border bg-white" x-model="bankName">
                    <option value="" disabled>Select your bank</option>
                    <option value="GTBank">GTBank</option>
                    <option value="Access Bank">Access Bank</option>
                    <option value="Opay">Opay</option>
                    <option value="Moniepoint">Moniepoint</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                <input type="text" maxlength="10" placeholder="e.g. 0123456789" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border" x-model="accountNumber" @input="resolveAccount">
            </div>

            <div x-show="resolvedName" class="p-3 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm font-medium mb-4 flex items-center" x-transition>
                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span x-text="resolvedName"></span>
            </div>

            <p class="text-xs text-gray-500 text-center">For compliance and security, your payouts will be matched and sent precisely to the resolved account name.</p>
        </div>

        <button @click="nextStep" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-4 rounded-xl shadow-md transition disabled:opacity-50" :disabled="!resolvedName">
            Connect Bank Account
        </button>
    </div>

    <!-- Step 2: Verification -->
    <div x-show="step === 2" x-transition style="display: none;">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-3">Verify Identity</h2>
            <p class="text-sm text-gray-500 mb-4">Provide your BVN or NIN to instantly verify the account holder matches the merchant name.</p>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">BVN or NIN</label>
                <input type="text" placeholder="Enter your 11-digit BVN/NIN" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 p-3 border">
            </div>
        </div>

        <button @click="finishOnboarding" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 rounded-xl shadow-md transition mb-3">
            Complete Verification
        </button>

        <button @click="finishOnboarding" class="w-full bg-white text-gray-600 font-medium py-3 rounded-xl hover:bg-gray-50 transition border border-gray-200">
            Skip for now
        </button>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('onboardingForm', () => ({
        step: 1,
        bankName: '',
        accountNumber: '',
        resolvedName: '',

        resolveAccount() {
            if (this.accountNumber.length === 10 && this.bankName) {
                // Mock API call to Paystack Bank Resolution
                setTimeout(() => {
                    this.resolvedName = 'JOHN DOE CHUKWUEMEKA';
                }, 500);
            } else {
                this.resolvedName = '';
            }
        },

        nextStep() {
            if (this.resolvedName) {
                this.step = 2;
            }
        },

        finishOnboarding() {
            window.location.href = "{{ route('shopsynch.merchant.dashboard') }}";
        }
    }));
});
</script>
@endsection
